<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusChange extends Model
{
    use HasFactory;

    protected $table = 'order_statuses_change';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'status',
        'created_at'
    ];


    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
