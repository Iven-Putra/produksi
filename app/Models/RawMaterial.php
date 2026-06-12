<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['supplier_id', 'kode_bahan', 'nama_bahan', 'satuan', 'stok_minimum', 'harga_per_satuan', 'stok_sekarang'])]
class RawMaterial extends Model
{
    use HasFactory;

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'raw_material_id');
    }

    public function stocks(): HasMany
    {
        return $this->hasMany(MaterialStock::class, 'raw_material_id');
    }

    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class, 'raw_material_id');
    }

    public function productionMaterials(): HasMany
    {
        return $this->hasMany(ProductionMaterial::class, 'raw_material_id');
    }
}
