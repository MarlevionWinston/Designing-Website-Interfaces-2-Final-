<?php

require __DIR__ . '/../mavericks_data.php';

function assertSameValue($expected, $actual, string $message): void
{
    if ($expected !== $actual) {
        throw new RuntimeException($message . ' Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . '.');
    }
}

function assertThrows(callable $callback, string $message, string $exceptionClass = RuntimeException::class): void
{
    try {
        $callback();
    } catch (Throwable $exception) {
        if ($exception instanceof $exceptionClass) {
            return;
        }
        throw new RuntimeException($message . ' Unexpected exception: ' . get_class($exception) . '.');
    }

    throw new RuntimeException($message);
}

$connection = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$missingTableConnection = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
assertThrows(
    static function () use ($missingTableConnection): void {
        fetchMavericksPlayers($missingTableConnection);
    },
    'A missing source table should report a database error.',
    PDOException::class
);

$connection->exec(
    'CREATE TABLE `mavericks_2` '
    . '(`Name` TEXT NOT NULL, `PPG` REAL, `APG` REAL, `RPG` REAL, `3PA` REAL)'
);
$insert = $connection->prepare(
    'INSERT INTO `mavericks_2` (`Name`, `PPG`, `APG`, `RPG`, `3PA`) '
    . 'VALUES (:name, :ppg, :apg, :rpg, :three_pa)'
);
$fixturePlayers = [
    ['name' => 'Player One', 'ppg' => 20.0, 'apg' => 4.0, 'rpg' => 5.0, 'three_pa' => 2.0],
    ['name' => 'Player Two', 'ppg' => 10.0, 'apg' => 8.0, 'rpg' => 12.0, 'three_pa' => 1.0],
    ['name' => 'Player Three', 'ppg' => 15.0, 'apg' => 3.0, 'rpg' => 4.0, 'three_pa' => 6.0],
];

foreach ($fixturePlayers as $player) {
    $insert->execute([
        ':name' => $player['name'],
        ':ppg' => $player['ppg'],
        ':apg' => $player['apg'],
        ':rpg' => $player['rpg'],
        ':three_pa' => $player['three_pa'],
    ]);
}

$players = fetchMavericksPlayers($connection);
assertSameValue(3, count($players), 'The complete player roster should be returned.');
assertSameValue('Player One', $players[0]['name'], 'The query should order players by points per game.');
assertSameValue(20.0, $players[0]['ppg'], 'Database numeric values should be normalized to numbers.');
assertSameValue('Player Two', findStatLeader($players, 'apg')['name'], 'Assists leader should match the highest APG value.');
assertSameValue('Player Two', findStatLeader($players, 'rpg')['name'], 'Rebounds leader should match the highest RPG value.');
assertSameValue('Player Three', findStatLeader($players, 'three_pa')['name'], 'Three-point attempts leader should match the highest 3PA value.');
assertSameValue(null, findStatLeader([], 'ppg'), 'An empty table should have no stat leader.');

assertThrows(
    static function () use ($players): void {
        findStatLeader($players, 'unknown');
    },
    'Unknown stats should be rejected.',
    InvalidArgumentException::class
);

$connection->exec('UPDATE `mavericks_2` SET `PPG` = "invalid" WHERE `Name` = "Player One"');
assertThrows(
    static function () use ($connection): void {
        fetchMavericksPlayers($connection);
    },
    'Invalid database stat values should fail visibly instead of being displayed.'
);

$connection->exec('DELETE FROM `mavericks_2`');
assertSameValue([], fetchMavericksPlayers($connection), 'An empty source table should return an empty roster.');

echo "PASS: roster retrieval, stat accuracy, empty results, and invalid-data reliability.\n";
