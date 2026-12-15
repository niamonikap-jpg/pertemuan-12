<?php
$isEdit = ($mode ?? 'tambah') === 'ubah';
$actionUrl = $isEdit ? '/siswa/ubah' : '/siswa/simpan';
$nisLama = $dataSiswa['nis_lama'] ?? ($dataSiswa['nis'] ?? '');
?>

<h1><?= htmlspecialchars($isEdit ? 'Ubah Data Siswa' : 'Tambah Data Siswa', ENT_QUOTES, 'UTF-8') ?></h1>

<form method="POST" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($isEdit): ?>
        <input type="hidden" name="nis_lama" value="<?= htmlspecialchars((string) $nisLama, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="nis">NIS (maks 10 karakter)</label>
        <input type="text" id="nis" name="nis" maxlength="10" required value="<?= htmlspecialchars((string) ($dataSiswa['nis'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="nama">Nama Siswa</label>
        <input type="text" id="nama" name="nama" maxlength="100" required value="<?= htmlspecialchars((string) ($dataSiswa['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <div class="form-group">
        <label for="nilai">Nilai (0 - 100)</label>
        <input type="number" id="nilai" name="nilai" min="0" max="100" required value="<?= htmlspecialchars((string) ($dataSiswa['nilai'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>

    <button type="submit" class="btn btn-primary"><?= htmlspecialchars($isEdit ? 'Simpan Perubahan' : 'Simpan Data', ENT_QUOTES, 'UTF-8') ?></button>
    <a class="btn" href="/siswa">Batal</a>
</form>
