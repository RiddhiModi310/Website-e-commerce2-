<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

use App\Models\Vendor;
use App\Models\Category;


class Product extends Model
{
    public $fillable = ["v_id","p_name","p_price","c_id","p_stock","p_description","p_image"];

    function category(){
        return $this->belongsTo(Category::class,'c_id');
    }

    protected $primaryKey = 'p_id';
     //protected $table = 'products';


    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'v_id', 'v_id');
    }

    //recently added this

   // public function vendor()
//{
   // return $this->belongsTo(Vendor::class, 'v_id', 'v_id');
//}

    
   
 
}
