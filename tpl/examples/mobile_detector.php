<?php $yesNo = fn($v) => $v === null ? 'не удалось определить' : ($v ? 'да' : 'нет') ?>
<dl class="row">
    <dt class="col-sm-3">User-Agent</dt>
    <dd class="col-sm-9 text-break"><code><?= htmlspecialchars((string)$detect->getUserAgent()) ?></code></dd>

    <dt class="col-sm-3"><code>isMobile()</code></dt>
    <dd class="col-sm-9"><?= $yesNo($isMobile) ?></dd>

    <dt class="col-sm-3"><code>isTablet()</code></dt>
    <dd class="col-sm-9"><?= $yesNo($isTablet) ?></dd>
</dl>
