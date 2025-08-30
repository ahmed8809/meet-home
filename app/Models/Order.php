<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'order';

    public $timestamps = false;

    protected $fillable = [
        'customer_id',
        'total_price'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    public function statusChanges()
    {
        return $this->hasMany(OrderStatusChange::class, 'order_id');
    }
    public function latestStatus()
    {
        return $this->hasOne(OrderStatusChange::class)->latestOfMany();
    }



}
