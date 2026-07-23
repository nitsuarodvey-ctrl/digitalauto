<?php

declare(strict_types=1);

/**
 * Migration calistirici.
 * Kullanim: php database/migrate.php
 *
 * database/migrations klasorundeki *.sql dosyalarini isim sirasina gore
 * calistirir ve daha once calistirilanlari `migrations` tablosunda tutarak atlar.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Bu betik yalnizca komut satirindan calistirilabilir.');
}

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/Core/Database.php';

use App\Core\Database;

$pdo = Database::connection();

$pdo->exec(<<<SQL
    CREATE TABLE IF NOT EXISTS migrations (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        migration VARCHAR(180) NOT NULL,
        executed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY uq_migrations_name (migration)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
SQL);

$alreadyRun = $pdo->query('SELECT migration FROM migrations')->fetchAll(PDO::FETCH_COLUMN);

$migrationFiles = glob(__DIR__ . '/migrations/*.sql') ?: [];
sort($migrationFiles);

$executedCount = 0;

foreach ($migrationFiles as $file) {
    $name = basename($file);

    if (in_array($name, $alreadyRun, true)) {
        echo "  [atlandi]  {$name}\n";
        continue;
    }

    $sql = file_get_contents($file);
    if ($sql === false) {
        fwrite(STDERR, "Dosya okunamadi: {$name}\n");
        exit(1);
    }

    $statements = splitSqlStatements($sql);

    try {
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if ($statement === '') {
                continue;
            }
            $pdo->exec($statement);
        }

        $stmt = $pdo->prepare('INSERT INTO migrations (migration) VALUES (:migration)');
        $stmt->execute(['migration' => $name]);

        $executedCount++;
        echo "  [calistirildi] {$name}\n";
    } catch (Throwable $e) {
        // MySQL/MariaDB, CREATE TABLE gibi DDL ifadelerinde islemi otomatik
        // olarak sonlandirir. Bu nedenle burada aktif bir islem varsa geri al.
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        fwrite(STDERR, "HATA ({$name}): {$e->getMessage()}\n");
        exit(1);
    }
}

echo "\nTamamlandi. {$executedCount} yeni migration calistirildi.\n";

/**
 * Basit ";" ayirici. Migration dosyalarinda string icinde ";" gecmeyecegi
 * varsayimiyla calisir (CREATE TABLE / ALTER TABLE gibi DDL ifadeleri icin yeterlidir).
 *
 * @return array<int, string>
 */
function splitSqlStatements(string $sql): array
{
    // Yorum satirlarini (--) temizle, sonra ";" ile ayir.
    $lines = explode("\n", $sql);
    $clean = array_filter($lines, static fn (string $line): bool => !str_starts_with(trim($line), '--'));

    return explode(';', implode("\n", $clean));
}
