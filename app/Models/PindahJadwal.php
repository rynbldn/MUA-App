<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pindah_jadwal')]
#[Fillable(['tanggal_lama', 'jam_mulai_lama', 'jam_siap_lama', 'tanggal_baru', 'jam_mulai_baru', 'jam_siap_baru'])]
class PindahJadwal extends Model
{
    protected function casts(): array
    {
        return ['tanggal_lama' => 'date', 'tanggal_baru' => 'date'];
    }
}
