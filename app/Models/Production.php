<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'nomor_produksi', 'tanggal_produksi', 'product_id', 'target_produksi',
    'shift', 'status', 'qty_berhasil', 'qty_reject', 'biaya_tenaga_kerja',
    'biaya_overhead', 'biaya_bahan_baku', 'hpp_per_pcs', 'catatan',
    'created_by', 'approved_by'
])]
class Production extends Model
{
    use HasFactory;

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ProductionMaterial::class, 'production_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'production_id');
    }

    public function qualityControl(): HasOne
    {
        return $this->hasOne(QualityControl::class, 'production_id');
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(ProductInventory::class, 'production_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
