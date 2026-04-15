<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;
use App\Models\Order;

class VendorController extends Controller
{
    public function signup(){
    return view('vendor/signup');
    }

    public function register(Request $request){
    $request->validate([
        "full_name" => "required",
        "phone" => "required|regex:/^[0-9]{10}/| unique:vendors,phone",
        "email" => "required|email|unique:vendors,email",
        "password" => "required",
        "address" => "required",
    ]);
    Vendor::create([
        "full_name" => $request->full_name,
        "phone" => $request->phone,
        "email" => $request->email,
        "password" => Hash::make($request->password),
        "address" => $request->address,
       
    ]);

    return redirect('vendor/signup')->with('msg','Registered Successfully');
    }

    public function login(){
    return view('vendor/login');
    }

    public function login_create(Request $request){
    $request->validate([
        "phone" => "required",
        "password" => "required"
    ]);

    $checkVendor = Vendor::where('phone', $request->phone)->first();

    //dd($checkVendor);

    if($checkVendor && Hash::check($request->password, $checkVendor->password)){

        if($checkVendor->status == "verified"){
            session()->put('vendorLogin', true);
            session()->put('vendorName', $checkVendor->full_name);
            session()->put('vendorId', $checkVendor->v_id);
            return redirect('vendor/');
        } else {
            return redirect('vendor/login')->with('msg','You are not verified');
        }

    } else {
        return redirect('vendor/login')->with('msg','Invalid Phone/Password');
    }
}

     public function logout(){
        session()->forget('vendor/login');
    return redirect('vendor/login');
    }

     public function forget(){
    return view('vendor/forget');
    }

    public function index()
    {
        $vendorId = session('vendorId');

        $orders = Order::whereHas('items.product', function ($query) use ($vendorId) {
                $query->where('v_id', $vendorId);
            })
            ->with([
                'items' => function ($query) use ($vendorId) {
                    $query->whereHas('product', function ($q) use ($vendorId) {
                        $q->where('v_id', $vendorId);
                    })->with('product');
                }
            ])
            ->take(5)
            ->get();

            $allOrders = Order::whereHas('items.product', function ($query) use ($vendorId) {
                $query->where('v_id', $vendorId);
            })->get();


            $totalOrders = $allOrders->count();
            $totalSale = $allOrders->sum('total');
            $pendingOrders = $allOrders->where('status', 'Pending')->count();
             return view('vendor.index', compact('orders', 'totalOrders', 'totalSale', 'pendingOrders'));

    //return view('vendor/index');
    }

    public function addproduct(){
    return view('vendor/add-product');
    }

    public function viewproduct(){
    return view('vendor/view-product');
    }

     public function editproduct(){
    return view('vendor/edit-product');
    }

    public function orders(){
    return view('vendor/orders');

    }

     public function orderdetail($id)
     {
             $vendorId = session('vendorId');
             $order = Order::with(['billing'])->findOrFail($id);

             $orderItems = $order->items()
             ->whereHas('product', function ($query) use ($vendorId){
                $query->where('v_id', $vendorId);
             })
             ->with('product')
             ->get();

            return view('vendor/order-detail', compact('order','orderItems'));
    }

     public function users(){
    return view('vendor/users');
    }

     public function profile(){
       $v_id = session('vendorId');
      //dd($v_id);
     $vendor = Vendor::find($v_id);
    return view('vendor/profile', compact('vendor'));
    }


    public function updateprofile(Request $request){

     $v_id = session('vendorId');
      //dd($v_id);
     $vendor = Vendor::find($v_id);

       $request->validate([
            "full_name" => "required",
            "phone" => "required",
            "email" => "required",
            "address" => "required",
            "id_number" => "required",
            "business_name" => "required",
            "business_type" => "required",
            "gst_number" => "required",
            "business_category" => "required",
            "bank_account_no" => "required",
            "payment_method" => "required",
            //"image" => "required"
            
       ]);

        $image = $vendor->image;
       if($request->hasFile('image') ){
        $image = $request->file('image')->store('vendors', 'public');
       }

       $vendor->update([
        "full_name" => $request->full_name,
        "phone" => $request->phone,
        "email" => $request->email,
        "address" => $request->address,
        "id_number" => $request->id_number,
        "business_name" => $request->business_name,
        "business_type" => $request->business_type,
        "gst_number" => $request->gst_number,
        "business_category" => $request->business_category,
        "bank_account_no" => $request->bank_account_no,
        "payment_method" => $request->payment_method,
        "image" =>  $image
        
       ]);

       return redirect('vendor/profile')->with('msg','Your Profile Updated Successfully!');
    }

    public function processing($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'processing';
        $order->save();

        return redirect()->back()->with('success', 'Order is in processing');
    }

    public function ontheway($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'On the way';
        $order->save();

        return redirect()->back()->with('success', 'Your is on the way');
    }

    public function delivered($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'delivered';
        $order->save();

        return redirect()->back()->with('success', 'Your order is delivered');
    }

    public function verify($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->status = 'verified';
        $vendor->save();

        return redirect()->back()->with('success', 'Vendor Verified Successfully');
    }

     public function unverify($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->status = 'unverified';
        $vendor->save();

         return redirect()->back()->with('success', 'Vendor Unverified Successfully');
    }

    
}