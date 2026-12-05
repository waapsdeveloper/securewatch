<?php

$command = $argv[1] ?? '';
$path = $argv[2] ?? '';

if ($path === '' || ! is_file($path)) {
    fwrite(STDERR, "Env file was not found: {$path}\n");
    exit(1);
}

function env_get(string $raw, string $key): string
{
    if (! preg_match('/^'.preg_quote($key, '/').'=(.*)$/m', $raw, $matches)) {
        return '';
    }

    return trim($matches[1], " \t\"'");
}

function env_set(string $raw, string $key, string $value): string
{
    if (preg_match('/[\s#"\'\\\\$]/', $value)) {
        $value = '"'.str_replace(['\\', '"'], ['\\\\', '\\"'], $value).'"';
    }

    $replacement = $key.'='.$value;
    $pattern = '/^'.preg_quote($key, '/').'=.*/m';

    if (preg_match($pattern, $raw)) {
        return preg_replace($pattern, $replacement, $raw);
    }

    return rtrim($raw).PHP_EOL.$replacement.PHP_EOL;
}

if ($command === 'prepare') {
    $created = ($argv[3] ?? '0') === '1';
    $domain = $argv[4] ?? 'localhost';
    $raw = file_get_contents($path);

    if ($created) {
        $raw = env_set($raw, 'APP_NAME', 'SecureWatch');
        $raw = env_set($raw, 'APP_ENV', 'production');
        $raw = env_set($raw, 'APP_DEBUG', 'false');
        $raw = env_set($raw, 'APP_URL', 'https://'.$domain);
    }

    foreach (['APP_URL', 'DB_CONNECTION', 'DB_HOST', 'DB_PORT', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD'] as $key) {
        $value = getenv($key);
        if ($value !== false && $value !== '') {
            $raw = env_set($raw, $key, $value);
        }
    }

    file_put_contents($path, $raw);
    exit(0);
}

if ($command === 'check') {
    $raw = file_get_contents($path);
    $database = env_get($raw, 'DB_DATABASE');
    $username = env_get($raw, 'DB_USERNAME');
    $password = env_get($raw, 'DB_PASSWORD');

    if ($database === '' || $username === '' || $password === '' || $username === 'root') {
        fwrite(STDERR, "The Hostinger database is not in .env yet.\n");
        fwrite(STDERR, "Create the MySQL database in hPanel, then set DB_DATABASE, DB_USERNAME, and DB_PASSWORD in:\n");
        fwrite(STDERR, "  {$path}\n");
        fwrite(STDERR, "Run ./scripts/setup.sh again after saving .env.\n");
        exit(1);
    }

    exit(0);
}

fwrite(STDERR, "Unknown env command.\n");
exit(1);
