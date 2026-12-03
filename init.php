<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);

session_start();

ob_start();

function layout_end(string $title = 'Muzej koda'): void
{
    $content = ob_get_clean();
    require __DIR__ . '/templates/layout.php';
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}