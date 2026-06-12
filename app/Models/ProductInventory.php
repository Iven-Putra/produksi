<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['product_id', 'production_id', 'batch_number', 'tanggal_produksi', 'expired_date', 'stok_awal', 'stok'])]
class ProductInventory extends Model
{
    use HasFactory;

    protected $table = 'product_inventories';

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function salesItems(): HasMany
    {
        return $this->hasMany(SalesItem::class, 'product_inventory_id');
    }
}
