<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class SubcategoryController extends Controller
{
    public function detail($category, $sub_category){

     $parent = Category::where('c_name', $category)
                          ->where('p_c_id', 0)
                          ->first();
         
           

        $subcat = Category::where('c_name', $sub_category)->where('p_c_id', $parent->c_id)->first();


    
        return view('subcategory',['subcat'=>$subcat]);
    }

    
}
