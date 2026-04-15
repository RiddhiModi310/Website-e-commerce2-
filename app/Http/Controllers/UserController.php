<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session; 
use App\Models\Billing;
use App\Models\Order;


class UserController extends Controller
{
    public function register()
    {
        return view('register');
    }

     public function register1()
    {
        return view('register1');
    }

    public function login()
    {
        return view('login');
    }

     public function login1()
    {
        return view('login1');
    }

// User dashboard Start Here

    public function index()
    {
     $user    = auth()->user();
    $billing = \App\Models\Billing::where('user_id', $user->getKey())->first();
    $orders  = \App\Models\Order::where('user_id', $user->getKey())
                ->latest()->take(10)->get();

       return view('user/index', compact('user', 'billing', 'orders'));
    }

    public function history()
    {
        return view('user/order-history');
    }

    public function detail( $order_id )
    {

        $user = Auth::user();

       
        
        $billing = Billing::where('user_id', $user->getKey())->first();
        $order = Order::with('items')
        ->where('user_id', $user->user_id)
        ->where('order_id', $order_id)
        ->firstOrFail();

        return view('user.detail', compact('order','billing','user'));
          

        //return view('user.detail');

        
    }
 

     public function settings()
    {
        return view('user/settings');
    }


     // ✅ Check Phone and Send OTP
   public function submitPhoneAndBilling(Request $request)
    {

     $request->validate([
            'phone'    => 'required|max:10',
            'fullname' => 'required',
            'email'    => 'required|email',
            'pincode'  => 'required',
            'landmark' => 'required',
            'country'  => 'required',  
            'city'     => 'required',
            'state'    => 'required',
            'address'  => 'required',
        ]);

        

       // ✅ Check if phone already exists
    if (User::where('phone', $request->phone)->exists()) {
        return response()->json([
            'success' => false,
            'error'   => 'phone_exists',
            'message' => 'Phone already registered'
        ]);
    }


        // ✅ Generate dynamic 6-digit OTP
        $otp = rand(100000, 999999);

        // ✅ Store in session
        Session::put('otp',   $otp);
        Session::put('phone', $request->phone);
         Session::put('billing_data', $request->all());


         //Send OTP email
          try {
        Mail::to($request->email)->send(new OtpMail($otp));
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }


        return response()->json([
        'success' => true,
        'message' => 'OTP sent successfully'
    ]);
}
    // ✅ Verify OTP
  public function verifyOtp(Request $request)
{
    $sessionOtp   = Session::get('otp');
    $sessionPhone = Session::get('phone');
    $billingData  = Session::get('billing_data');

    if (
        (string)$request->otp === (string)$sessionOtp &&
        (string)$request->phone === (string)$sessionPhone
    ) {

        try {

            // ✅ Check user
            $user = User::where('phone', $request->phone)->first();

            if ($user) {
                // Existing user
                $user->is_login = true;
                $user->save();
            } else {
                // New user
                $user = User::create([
                    'phone'    => $request->phone,
                    'is_login' => true,
                ]);
            }

            // ✅ Save billing
            if ($billingData) {
                $billing = new Billing();
                //$billing->user_id  = $user->id;
                $billing->user_id = $user->getKey();
                $billing->fullname = $billingData['fullname'];
                $billing->email    = $billingData['email'];
                $billing->phone    = $billingData['phone'];
                $billing->pincode  = $billingData['pincode'];
                $billing->landmark = $billingData['landmark'];
                $billing->country  = $billingData['country']; 
                $billing->city     = $billingData['city'];
                $billing->state    = $billingData['state'];
                $billing->address  = $billingData['address'];
                $billing->save();
            }

            // ✅ Login
            Auth::login($user);

            // ✅ Clear session
            Session::forget(['otp', 'phone', 'billing_data']);

            return response()->json([
                'verified' => true,
                'message'  => 'User created & billing saved'
            ]);

     } catch (\Exception $e) {
            return response()->json([
                'verified' => false,
                'message'  => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }

    return response()->json(['verified' => false, 'message' => 'Invalid OTP'], 400);
}
 

public function updateSettings(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'fullname' => 'required|string|max:255',
        'email'    => 'required|email|max:255',
        'pincode'  => 'nullable|string|max:20',
        'landmark' => 'nullable|string|max:255',
        'country'  => 'nullable|string|max:100',
        'city'     => 'nullable|string|max:100',
        'state'    => 'nullable|string|max:100',
    ]);

    // Create billing record if it doesn't exist
    $billing = Billing::firstOrCreate(
        ['user_id' => $user->user_id],
        ['fullname' => $request->fullname, 'email' => $request->email]
    );

    // Update billing details
     $billing->update([
        'fullname' => $request->fullname,
        'email'    => $request->email,
        'pincode'  => $request->pincode,
        'landmark' => $request->landmark,
        'country'  => $request->country,
        'city'     => $request->city,
        'state'    => $request->state,
    ]);

    return redirect()->back()->with('success', 'Settings Updated Successfully');
}

   public function checkPhone(Request $request)
{
    $request->validate([
        'phone' => 'required|digits:10'
    ]);

    $user = User::where('phone', $request->phone)->first();

    if (!$user) {
        return response()->json([
            'exists' => false,
            'message' => 'Phone number not registered.'
        ]);
    }

    // Generate OTP
    $otp = rand(100000, 999999);

    // Store in session
    session([
        'login_otp' => $otp,
        'login_phone' => $request->phone
    ]);

    // Send OTP (for testing)
    \Mail::to('modi.riddhiljpce2020@gmail.com')
        ->send(new \App\Mail\OtpMail($otp));

    return response()->json([
        'exists' => true,
        'message' => 'OTP sent successfully.'
    ]);
}

public function AuthenticationVerifyOtp(Request $request)
{
    $request->validate([
        'phone' => 'required|digits:10',
        'otp'   => 'required|digits:6',
    ]);

    $user = User::where('phone', $request->phone)->first();

    $sessionOtp   = Session::get('login_otp');
    $sessionPhone = Session::get('login_phone');

    if ($user && $request->otp == $sessionOtp && $request->phone == $sessionPhone) {

        $user->is_login = true;
        $user->save();

        Auth::login($user);

        Session::forget(['login_otp', 'login_phone']);

        return response()->json([
            'verified' => true,
            'dashboard_url' => route('user.dashboard')
        ]);
    }

    return response()->json([
        'verified' => false,
        'error' => 'Invalid or expired OTP.'
    ]);
}
    }

   









