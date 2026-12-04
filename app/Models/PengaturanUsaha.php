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
        return static::query()->firstOrCreate([]);
    }
}
