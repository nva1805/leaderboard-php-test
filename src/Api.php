<?php

namespace Leaderboard;

use Throwable;

require_once __DIR__ . '/Text.php';

class Api
{
    public static function requireGet(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            header('Allow: GET');
            self::sendError(Text::METHOD_NOT_ALLOWED, 405);
        }
    }

    public static function getPositiveInt(string $name, ?int $default = null): int
    {
        if (!array_key_exists($name, $_GET) && $default !== null) {
            return $default;
        }

        $value = filter_var($_GET[$name] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($value === false) {
            self::sendError(sprintf(Text::POSITIVE_INTEGER_REQUIRED, $name), 400);
        }

        return $value;
    }

    public static function send(array $data, int $status = 200): void
    {
        $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo $json;
        exit;
    }

    public static function sendError(string $message, int $status): void
    {
        self::send(['error' => $message], $status);
    }

    public static function sendServerError(Throwable $error): void
    {
        error_log((string) $error);
        self::sendError(Text::DATA_UNAVAILABLE, 500);
    }
}
