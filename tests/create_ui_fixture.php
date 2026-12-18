<?php

if ($argc !== 2) {
    fwrite(STDERR, "Usage: php tests/create_ui_fixture.php <sqlite-file>\n");
    exit(2);
}

$fixturePath = $argv[1];
if (file_exists($fixturePath)) {
    fwrite(STDERR, "Refusing to overwrite an existing file.\n");
    exit(1);
}

$connection = new PDO('sqlite:' . $fixturePath, null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$connection->exec(
    'CREATE TABLE `mavericks_2` '
    . '(`Name` TEXT NOT NULL, `PPG` REAL, `APG` REAL, `RPG` REAL, `3PA` REAL)'
);
$insert = $connection->prepare(
    'INSERT INTO `mavericks_2` (`Name`, `PPG`, `APG`, `RPG`, `3PA`) '
    . 'VALUES (?, ?, ?, ?, ?)'
);
$insert->execute(['Fixture Scorer', 24.0, 3.0, 5.0, 4.0]);
$insert->execute(['Fixture Playmaker', 12.0, 9.0, 7.0, 2.0]);
$insert->execute(['Fixture Rebounder', 15.0, 2.0, 13.0, 1.0]);

echo "Created a test-only UI fixture at {$fixturePath}.\n";
