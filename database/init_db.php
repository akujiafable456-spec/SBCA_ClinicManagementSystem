<?php
/**
 * CLI-only database schema & default admin initializer.
 * Usage: php database/init_db.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}

define('DB_CONNECT_NO_AUTO_PDO', true);
require_once __DIR__ . '/../config/db_connect.php';

$schemaFile = __DIR__ . '/schema.sql';
if (!is_file($schemaFile)) {
    fwrite(STDERR, "[init_db] Missing schema file: {$schemaFile}\n");
    exit(1);
}

try {
    $pdo = get_pdo_connection();
    echo "[init_db] Connected to database successfully.\n";

    $sqlContent = file_get_contents($schemaFile);
    $lines = preg_split('/\r\n|\r|\n/', $sqlContent);
    $cleanLines = [];
    foreach ($lines as $line) {
        if (preg_match('/^\s*--/', $line)) {
            continue;
        }
        $cleanLines[] = $line;
    }

    $statements = explode(';', implode("\n", $cleanLines));
    $createdCount = 0;

    foreach ($statements as $statement) {
        $stmt = trim($statement);
        if ($stmt === '') {
            continue;
        }
        // Only run DDL statements; admin user is seeded from env vars below
        if (stripos($stmt, 'CREATE TABLE') === 0) {
            $pdo->exec($stmt);
            $createdCount++;
        }
    }

    echo "[init_db] Ensured {$createdCount} table(s) exist.\n";

    $adminUser = getenv('ADMIN_USERNAME');
    if ($adminUser === false || trim($adminUser) === '') {
        $adminUser = 'admin';
    }
    $adminPass = getenv('ADMIN_PASSWORD');
    if ($adminPass === false || $adminPass === '') {
        $adminPass = 'ClinicAdmin123!';
    }
    $adminFullName = getenv('ADMIN_FULL_NAME');
    if ($adminFullName === false || trim($adminFullName) === '') {
        $adminFullName = 'Clinic Administrator';
    }

    $passwordHash = password_hash($adminPass, PASSWORD_BCRYPT);
    $insert = $pdo->prepare(
        'INSERT IGNORE INTO staff_users (username, password, full_name) VALUES (:username, :password, :full_name)'
    );
    $insert->execute([
        ':username' => trim($adminUser),
        ':password' => $passwordHash,
        ':full_name' => trim($adminFullName),
    ]);

    if ($insert->rowCount() > 0) {
        echo "[init_db] Seeded admin account '{$adminUser}'.\n";
    } else {
        echo "[init_db] Admin account '{$adminUser}' already exists (unchanged).\n";
    }

    echo "[init_db] Database initialization complete.\n";
} catch (Throwable $e) {
    fwrite(STDERR, '[init_db] Error: ' . $e->getMessage() . "\n");
    exit(1);
}
