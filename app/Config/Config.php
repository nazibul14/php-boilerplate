<?php

namespace App\Config;

class Config
{

    public static function get(string $key, $default = null)
    {
        return $_ENV[$key] ?? getenv($key) ?: $default;
    }

    /**
     * get mysql db configuration
     * @return array
     */
    public static function getMysqlConfig()
    {
        return [
          'host' => Config::get('DB_HOST', 'localhost'),
          'port' => Config::get('DB_PORT', '3306'),
          'user' => Config::get('DB_USER', 'root'),
          'pass' => Config::get('DB_PASS', ''),
          'name' => Config::get('DB_NAME', 'test'),
          'charset' => Config::get('DB_CHARSET', "utf8mb4"),
        ];
    }

}