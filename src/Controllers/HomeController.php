<?php

namespace App\Controllers;

use App\Core\Database;
use App\Repositories\SiswaRepository;
use PDOException;

class HomeController
{
    public function index(): void
    {
        $totalSiswa = 0;
        $error = null;

        try {
            $repo = new SiswaRepository(Database::connect());
            $totalSiswa = count($repo->findAll());
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }

        $judul = 'Beranda MVC - Pertemuan 12';
        $halaman = __DIR__ . '/../../views/home.php';
        require __DIR__ . '/../../views/layout.php';
    }
}
