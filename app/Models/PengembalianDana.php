<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('pengembalian_dana')]
#[Fillable(['tanggal', 'nominal', 'catatan'])]
class PengembalianDana extends Model
{
    protected function casts(): array
    {
        return ['tanggal' => 'date', 'nominal' => 'integer'];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
