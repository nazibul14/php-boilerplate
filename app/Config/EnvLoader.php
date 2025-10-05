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
            /** Trim whitespace from the line */
            $line = trim($line);

            /** Ignore lines that are completely empty or are full-line comments */
            if (empty($line) || strncmp($line, '#', 1) === 0) {
                continue;
            }

            /** Find the position of the first equals sign */
            $equalsPos = strpos($line, '=');

            /** Check for invalid lines that don't contain an '=' */
            if ($equalsPos === false) {
                continue;
            }

            /** *Everything before the first '=' sign is the key */
            $key = trim(substr($line, 0, $equalsPos));

            /** Everything after the first '=' sign is the raw value */
            $rawValue = substr($line, $equalsPos + 1);

            /** Find the position of an unquoted '#' character for an inline comment */
            $commentPos = strpos($rawValue, '#');

            if ($commentPos !== false) {
                /** Strip everything from '#' onwards */
                $rawValue = substr($rawValue, 0, $commentPos);
            }

            /** Clean up the value */
            $value = trim($rawValue);

            /** Remove any surrounding quotes (single or double) from the value */
            $isQuoted = (strlen($value) > 1) && (
                (substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                (substr($value, 0, 1) === "'" && substr($value, -1) === "'")
              );

            if ($isQuoted) {
                // Remove the first and last character (the quotes)
                $value = substr($value, 1, -1);
            }

            if (!empty($key)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }

    }

}