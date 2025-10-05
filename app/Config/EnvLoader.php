<?php

namespace App\Config;

class EnvLoader
{

    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            throw new \Exception('.env file not found at: ' . $path);
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '#') === 0) {
                continue;
            }
            [$name, $value] = array_map('trim',
              explode('=', $line, 2) + [1 => '']);
            $value = trim($value, "\"' ");
            $_ENV[$name] = $value;
            putenv("$name=$value");
        }
    }

}