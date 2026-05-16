<?php

$srv = getenv('DB_HOST') ?: 'VICTUS15\\SQLEXPRESS';
$db  = getenv('DB_NAME') ?: 'IvorPaineHospital';
$usr = getenv('DB_USER') ?: '';
$pwd = getenv('DB_PASS') ?: '';

try {
    $dsn = "sqlsrv:Server={$srv};Database={$db};TrustServerCertificate=yes;Encrypt=yes";
    
    $pdo = new PDO($dsn, $usr, $pwd, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    die('<div style="font-family:Inter,sans-serif;padding:2rem;background:#0a0e1a;color:#f87171;height:100vh;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:1rem;"><h1 style="margin:0;">Database Connection Failed</h1><p style="opacity:.7;">' . htmlspecialchars($e->getMessage()) . '</p></div>');
}

function qOne(PDO $pdo, string $sql): int {
    try {
        $r = $pdo->query($sql)->fetchColumn();
        return (int)$r;
    } catch (PDOException $e) {
        return 0;
    }
}