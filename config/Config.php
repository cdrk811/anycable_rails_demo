<?php

namespace Config;

class Config
{
    /**
     * Get application configuration
     * 
     * @param string $key Configuration key (use dot notation for nested values)
     * @param mixed $default Default value
     * @return mixed
     */
    public static function get($key, $default = null)
    {
        $config = [
            'app' => [
                'name' => Env::get('APP_NAME', 'MyApp'),
                'env' => Env::get('APP_ENV', 'production'),
                'debug' => Env::toBool(Env::get('APP_DEBUG', false)),
                'url' => Env::get('APP_URL', 'http://localhost'),
                'key' => Env::get('APP_KEY'),
            ],
            'database' => [
                'host' => Env::get('DB_HOST', 'localhost'),
                'port' => Env::get('DB_PORT', '3306'),
                'name' => Env::get('DB_NAME'),
                'user' => Env::get('DB_USER'),
                'password' => Env::get('DB_PASS'),
            ],
            'mail' => [
                'host' => Env::get('MAIL_HOST'),
                'port' => Env::get('MAIL_PORT', 587),
                'username' => Env::get('MAIL_USER'),
                'password' => Env::get('MAIL_PASS'),
                'from' => Env::get('MAIL_FROM'),
            ],
            'session' => [
                'lifetime' => Env::get('SESSION_LIFETIME', 120),
            ],
        ];

        return self::getNestedValue($config, $key, $default);
    }

    /**
     * Get nested array value using dot notation
     * 
     * @param array $array
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    private static function getNestedValue($array, $key, $default = null)
    {
        if (array_key_exists($key, $array)) {
            return $array[$key];
        }

        foreach (explode('.', $key) as $segment) {
            if (is_array($array) && array_key_exists($segment, $array)) {
                $array = $array[$segment];
            } else {
                return $default;
            }
        }

        return $array;
    }
}
