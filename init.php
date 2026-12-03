<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

const BASE_URL = '/unvi_nrs_museum_php_project/public';

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

ob_start();

function layout_end(string $title = 'Muzej koda', string $layout = 'layout'): void
{
    $content = ob_get_clean();
    require __DIR__ . '/templates/' . $layout . '.php';
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}