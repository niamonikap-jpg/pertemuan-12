<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) ($judul ?? 'MVC Pertemuan 12'), ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 860px;
            margin: 30px auto;
            padding: 0 16px;
            line-height: 1.5;
        }
        nav {
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
            display: flex;
            gap: 14px;
        }
        nav a {
            text-decoration: none;
            color: #1b5e20;
            font-weight: bold;
        }
        .identitas {
            background: #f4f6f8;
            border-left: 4px solid #1b5e20;
            padding: 12px 16px;
            margin-bottom: 20px;
        }
        .alert-sukses {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 14px;
        }
        .alert-error {
            background: #ffebee;
            color: #b71c1c;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background: #f0f0f0;
        }
        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-primary {
            background: #1b5e20;
            color: #fff;
        }
        .btn-warning {
            background: #ef6c00;
            color: #fff;
        }
        .btn-danger {
            background: #c62828;
            color: #fff;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        .form-group input {
            width: 100%;
            max-width: 360px;
            padding: 8px 10px;
            border: 1px solid #bbb;
            border-radius: 4px;
        }
        .inline-form {
            display: inline;
        }
    </style>
</head>
<body>
    <nav>
        <a href="/">Beranda</a>
        <a href="/siswa">Data Siswa</a>
        <a href="/siswa/tambah">Tambah Siswa</a>
    </nav>

    <div class="identitas">
        <strong>Nama:</strong> Nia Monika Putri<br>
        <strong>NIM:</strong> 24.24.029898<br>
        <strong>Program Studi:</strong> Pendidikan Teknologi Informasi, Fakultas Bahasa Ilmu Pengetahuan dan Teknologi, Universitas Muhammadiyah Palangkaraya
    </div>

    <?php if (!empty($pesan)): ?>
        <div class="alert-sukses"><?= htmlspecialchars((string) $pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert-error"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($halaman) && file_exists($halaman)): ?>
        <?php require $halaman; ?>
    <?php endif; ?>
</body>
</html>
