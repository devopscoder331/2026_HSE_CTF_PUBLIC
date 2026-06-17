<?php /** @var array $TASKS */ ?>
<section class="page-head">
    <h1>Tasks</h1>
    <p class="subtitle">Active and recently dispatched jobs</p>
</section>

<section class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Targets</th>
                <th>Status</th>
                <th>Progress</th>
                <th>Started</th>
            </tr>
        </thead>
        <tbody data-c2-tasks-tbody>
            <?php foreach ($TASKS as $t): ?>
                <tr>
                    <td><code><?= htmlspecialchars($t['id']) ?></code></td>
                    <td><?= htmlspecialchars($t['name']) ?></td>
                    <td class="muted"><?= htmlspecialchars($t['targets']) ?></td>
                    <td><span class="pill <?= c2_status_class($t['status']) ?>"><?= htmlspecialchars($t['status']) ?></span></td>
                    <td>
                        <div class="bar"><div class="bar-fill" style="width: <?= (int)$t['progress'] ?>%"></div></div>
                        <span class="muted" data-c2-task-pct><?= (int)$t['progress'] ?>%</span>
                    </td>
                    <td class="muted"><?= htmlspecialchars($t['started']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>
<script type="application/json" id="c2-tasks-boot"><?= json_encode(['tasks' => array_values($TASKS)], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?></script>
