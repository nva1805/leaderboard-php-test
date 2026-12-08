<?php

namespace Leaderboard;

use PDO;
use RuntimeException;

require_once __DIR__ . '/Text.php';

class Database
{
    public static function connect(): PDO
    {
        $configFile = dirname(__DIR__) . '/.env';
        $config = is_file($configFile) ? @parse_ini_file($configFile, false, INI_SCANNER_RAW) : [];
        if ($config === false) {
            throw new RuntimeException(Text::DATABASE_CONFIG_UNREADABLE);
        }

        $host = self::getSetting('DB_HOST', $config);
        $port = self::getSetting('DB_PORT', $config);
        $name = self::getSetting('DB_NAME', $config);
        $user = self::getSetting('DB_USER', $config);
        $password = self::getSetting('DB_PASSWORD', $config);

        if ($host === '' || $name === '' || $user === '') {
            throw new RuntimeException(Text::DATABASE_CONFIG_INCOMPLETE);
        }

        $dsn = "mysql:host=$host;dbname=$name;charset=utf8mb4";
        if ($port !== '') {
            $dsn .= ";port=$port";
        }

        return new PDO(
            $dsn,
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    private static function getSetting(string $name, array $config): string
    {
        $value = getenv($name);
        return $value === false ? ($config[$name] ?? '') : $value;
    }
}
