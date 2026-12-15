<?php

namespace App\Controllers;

use App\Core\Database;
use App\Models\Siswa;
use App\Repositories\SiswaRepository;
use PDOException;

class SiswaController
{
    private function getRepository(): SiswaRepository
    {
        return new SiswaRepository(Database::connect());
    }

    public function index(): void
    {
        $siswa = [];
        $error = $_GET['error'] ?? null;
        $pesan = $_GET['pesan'] ?? null;

        try {
            $siswa = $this->getRepository()->findAll();
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
        }

        $judul = 'Daftar Siswa - Pertemuan 12';
        $halaman = __DIR__ . '/../../views/siswa/index.php';
        require __DIR__ . '/../../views/layout.php';
    }

    public function create(): void
    {
        $mode = 'tambah';
        $dataSiswa = [
            'nis' => '',
            'nama' => '',
            'nilai' => '',
        ];
        $error = null;

        $judul = 'Tambah Siswa - Pertemuan 12';
        $halaman = __DIR__ . '/../../views/siswa/form.php';
        require __DIR__ . '/../../views/layout.php';
    }

    public function store(): void
    {
        $nis = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $nilai = (int) ($_POST['nilai'] ?? 0);

        $model = new Siswa($nis, $nama, $nilai);

        if (!$model->isValid()) {
            $mode = 'tambah';
            $dataSiswa = ['nis' => $nis, 'nama' => $nama, 'nilai' => $nilai];
            $error = 'Input tidak valid. Pastikan NIS, Nama, dan Nilai (0-100) terisi benar.';
            $judul = 'Tambah Siswa - Pertemuan 12';
            $halaman = __DIR__ . '/../../views/siswa/form.php';
            require __DIR__ . '/../../views/layout.php';
            return;
        }

        try {
            $repo = $this->getRepository();
            if ($repo->findByNis($nis) !== null) {
                $mode = 'tambah';
                $dataSiswa = ['nis' => $nis, 'nama' => $nama, 'nilai' => $nilai];
                $error = 'NIS sudah terdaftar.';
                $judul = 'Tambah Siswa - Pertemuan 12';
                $halaman = __DIR__ . '/../../views/siswa/form.php';
                require __DIR__ . '/../../views/layout.php';
                return;
            }

            $repo->save($model);
            header('Location: /siswa?pesan=' . urlencode('Data siswa berhasil ditambahkan.'));
            exit;
        } catch (PDOException $e) {
            $mode = 'tambah';
            $dataSiswa = ['nis' => $nis, 'nama' => $nama, 'nilai' => $nilai];
            $error = 'Database error: ' . $e->getMessage();
            $judul = 'Tambah Siswa - Pertemuan 12';
            $halaman = __DIR__ . '/../../views/siswa/form.php';
            require __DIR__ . '/../../views/layout.php';
        }
    }

    public function edit(): void
    {
        $nis = trim($_GET['nis'] ?? '');
        $error = null;

        try {
            $dataSiswa = $nis !== '' ? $this->getRepository()->findByNis($nis) : null;
        } catch (PDOException $e) {
            $error = 'Database error: ' . $e->getMessage();
            $dataSiswa = null;
        }

        if (!$dataSiswa) {
            header('Location: /siswa?error=' . urlencode('Data siswa tidak ditemukan.'));
            exit;
        }

        $mode = 'ubah';
        $judul = 'Ubah Siswa - Pertemuan 12';
        $halaman = __DIR__ . '/../../views/siswa/form.php';
        require __DIR__ . '/../../views/layout.php';
    }

    public function update(): void
    {
        $nisLama = trim($_POST['nis_lama'] ?? '');
        $nisBaru = trim($_POST['nis'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $nilai = (int) ($_POST['nilai'] ?? 0);

        $model = new Siswa($nisBaru, $nama, $nilai);

        if ($nisLama === '' || !$model->isValid()) {
            $mode = 'ubah';
            $dataSiswa = ['nis_lama' => $nisLama, 'nis' => $nisBaru, 'nama' => $nama, 'nilai' => $nilai];
            $error = 'Input tidak valid. Pastikan semua field terisi benar.';
            $judul = 'Ubah Siswa - Pertemuan 12';
            $halaman = __DIR__ . '/../../views/siswa/form.php';
            require __DIR__ . '/../../views/layout.php';
            return;
        }

        try {
            $this->getRepository()->update($nisLama, $model);
            header('Location: /siswa?pesan=' . urlencode('Data siswa berhasil diperbarui.'));
            exit;
        } catch (PDOException $e) {
            $mode = 'ubah';
            $dataSiswa = ['nis_lama' => $nisLama, 'nis' => $nisBaru, 'nama' => $nama, 'nilai' => $nilai];
            $error = 'Database error: ' . $e->getMessage();
            $judul = 'Ubah Siswa - Pertemuan 12';
            $halaman = __DIR__ . '/../../views/siswa/form.php';
            require __DIR__ . '/../../views/layout.php';
        }
    }

    public function delete(): void
    {
        $nis = trim($_POST['nis'] ?? '');

        if ($nis === '') {
            header('Location: /siswa?error=' . urlencode('NIS tidak valid.'));
            exit;
        }

        try {
            $terhapus = $this->getRepository()->delete($nis);
            if ($terhapus > 0) {
                header('Location: /siswa?pesan=' . urlencode('Data siswa berhasil dihapus.'));
            } else {
                header('Location: /siswa?error=' . urlencode('Data siswa tidak ditemukan.'));
            }
            exit;
        } catch (PDOException $e) {
            header('Location: /siswa?error=' . urlencode('Database error: ' . $e->getMessage()));
            exit;
        }
    }
}
