<?php

namespace App\Models;
use App\Models\Order;
use App\Models\Product;

use Illuminate\Database\Eloquent\Model;




class OrderItem extends Model
{
    protected $primaryKey = 'order_item_id';

    protected $fillable = [
        'order_id',
        'image',
        'name',
        'price',
        'qty',
        'total',
        'product_p_id'
    ];

    public function order()
   {
     return $this->belongsTo(Order::class, 'order_id','order_id');
    }

    //recently added this

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_p_id', 'p_id');
    }
   
   
}
