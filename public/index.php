<?php

declare(strict_types=1);

define('APP_START', microtime(true));

// Autoload
require_once dirname(__DIR__) . '/vendor/autoload.php';

// Config (sets constants, starts session)
require_once dirname(__DIR__) . '/config/app.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\BlogController;
use App\Controllers\AdminController;

$router = new Router();

// ── Public routes ──────────────────────────────────────────────────────────
$router->get('/',           [HomeController::class, 'index']);
$router->get('/about',      [HomeController::class, 'about']);
$router->get('/courses',    [HomeController::class, 'courses']);
$router->get('/admission',  [HomeController::class, 'admission']);
$router->post('/admission', [HomeController::class, 'submitAdmission']);
$router->post('/demo',      [HomeController::class, 'submitDemo']);
$router->get('/contact',    [HomeController::class, 'contact']);
$router->post('/contact',   [HomeController::class, 'submitContact']);

// ── Blog routes ────────────────────────────────────────────────────────────
$router->get('/blog',         [BlogController::class, 'index']);
$router->get('/blog/{slug}',  [BlogController::class, 'show']);

// ── Auth routes ────────────────────────────────────────────────────────────
$router->get('/login',                  [AuthController::class, 'showLogin']);
$router->get('/auth/google',            [AuthController::class, 'redirectToGoogle']);
$router->get('/auth/google/callback',   [AuthController::class, 'handleCallback']);
$router->get('/logout',                 [AuthController::class, 'logout']);

// ── Admin routes ───────────────────────────────────────────────────────────
$router->get('/admin',                            [AdminController::class, 'dashboard']);
$router->get('/admin/blogs',                      [AdminController::class, 'blogs']);
$router->get('/admin/blogs/create',               [AdminController::class, 'createBlogForm']);
$router->post('/admin/blogs/create',              [AdminController::class, 'storeBlog']);
$router->get('/admin/blogs/{id}/edit',            [AdminController::class, 'editBlogForm']);
$router->post('/admin/blogs/{id}/edit',           [AdminController::class, 'updateBlog']);
$router->post('/admin/blogs/{id}/delete',         [AdminController::class, 'deleteBlog']);
$router->post('/admin/generate-blog',             [AdminController::class, 'generateBlog']);
$router->get('/admin/admissions',                 [AdminController::class, 'admissions']);
$router->post('/admin/admissions/{id}/status',    [AdminController::class, 'updateAdmissionStatus']);

$router->dispatch();
