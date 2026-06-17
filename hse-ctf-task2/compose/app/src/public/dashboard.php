<?php /** @var array $C2_STATS */ /** @var array $LOGS */ ?>
<section class="page-head">
    <h1>Dashboard</h1>
    <p class="subtitle">Realtime fleet overview &middot; refresh every <?= C2_HEARTBEAT_INTERVAL ?>s</p>
</section>

<div class="stats-grid" data-c2-dashboard-stats>
    <div class="stat-card">
        <div class="stat-label">Total bots</div>
        <div class="stat-value" data-stat="total"><?= number_format($C2_STATS['total']) ?></div>
        <div class="stat-trend up" data-stat="trendUp">+24 / 24h</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Online</div>
        <div class="stat-value st-ok" data-stat="online"><?= number_format($C2_STATS['online']) ?></div>
        <div class="stat-trend" data-stat="onlinePct"><?= round($C2_STATS['online'] / $C2_STATS['total'] * 100) ?>% of fleet</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Idle</div>
        <div class="stat-value st-warn" data-stat="idle"><?= number_format($C2_STATS['idle']) ?></div>
        <div class="stat-trend" data-stat="idlePct"><?= round($C2_STATS['idle'] / $C2_STATS['total'] * 100) ?>%</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Offline</div>
        <div class="stat-value st-bad" data-stat="offline"><?= number_format($C2_STATS['offline']) ?></div>
        <div class="stat-trend down" data-stat="trendDown">-37 / 24h</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Tasks (24h)</div>
        <div class="stat-value" data-stat="tasks"><?= number_format($C2_STATS['tasks_24h']) ?></div>
        <div class="stat-trend" data-stat="errors"><?= $C2_STATS['errors_24h'] ?> errors</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Avg load</div>
        <div class="stat-value" data-stat="cpu"><?= $C2_STATS['cpu_avg'] ?>%</div>
        <div class="stat-trend" data-stat="memLine">mem <?= $C2_STATS['mem_avg'] ?>%</div>
    </div>
</div>

<section class="card">
    <h2>Recent activity</h2>
    <ul class="log-feed" id="c2-live-log-feed">
        <?php foreach (array_slice($LOGS, 0, 6) as $row): ?>
            <li class="log-row log-<?= htmlspecialchars($row['lvl']) ?>">
                <span class="log-ts"><?= htmlspecialchars($row['ts']) ?></span>
                <span class="log-lvl"><?= htmlspecialchars(strtoupper($row['lvl'])) ?></span>
                <span class="log-msg"><?= htmlspecialchars($row['msg']) ?></span>
            </li>
        <?php endforeach ?>
    </ul>
</section>
<?php
$__c2_boot = ['logs' => $LOGS, 'stats' => $C2_STATS];
?>
<script type="application/json" id="c2-dashboard-boot"><?= json_encode($__c2_boot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?></script>
