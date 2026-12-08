<?php

/**
 * Заявка на оплату без магазина: «оплатить консультацию/услугу/заказ» (src|tpl/pay_request/*).
 * Реализует IShopOrderModel, поэтому оплачивается тем же PaySystem, что и заказы магазина;
 * в payments у платежа заполняется request_id (см. миграцию 0012).
 */
class PaymentRequestModel extends SiteModel implements IShopOrderModel
{
    const STATUS_NEW      = 'new';      // Создана, ждёт оплаты
    const STATUS_PAID     = 'paid';     // Оплачена
    const STATUS_CANCELED = 'canceled'; // Отменена вручную

    public function scheme()
    {
        return [
            'id'               => 'int',
            'access_key'       => 'string',
            'user_id'          => 'int',
            'title'            => 'string',
            'amount'           => 'int', // В копейках
            'currency'         => 'string',
            'customer_name'    => 'string',
            'customer_email'   => 'string',
            'customer_phone'   => 'string',
            'comment'          => 'string',
            'ip'               => 'string',
            'status'           => 'string',
            'pay_time'         => 'int',
            'create_time'      => 'int',
            'last_update_time' => 'int',
        ];
    }

    public function createTable()
    {
        return $this->db->query(
            "CREATE TABLE IF NOT EXISTS ?# (
                `id` INT NOT NULL AUTO_INCREMENT,
                `access_key` VARCHAR(64) NOT NULL DEFAULT '',
                `user_id` INT DEFAULT NULL,
                `title` VARCHAR(255) NOT NULL DEFAULT '',
                `amount` BIGINT NOT NULL DEFAULT 0,
                `currency` VARCHAR(10) NOT NULL DEFAULT 'RUB',
                `customer_name` VARCHAR(255) NOT NULL DEFAULT '',
                `customer_email` VARCHAR(255) NOT NULL DEFAULT '',
                `customer_phone` VARCHAR(50) NOT NULL DEFAULT '',
                `comment` TEXT DEFAULT NULL,
                `ip` VARCHAR(45) NOT NULL DEFAULT '',
                `status` VARCHAR(20) NOT NULL DEFAULT 'new',
                `pay_time` INT DEFAULT 0,
                `create_time` INT DEFAULT 0,
                `last_update_time` INT DEFAULT 0,
                KEY `access_key` (`access_key`),
                KEY `status` (`status`),
                KEY `ip` (`ip`),
                PRIMARY KEY (`id`)
            ) ENGINE = InnoDB",
            $this->table
        );
    }

    public function __construct($id = null)
    {
        parent::__construct('payment_requests', $id);
    }

    public static function create(array $data): self
    {
        global $g_user;

        $request                 = new self();
        $request->access_key     = bin2hex(random_bytes(16));
        $request->user_id        = defined('IS_USER_AUTH') && IS_USER_AUTH ? (int)$g_user->id : null;
        $request->title          = mb_substr(trim((string)$data['title']), 0, 255);
        $request->amount         = (int)$data['amount'];
        $request->currency       = (string)(Config(['pay_request', 'currency']) ?: 'RUB');
        $request->customer_name  = mb_substr(trim((string)$data['name']), 0, 255);
        $request->customer_email = mb_substr(trim((string)$data['email']), 0, 255);
        $request->customer_phone = mb_substr(trim((string)$data['phone']), 0, 50);
        $request->comment        = mb_substr(trim((string)($data['comment'] ?? '')), 0, 2000);
        $request->ip             = GetClientIP();
        $request->status         = self::STATUS_NEW;
        $request->flush();

        return $request;
    }

    public static function getStatuses(): array
    {
        return [
            self::STATUS_NEW      => 'Ожидает оплаты',
            self::STATUS_PAID     => 'Оплачена',
            self::STATUS_CANCELED => 'Отменена',
        ];
    }

    public function statusName(): string
    {
        return self::getStatuses()[$this->status] ?? (string)$this->status;
    }

    // Ссылка на страницу заявки. Ключ в адресе - такой же секрет, как у заказа магазина
    public function url(string $component = 'pay_request/waiting'): string
    {
        return SiteRoot("{$component}&id={$this->id}&key={$this->access_key}");
    }

    public function canView(?string $key = null): bool
    {
        global $g_user;

        if (!$this->isExists()) {
            return false;
        }
        if (defined('IS_ADMIN_AUTH') && IS_ADMIN_AUTH) {
            return true;
        }
        if ($this->user_id && defined('IS_USER_AUTH') && IS_USER_AUTH && (int)$g_user->id === (int)$this->user_id) {
            return true;
        }
        return $key !== null && $key !== '' && hash_equals((string)$this->access_key, $key);
    }

    public static function findForCurrentVisitor(): ?self
    {
        $request = new self(intval(Get('id')) ?: null);
        return $request->canView((string)Get('key', '')) ? $request : null;
    }

    public function canPay(): bool
    {
        return $this->isExists() && $this->status === self::STATUS_NEW && $this->amount > 0;
    }

    public function getLastPayment(): PaymentModel
    {
        return PaymentModel::getLastByRequestId((int)$this->id);
    }

    public static function getPage(int $limit, int $offset = 0): array
    {
        $ids = GetDefaultDb()->selectCol(
            "SELECT `id` FROM `payment_requests` ORDER BY `id` DESC LIMIT ?d OFFSET ?d",
            $limit,
            $offset
        );
        return array_map(fn($id) => new self($id), $ids ?: []);
    }

    public static function countAll(): int
    {
        return (int)GetDefaultDb()->selectCell("SELECT COUNT(`id`) FROM `payment_requests`");
    }

    // Сколько заявок с этого IP за последние $seconds - защита формы от перебора
    public static function countRecentByIp(string $ip, int $seconds): int
    {
        return (int)GetDefaultDb()->selectCell(
            "SELECT COUNT(`id`) FROM `payment_requests` WHERE `ip` = ? AND `create_time` > ?d",
            $ip,
            time() - $seconds
        );
    }

    // ---- IShopOrderModel ----

    public function getId(): int
    {
        return (int)$this->id;
    }

    public function getTotalAmount(): int
    {
        return (int)$this->amount;
    }

    public function getCurrency(): string
    {
        return (string)($this->currency ?: 'RUB');
    }

    public function getPayItems(): array
    {
        // Одна позиция на всю сумму: чек банку нужен, даже если заявка - «оплата услуги»
        return [[
            'name'        => mb_substr('Оплата: ' . $this->title, 0, 100),
            'vendor_code' => 'request-' . $this->id,
            'price'       => (int)$this->amount,
            'quantity'    => 1,
            'amount'      => (int)$this->amount,
            'unit'        => 'шт.',
            'measure'     => 'piece',
        ]];
    }

    public function getCustomer(): array
    {
        return [
            'user_id' => $this->user_id ?: null,
            'name'    => (string)$this->customer_name,
            'email'   => (string)$this->customer_email,
            'phone'   => (string)$this->customer_phone,
        ];
    }

    public function getPayBackUrl(): string
    {
        return $this->url('pay_request/waiting');
    }

    // ---- Обработчики оплаты (см. core/init/pay_system.php) ----

    public static function onPaymentPaid(PaymentModel $payment): void
    {
        $request = new self((int)$payment->request_id ?: null);
        if (!$request->isExists()) {
            ToLog("Payment #{$payment->id}: payment request #{$payment->request_id} not found");
            return;
        }

        $now      = time();
        $affected = GetDefaultDb()->query(
            "UPDATE `payment_requests` SET `status` = ?, `pay_time` = ?d, `last_update_time` = ?d WHERE `id` = ?d AND `status` <> ?",
            self::STATUS_PAID,
            $now,
            $now,
            $request->id,
            self::STATUS_PAID
        );
        if ((int)$affected !== 1) {
            return; // Уже обработали (два платежа по одной заявке) - письма не дублируем
        }

        // Приводим модель к тому, что уже в БД: иначе __destruct сохранил бы старый статус
        $request->status   = self::STATUS_PAID;
        $request->pay_time = $now;
        $request->resetChanges();

        self::notifyPaid($request);
    }

    public static function onPaymentFailed(PaymentModel $payment): void
    {
        // Заявку не закрываем: покупатель может попробовать оплатить ещё раз
        if ((int)$payment->request_id > 0) {
            ToLog("Payment #{$payment->id}: payment request #{$payment->request_id} - payment failed");
        }
    }

    private static function notifyPaid(self $request): void
    {
        $amount  = ShopPrice((int)$request->amount);
        $title   = htmlspecialchars((string)$request->title, ENT_QUOTES);
        $link    = htmlspecialchars(ShopAbsUrl($request->url('pay_request/succeeded')), ENT_QUOTES);
        $message = "<p>Заявка №{$request->id} оплачена.</p>"
            . "<p>Назначение: {$title}<br>Сумма: {$amount}</p>"
            . '<p><a href="' . $link . '">Открыть заявку</a></p>';

        if ((string)$request->customer_email !== '') {
            SendMail((string)$request->customer_email, "Заявка №{$request->id} оплачена", $message);
        }
        $managers = (array)Config(['pay_request', 'manager_emails']);
        if ($managers) {
            SendMail($managers, '[Сайт] Заявка №' . $request->id . ' оплачена', $message);
        }
    }
}
