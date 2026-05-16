<?php
$ttl = $ttl ?? 'Ivor Paine Memorial Hospital';
$cur = basename($_SERVER['PHP_SELF'], '.php');
$ok  = isset($pdo);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ttl) ?> &middot; IPMH</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%2306b6d4'/><path d='M40 28h20v18h18v20H60v18H40V66H22V46h18z' fill='white'/></svg>">
</head>
<body>
<div class="app" id="app">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main">
        <header class="topbar">
            <button class="icon-btn" id="sbToggle" aria-label="Toggle sidebar">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <div class="search">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input type="search" placeholder="Search patients, doctors, wards..." />
            </div>
            <div class="tb-actions">
                <span class="chip <?= $ok ? '' : 'bad' ?>">
                    <span class="dot"></span><?= $ok ? 'Database online' : 'Database offline' ?>
                </span>
                <button class="icon-btn" id="thToggle" aria-label="Toggle theme">
                    <svg id="thIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
                <button class="icon-btn" aria-label="Notifications">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </button>
            </div>
        </header>
        <main class="content">
