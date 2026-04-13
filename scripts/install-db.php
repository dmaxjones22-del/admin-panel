<?php
/**
 * Create schema and seed data. Run once after starting MySQL in XAMPP:
 *   php scripts/install-db.php
 */
declare(strict_types=1);

$base = dirname(__DIR__);
require $base . '/config/database.php';

$cfg = require $base . '/config/database.php';

$schemaPath = $base . '/database/schema.sql';
if (!is_readable($schemaPath)) {
    fwrite(STDERR, "Missing database/schema.sql\n");
    exit(1);
}

$sql = file_get_contents($schemaPath);
if ($sql === false) {
    fwrite(STDERR, "Could not read schema.\n");
    exit(1);
}

$mysqli = @new mysqli($cfg['host'], $cfg['user'], $cfg['password'], '', $cfg['port']);
if ($mysqli->connect_error) {
    fwrite(STDERR, 'MySQL connection failed: ' . $mysqli->connect_error . "\n");
    exit(1);
}

$mysqli->set_charset('utf8mb4');

if (!$mysqli->multi_query($sql)) {
    fwrite(STDERR, 'Schema error: ' . $mysqli->error . "\n");
    exit(1);
}
while ($mysqli->more_results() && $mysqli->next_result()) {
}

require $base . '/includes/db.php';
require $base . '/database/seed.php';

try {
    fusion_run_seed(fusion_db());
} catch (Throwable $e) {
    fwrite(STDERR, 'Seed failed: ' . $e->getMessage() . "\n");
    exit(1);
}

echo "OK: database fusion_admin created and seeded.\n";
exit(0);
