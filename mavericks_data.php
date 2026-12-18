<?php

function createDatabaseConnection(): PDO
{
    $settings = [];
    $localConfigPath = __DIR__ . '/database.local.php';
    if (is_file($localConfigPath)) {
        $settings = require $localConfigPath;
        if (!is_array($settings)) {
            throw new RuntimeException('database.local.php must return an array.');
        }
    }

    $setting = static function (string $key, string $environmentName, string $default) use ($settings): string {
        $environmentValue = getenv($environmentName);
        if ($environmentValue !== false) {
            return $environmentValue;
        }

        return isset($settings[$key]) ? (string) $settings[$key] : $default;
    };

    $dsn = $setting(
        'dsn',
        'NBA_DB_DSN',
        'mysql:host=127.0.0.1;port=3306;dbname=websited_marlevion;charset=utf8mb4'
    );

    return new PDO(
        $dsn,
        $setting('username', 'NBA_DB_USER', 'root'),
        $setting('password', 'NBA_DB_PASSWORD', ''),
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

function fetchMavericksPlayers(PDO $connection): array
{
    $sql = 'SELECT `Name`, `PPG`, `APG`, `RPG`, `3PA` '
        . 'FROM `mavericks_2` '
        . 'ORDER BY `PPG` DESC, `Name` ASC';
    $statement = $connection->query($sql);
    $records = $statement->fetchAll(PDO::FETCH_ASSOC);
    $players = [];

    foreach ($records as $record) {
        $name = trim((string) ($record['Name'] ?? ''));
        if ($name === '') {
            throw new RuntimeException('The Mavericks stats table contains a player with no name.');
        }

        $player = ['name' => $name];
        foreach (['PPG' => 'ppg', 'APG' => 'apg', 'RPG' => 'rpg', '3PA' => 'three_pa'] as $column => $key) {
            $value = $record[$column] ?? null;
            if (!is_numeric($value) || !is_finite((float) $value)) {
                throw new RuntimeException('The Mavericks stats table contains a non-numeric ' . $column . ' value.');
            }
            $player[$key] = (float) $value;
        }

        $players[] = $player;
    }

    return $players;
}

function findStatLeader(array $players, string $stat): ?array
{
    if (!in_array($stat, ['ppg', 'apg', 'rpg', 'three_pa'], true)) {
        throw new InvalidArgumentException('Unsupported player statistic: ' . $stat);
    }

    if ($players === []) {
        return null;
    }

    $leader = $players[0];
    foreach ($players as $player) {
        if ($player[$stat] > $leader[$stat]) {
            $leader = $player;
        }
    }

    return $leader;
}
