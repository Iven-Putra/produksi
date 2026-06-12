<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['raw_material_id', 'tipe', 'jumlah', 'reference_id', 'reference_type', 'keterangan'])]
class MaterialStock extends Model
{
    // Disable default timestamps because we only use created_at
    public $timestamps = false;

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function rawMaterial(): BelongsTo
    {
        return $this->belongsTo(RawMaterial::class, 'raw_material_id');
    }

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }
}
