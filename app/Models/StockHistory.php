<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockHistory extends Model
{
    protected $table = 'stock_history';
    protected $primaryKey = 'stock_history_id';

    // Tabel stock_history hanya punya created_at, tanpa updated_at.
    const UPDATED_AT = null;

    protected $fillable = [
        'product_id',
        'user_id',
        'sale_detail_id',
        'movement_type',
        'quantity_before',
        'quantity_change',
        'quantity_after',
        'notes',
    ];

    protected $casts = [
        'quantity_before' => 'decimal:3',
        'quantity_change' => 'decimal:3',
        'quantity_after' => 'decimal:3',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function saleDetail(): BelongsTo
    {
        return $this->belongsTo(SaleDetail::class, 'sale_detail_id', 'sale_detail_id');
    }
}
