<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;
    protected $fillable = ['customer_name', 'status'];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function totalPrice()
    {
        return $this->items->sum(fn($item) => $item->price * $item->quantity);
    }
}

