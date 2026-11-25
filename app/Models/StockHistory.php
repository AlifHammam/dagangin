<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    protected $table = 'stock_history';
    protected $primaryKey = 'stock_history_id';

    const UPDATED_AT = null;
}