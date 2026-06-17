<?php /** @var array $MODULES */ ?>
<section class="page-head">
    <h1>Modules</h1>
    <p class="subtitle">Loadable modules, hot-shipped to bots over secure channel</p>
</section>

<section class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Module</th>
                <th>Version</th>
                <th>Size</th>
                <th>Platforms</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($MODULES as $m): ?>
                <tr>
                    <td><code><?= htmlspecialchars($m['name']) ?></code></td>
                    <td><?= htmlspecialchars($m['version']) ?></td>
                    <td class="muted"><?= htmlspecialchars($m['size']) ?></td>
                    <td class="muted"><?= htmlspecialchars($m['platforms']) ?></td>
                    <td><span class="pill <?= c2_status_class($m['status']) ?>"><?= htmlspecialchars($m['status']) ?></span></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>

<section class="card subtle">
    <p class="muted small">
        ops note: модули отдаются ботам в зашифрованном виде поверх secure-канала.
        Параметры канала и хранилища ключей конфигурируются на стороне C2;
        runtime-настройки лежат рядом с index'ом панели.
    </p>
</section>
