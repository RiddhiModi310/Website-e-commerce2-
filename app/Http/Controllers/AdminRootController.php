<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminRootController extends Controller
{
    public function login(){
        return view('admin/login');
    }

    public function index(){
        return view('admin/index');
    }

    public function users(){
        return view('admin/users');
    }

    public function vendors(){
        return view('admin/vendors');
    }

    public function orders(){

        return view('admin/orders');
    }

    public function orderdetail($id){

     $order = Order::with('billing', 'items', 'user')->findOrFail($id);
    return view('admin.order-detail', compact('order'));
       // return view('admin/order-detail');
    }
}