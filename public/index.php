<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\HomeController;
use App\Controllers\SiswaController;
use App\Core\Router;

$router = new Router();

// Route GET
$router->get('/', [HomeController::class, 'index']);
$router->get('/siswa', [SiswaController::class, 'index']);
$router->get('/siswa/tambah', [SiswaController::class, 'create']);
$router->get('/siswa/ubah', [SiswaController::class, 'edit']);

// Route POST
$router->post('/siswa/simpan', [SiswaController::class, 'store']);
$router->post('/siswa/ubah', [SiswaController::class, 'update']);
$router->post('/siswa/hapus', [SiswaController::class, 'delete']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
