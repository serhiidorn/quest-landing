<?php

declare(strict_types=1);

use Archive\Api;
use Archive\App;
use Archive\Page;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = App::boot();
$method = is_string($_SERVER['REQUEST_METHOD'] ?? null) ? $_SERVER['REQUEST_METHOD'] : 'GET';
$uri = is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

if (str_starts_with($path, '/api/')) {
    $address = is_string($_SERVER['REMOTE_ADDR'] ?? null) ? $_SERVER['REMOTE_ADDR'] : '';
    $input = $method === 'GET' ? $_GET : json_decode((string) file_get_contents('php://input', length: 10_000), true);
    [$status, $answer] = (new Api($app))->handle($method, $path, is_array($input) ? $input : [], $address, new DateTimeImmutable());

    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($answer, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

    return;
}

$page = new Page($app, getenv('APP_URL') ?: 'http://localhost:8100');
match ($path) {
    '/' => $page->show('uk'),
    '/en/' => $page->show('en'),
    '/sitemap.xml' => $page->sitemap(),
    '/robots.txt' => $page->robots(),
    default => $page->notFound(),
};
