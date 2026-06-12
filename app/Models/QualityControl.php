<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable(['production_id', 'nomor_qc', 'tanggal', 'warna', 'tekstur', 'aroma', 'ukuran', 'kemasan', 'status', 'catatan', 'checked_by'])]
class QualityControl extends Model
{
    use HasFactory;

    protected $casts = [
        'warna' => 'boolean',
        'tekstur' => 'boolean',
        'aroma' => 'boolean',
        'ukuran' => 'boolean',
        'kemasan' => 'boolean',
    ];

    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class, 'production_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
