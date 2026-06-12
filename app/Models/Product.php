<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['category_id', 'kode_produk', 'nama_produk', 'berat', 'harga_jual', 'deskripsi', 'status'])]
class Product extends Model
{
    use HasFactory;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class, 'product_id');
    }

    public function rawMaterials(): BelongsToMany
    {
        return $this->belongsToMany(RawMaterial::class, 'recipes')
                    ->withPivot('jumlah', 'satuan')
                    ->withTimestamps();
    }

    public function productions(): HasMany
    {
        return $this->hasMany(Production::class, 'product_id');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(ProductInventory::class, 'product_id');
    }
}
