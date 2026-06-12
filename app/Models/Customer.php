<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['kode_pelanggan', 'nama', 'alamat', 'telepon'])]
class Customer extends Model
{
    use HasFactory;

    public function sales(): HasMany
    {
        return $this->hasMany(Sales::class, 'customer_id');
    }
}
