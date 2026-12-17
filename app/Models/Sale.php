<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    protected $table = 'sale';
    protected $primaryKey = 'sale_id';

    // Tabel sale hanya punya created_at, tanpa updated_at.
    const UPDATED_AT = null;

    protected $fillable = [
        'invoice_num',
        'user_id',
        'sale_date',
        'total_amount',
    ];

    protected $casts = [
        'sale_date' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(SaleDetail::class, 'sale_id', 'sale_id');
    }
}
