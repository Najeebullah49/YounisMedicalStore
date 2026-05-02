<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sold extends Model
{
    use HasFactory;

    // If table name is `solds`, no need for this line.
    // If you created table as `sold`, then uncomment:
    // protected $table = 'sold';

    protected $fillable = [
        'stock_id',
        'name',
        'category',
        'quantity',
        'price',
        'total',
        'sale_date',
    ];

    // Relation to Stock
    public function stock()
    {
        return $this->belongsTo(Stock::class);
    }
}

