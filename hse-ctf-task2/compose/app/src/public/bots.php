<?php /** @var array $BOTS */ ?>
<section class="page-head">
    <h1>Bots</h1>
    <p class="subtitle"><?= count($BOTS) ?> shown &middot; filtered by region <code><?= htmlspecialchars(C2_REGION) ?></code></p>
</section>

<section class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>IP</th>
                <th>OS</th>
                <th>Arch</th>
                <th>Country</th>
                <th>Status</th>
                <th>Last seen</th>
            </tr>
        </thead>
        <tbody data-c2-bots-tbody>
            <?php foreach ($BOTS as $b): ?>
                <tr>
                    <td><code><?= htmlspecialchars($b['id']) ?></code></td>
                    <td><?= htmlspecialchars($b['ip']) ?></td>
                    <td><?= htmlspecialchars($b['os']) ?></td>
                    <td><?= htmlspecialchars($b['arch']) ?></td>
                    <td><?= htmlspecialchars($b['country']) ?></td>
                    <td><span class="pill <?= c2_status_class($b['status']) ?>" data-c2-bot-status><?= htmlspecialchars($b['status']) ?></span></td>
                    <td class="muted" data-c2-last-seen><?= htmlspecialchars($b['last_seen']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</section>
<script type="application/json" id="c2-bots-boot"><?= json_encode(['bots' => array_values($BOTS)], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS) ?></script>
