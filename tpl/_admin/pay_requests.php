<div class="container-fluid">
    <div class="row">
        <div class="col">
            <h1 class="my-4">Заявки на оплату</h1>
            <p class="text-secondary">
                Модуль <code>pay_request</code>: форма без магазина, оплата через текущую платёжную систему.
                Включается <code>PAY_REQUEST_IS_ENABLED=true</code> в <code>.env</code>.
            </p>
            <?php
            IncludeCom('_dev/xl_table', [
                'tableHeader'           => $tableHeader,
                'tableHeaderEnd'        => $tableHeaderEnd,
                'tableHeaderEndFilters' => $tableHeaderEndFilters,
                'colWidths'             => $colWidths,
                'tableData'             => $tableData,
                'tableDataEnd'          => $tableDataEnd,
                'defaultTableValues'    => $defaultTableValues,
                'tableFilters'          => $tableFilters,
            ]);
            ?>
        </div>
    </div>
</div>
