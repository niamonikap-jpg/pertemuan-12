<?php

namespace App\Models;

class Siswa
{
    public function __construct(
        public string $nis,
        public string $nama,
        public int $nilai,
        public ?int $id = null
    ) {}

    public function isValid(): bool
    {
        return trim($this->nis) !== ''
            && strlen(trim($this->nis)) <= 10
            && trim($this->nama) !== ''
            && strlen(trim($this->nama)) <= 100
            && $this->nilai >= 0
            && $this->nilai <= 100;
    }
}
