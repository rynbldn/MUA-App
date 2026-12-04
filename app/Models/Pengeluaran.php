<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('pengeluaran')]
#[Fillable(['tanggal', 'kategori_pengeluaran_id', 'nominal', 'catatan', 'booking_id'])]
class Pengeluaran extends Model
{
    protected function casts(): array
    {
        return ['tanggal' => 'date', 'nominal' => 'integer'];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriPengeluaran::class, 'kategori_pengeluaran_id');
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
