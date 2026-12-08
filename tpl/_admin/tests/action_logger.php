<h1 class="my-4">Журнал действий</h1>
<p class="text-secondary">
    Каждое событие - строка в таблице <code>action_logger</code> (модель <code>ActionLoggerModel</code>).
    Метка <code>group_key</code> собирает события в одну группу, подробности лежат в JSON-поле <code>data</code>.
</p>

<form action="<?= GetCurUrl() ?>" method="post" class="mb-4">
    <input type="hidden" name="is_set" value="1">
    <button type="submit" class="btn btn-primary rounded-pill">Добавить событие</button>
</form>

<?php if (empty($logEntries)): ?>
    <p class="text-secondary">Пока пусто - нажмите кнопку выше.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
            <tr>
                <th>#</th>
                <th>Когда</th>
                <th>Пользователь</th>
                <th>Событие</th>
                <th>Запрос</th>
                <th>Подробности</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($logEntries as $entry): ?>
                <tr>
                    <td><?= (int)$entry->id ?></td>
                    <td><nobr><?= FormatDate($entry->create_time) ?></nobr></td>
                    <td><?= (int)$entry->user_id ?: 'гость' ?></td>
                    <td><?= htmlspecialchars($entry->desc()) ?></td>
                    <td><code><?= htmlspecialchars($entry->query) ?></code></td>
                    <td>
                        <code class="small"><?= htmlspecialchars(json_encode($entry->getJsonData(), JSON_UNESCAPED_UNICODE)) ?></code>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
