<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('klien')]
#[Fillable(['nama', 'no_wa', 'alamat', 'catatan'])]
class Klien extends Model
{
    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
