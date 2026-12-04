<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('booking_layanan')]
#[Fillable(['layanan_id', 'nama_layanan', 'harga', 'jumlah_orang'])]
class BookingLayanan extends Model
{
    protected function casts(): array
    {
        return ['harga' => 'integer', 'jumlah_orang' => 'integer'];
    }

    public function subtotal(): int
    {
        return $this->harga * $this->jumlah_orang;
    }
}
