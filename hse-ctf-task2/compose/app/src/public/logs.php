<?php /** @var array $LOGS */ ?>
<section class="page-head">
    <h1>Activity log</h1>
    <p class="subtitle">Same live buffer as Dashboard &middot; <?= C2_HEARTBEAT_INTERVAL ?>s heartbeat</p>
</section>

<section class="card">
    <ul class="log-feed log-feed--full" id="c2-full-log-feed">
        <?php foreach (array_slice($LOGS, 0, 6) as $row): ?>
            <li class="log-row log-<?= htmlspecialchars($row['lvl']) ?>">
                <span class="log-ts"><?= htmlspecialchars($row['ts']) ?></span>
                <span class="log-lvl"><?= htmlspecialchars(strtoupper($row['lvl'])) ?></span>
                <span class="log-msg"><?= htmlspecialchars($row['msg']) ?></span>
            </li>
        <?php endforeach ?>
    </ul>
</section>
<script type="application/json" id="c2-logs-boot"><?= json_encode(['logs' => $LOGS], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?></script>
