<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('pengaturan_usaha')]
#[Fillable(['nama_usaha', 'no_wa', 'alamat', 'rekening', 'logo'])]
class PengaturanUsaha extends Model
{
    public static function sekarang(): self
    {
        // Isi default di sini juga: model baru tidak membaca default kolom dari database.
        return static::query()->firstOrCreate([], ['nama_usaha' => 'MUA']);
    }
}
