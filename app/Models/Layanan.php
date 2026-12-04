<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('layanan')]
#[Fillable(['nama', 'harga', 'aktif'])]
class Layanan extends Model
{
    protected function casts(): array
    {
        return ['harga' => 'integer', 'aktif' => 'boolean'];
    }
}
