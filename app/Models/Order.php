<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;
use App\Models\Billing;



class Order extends Model
{

protected $primaryKey = 'order_id';

protected $fillable = [
    'user_id',
    'order_no',
    'status',
    'payment_mode',
    'total'
];

    public function items()
    {
       return $this->hasMany(OrderItem::class, 'order_id','order_id');
    }

    //added this recently

     public function billing()
    {
       return $this->hasOne(Billing::class, 'user_id', 'user_id');
    }

       public function user()
    {
      return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

  
}
