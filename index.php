<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($uri === '/' || $uri === '') {
    home();
} elseif ($uri === '/about') {
    about();
} else {
    notFound();
}

function home() {
    echo "<h1>Home page</h1><p>Welcome to my PHP framework.</p>";
}

function about() {
    echo "<h1>About page</h1><p>This page is handled by the front controller.</p>";
}

function notFound() {
    http_response_code(404);
    echo "<h1>404</h1><p>Page not found.</p>";
}
