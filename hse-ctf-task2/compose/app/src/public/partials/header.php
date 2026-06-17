<?php
$current = $_GET['page'] ?? 'dashboard.php';
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>BotnetV2 :: Operator Console</title>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">
        <span class="brand-mark">//</span>
        <span class="brand-name">BotnetV2</span>
        <span class="brand-tag">operator console &middot; <?= htmlspecialchars(c2_build_tag()) ?></span>
    </div>
    <nav class="nav">
        <?php foreach ($NAV as $slug => $label): ?>
            <a class="nav-item<?= $slug === $current ? ' is-active' : '' ?>"
               href="?page=<?= htmlspecialchars($slug) ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach ?>
    </nav>
    <div class="op">
        <span class="op-led"></span>
        <span class="op-name">fenrir</span>
        <span class="op-region"><?= htmlspecialchars(C2_REGION) ?></span>
    </div>
</header>
