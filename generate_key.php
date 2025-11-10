<?php
declare(strict_types=1);

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from CLI.\n";
    exit(1);
}

require_once __DIR__ . '/config/Database.php';

$db = new Database();
$pdo = $db->getConnection();

$lengthBytes = 24; // даст 48 hex chars
$raw = bin2hex(random_bytes($lengthBytes));
$openKey = 'rk_' . substr($raw, 0, 32); 
$hash = password_hash($openKey, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO api_keys (api_key, user_id, is_active) VALUES (:api_key, :user_id, :is_active)");
    $stmt->execute([
        ':api_key' => $hash,
        ':user_id' => 1,
        ':is_active' => 1
    ]);

    $id = $pdo->lastInsertId();
    echo "API key created (id={$id}).\n";
    echo "SAVE THIS KEY (it will not be shown again):\n\n";
    echo $openKey . "\n\n";
    echo "After saving the key, DELETE this file generate_key.php.\n";

} catch (PDOException $e) {
    fwrite(STDERR, "DB error: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
