<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public $timestamps = true;
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $fillable = [
        'status',
        'work_shift_id',
        'user_id',
        'table_id',
        'number_of_persons',
    ];

    protected $casts = [
        'work_shift_id' => 'integer',
        'user_id' => 'integer',
        'table_id' => 'integer',
        'number_of_persons' => 'integer',
        'status' => 'string',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function workShift(): BelongsTo
    {
        return $this->belongsTo(WorkShift::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function calculatePrice()
    {
        $this->load([
            'orderItems' => function ($query) {
                $query->select('id', 'order_id', 'price', 'count');
            }
        ]);

        $totalPrice = 0;
        foreach ($this->orderItems as $item) {
            $totalPrice += $item->calculateTotalPrice();
        }

        return $totalPrice;
    }

}
