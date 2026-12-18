<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;
use App\Controllers\FileController;
use App\Controllers\ExportController;

$router = new AltoRouter();

$router->setBasePath('/daily-work-report/public');

// Public home page
$router->map('GET', '/', function () {
    $controller = new HomeController();
    $controller->index();
});

// Login
$router->map('GET', '/login', function () {
    $controller = new AuthController();
    $controller->login();
});

$router->map('POST', '/login', function () {
    $controller = new AuthController();
    $controller->loginSubmit();
});

// Signup
$router->map('GET', '/signup', function () {
    $controller = new AuthController();
    $controller->signup();
});

$router->map('POST', '/signup', function () {
    $controller = new AuthController();
    $controller->signupSubmit();
});

// Logout
$router->map('GET', '/logout', function () {
    $controller = new AuthController();
    $controller->logout();
});


// Dashboard
$router->map('GET', '/dashboard', function () {

    if (empty($_SESSION['user_id'])) {
        header('Location: /daily-work-report/public/login');
        exit;
    }

    if (($_SESSION['role'] ?? '') === 'admin') {
        $controller = new AdminController();
        $controller->reports();
        return;
    }

    http_response_code(403);
    echo 'Employee dashboard is not available yet.';
});

// Admin Reports listing
$router->map('GET', '/admin/reports', function () {
    $controller = new AdminController();
    $controller->reports();
});

// Individual report details
$router->map('GET', '/admin/reports/[i:id]', function ($id) {
    $controller = new AdminController();
    $controller->reportDetails($id);
});
// Attachment image preview
$router->map('GET', '/admin/attachments/[i:id]/preview', function ($id) {
    $controller = new FileController();
    $controller->preview($id);
});
// Attachment download
$router->map('GET', '/admin/attachments/[i:id]/download', function ($id) {
    $controller = new FileController();
    $controller->download($id);
});

// CSV export
$router->map('GET', '/admin/export/csv', function () {
    $controller = new ExportController();
    $controller->csv();
});

// Excel export
$router->map('GET', '/admin/export/excel', function () {
    $controller = new ExportController();
    $controller->excel();
});

// Match and execute route
$match = $router->match();

if ($match && is_callable($match['target'])) {
    call_user_func_array($match['target'], $match['params']);
} else {
    http_response_code(404);
    echo '404 - Page Not Found';
}
