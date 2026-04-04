<?php

namespace App\Http\Controllers;
use App\Models\Banner;
use App\Models\Product;


class HomeController extends Controller
{
    public function index(){
        $banners  = Banner::all();

        // Top Deals - Furniture c_id = 35
        $products = Product::where('c_id', 35)->limit(4)->get();

        //  Electronics c_id = 27 (not 1!)
        $electronics = Product::where('c_id', 27)->limit(4)->get();

        // Popular Products - Appliances c_id = 34
        $popular  = Product::where('c_id', 34)->limit(4)->get();

        // Recently Viewed - any category
        $recent   = Product::latest()->limit(4)->get();
        return view('home',compact('banners','products','electronics','popular','recent'));
    }
}

