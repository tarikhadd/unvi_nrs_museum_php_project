<?php
declare(strict_types=1);

use App\Core\Auth;

// Automatsko učitavanje klasa iz src/
// npr. App\Models\Program → src/Models/Program.php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/src/' . str_replace(['App\\', '\\'], ['', '/'], $class) . '.php';

    if (is_file($file)) {
        require $file;
    }
});

// Prikaz grešaka dok razvijaš (na hostingu ugasiti)
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Sesija za sve posjetioce
session_start();

// Skupljaj HTML stranice da ga layout može obmotati
ob_start();

// Osnovna adresa aplikacije (lokalno s /public, na hostingu prazno)
const BASE_URL = '/unvi_nrs_museum_php_project/public';

function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

// Sigurno ispisivanje teksta u HTML (zaštita od XSS)
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Završi stranicu i ubaci je u layout
function layout_end(string $title = 'Muzej koda', string $layout = 'layout'): void
{
    $content = ob_get_clean();
    require __DIR__ . '/templates/' . $layout . '.php';
}

// Sve stranice u public/admin/ su automatski samo za admina
if (stripos($_SERVER['SCRIPT_NAME'], '/admin/') !== false) {
    if (!Auth::isAdmin()) {
        header('Location: ' . url());
        exit;
    }
}