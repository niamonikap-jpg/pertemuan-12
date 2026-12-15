<?php

namespace App\Repositories;

use App\Models\Siswa;
use PDO;

class SiswaRepository
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM siswa ORDER BY nama')
            ->fetchAll();
    }

    public function findByNis(string $nis): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM siswa WHERE nis = :nis');
        $stmt->execute(['nis' => $nis]);

        return $stmt->fetch() ?: null;
    }

    public function save(Siswa $siswa): bool
    {
        $sql = 'INSERT INTO siswa (nis, nama, nilai)
                VALUES (:nis, :nama, :nilai)';

        return $this->db->prepare($sql)->execute([
            'nis' => $siswa->nis,
            'nama' => $siswa->nama,
            'nilai' => $siswa->nilai,
        ]);
    }

    public function update(string $nisLama, Siswa $siswa): bool
    {
        $sql = 'UPDATE siswa
                SET nis = :nis_baru, nama = :nama, nilai = :nilai
                WHERE nis = :nis_lama';

        return $this->db->prepare($sql)->execute([
            'nis_baru' => $siswa->nis,
            'nama' => $siswa->nama,
            'nilai' => $siswa->nilai,
            'nis_lama' => $nisLama,
        ]);
    }

    public function delete(string $nis): int
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE nis = :nis');
        $stmt->execute(['nis' => $nis]);

        return $stmt->rowCount();
    }
}
