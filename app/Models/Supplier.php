<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['kode_supplier', 'nama_supplier', 'alamat', 'telepon', 'email'])]
class Supplier extends Model
{
    use HasFactory;

    public function rawMaterials(): HasMany
    {
        return $this->hasMany(RawMaterial::class, 'supplier_id');
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class, 'supplier_id');
    }
}
