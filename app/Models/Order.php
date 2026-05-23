<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    public function items()
{
    return $this->hasMany(OrderItem::class);
}

protected $fillable = [

        'user_id',
        'order_number',
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
    ];

}
