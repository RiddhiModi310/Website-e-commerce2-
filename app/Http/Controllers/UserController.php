<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session; 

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
        return view('user/index');
    }

    public function history()
    {
        return view('user/order-history');
    }

    public function detail()
    {
        return view('user/detail');
    }

     public function settings()
    {
        return view('user/settings');
    }

    //public function checkPhone(Request $request)
   // {
        //$exist = User::where('phone', $request->phone)->exist();

        //if($exists){
            //return response()->json(['exists'  => true]);

            //Session::put('otp', '1234');
            //Session::put('phone', $request->phone);

            //return response()->json(['exists' => false]);
        //}
   // }

    //public function verifyOtp(Request $request){
        //if(
           // $request->otp === Session::get('otp') &&
            //$request->phone === Session::get('phone') 
        //){
          //  User::create(['phone'=>$request->phone]);
           // Session::forget('otp', 'phone');
        //}
   // }

     // ✅ Check Phone and Send OTP
    public function checkPhone(Request $request)
    {
        // ✅ User model now working
        $exists = User::where('phone', $request->phone)->exists();

        if($exists){
            return response()->json(['exists' => true]);
        }

        // ✅ Generate dynamic 6-digit OTP
        $otp = rand(100000, 999999);

        // ✅ Store in session
        Session::put('otp',   $otp);
        Session::put('phone', $request->phone);

        // ✅ Send OTP email
        Mail::to('modi.riddhiljpce2020@gmail.com')
            ->send(new OtpMail($otp));

        return response()->json([
            'exists'  => false,
            'message' => 'OTP sent to your Gmail!'
        ]);
    }

    // ✅ Verify OTP
    public function verifyOtp(Request $request)
    {
        $sessionOtp   = Session::get('otp');
        $sessionPhone = Session::get('phone');

        if(
            (string)$request->otp   === (string)$sessionOtp &&
            (string)$request->phone === (string)$sessionPhone
        ){
            // ✅ Create user
            User::create(['phone' => $request->phone]);

            // ✅ Clear session
            Session::forget(['otp', 'phone']);

            return response()->json([
                'success' => true,
                'message' => 'Phone verified successfully!'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid OTP. Please try again.'
        ]);
    }
}










