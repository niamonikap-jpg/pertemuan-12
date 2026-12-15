<h1>Daftar Data Siswa</h1>
<p><a class="btn btn-primary" href="/siswa/tambah">+ Tambah Siswa</a></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Nilai</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($siswa)): ?>
            <tr>
                <td colspan="5">Belum ada data siswa.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($siswa as $i => $row): ?>
                <tr>
                    <td><?= htmlspecialchars((string) ($i + 1), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['nis'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $row['nilai'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <a class="btn btn-warning" href="/siswa/ubah?nis=<?= urlencode((string) $row['nis']) ?>">Ubah</a>

                        <form class="inline-form" method="POST" action="/siswa/hapus" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                            <input type="hidden" name="nis" value="<?= htmlspecialchars((string) $row['nis'], ENT_QUOTES, 'UTF-8') ?>">
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
