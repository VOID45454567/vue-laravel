<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $table = 'order_items';

    public $timestamps = true;
    protected $primaryKey = 'id';
    protected $fillable = [
        'order_id',
        'menu_item_id',
        'count',
        'price',
    ];

    protected $casts = [
        'order_id' => 'integer',
        'menu_item_id' => 'integer',
        'count' => 'integer',
        'price' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class);
    }

    public function calculateTotalPrice()
    {
        return $this->price * $this->count;
    }
}
