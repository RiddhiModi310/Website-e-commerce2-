<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Billing extends Model
{
      // 1. Tell Laravel the table is 'billing', not 'billings'
    protected $table = 'billing';

    // 2. Tell Laravel the primary key is 'bill_id', not 'id'
    protected $primaryKey = 'bill_id';

    // 3. Allow these columns to be saved via the controller
    protected $fillable = [
        'user_id', 
        'country', 
        'fullname', 
        'email', 
        'pincode', 
        'landmark', 
        'city', 
        'state', 
        'address'
    ];
}
