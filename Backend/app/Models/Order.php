<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_number',
        'pickup_code',
        'total_price',
        'order_status',
        'ordered_at',
        'pickup_at',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'ordered_at' => 'datetime',
            'pickup_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
