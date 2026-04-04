@extends('vendor.layouts.main')

@push('title')
<title>Vendor Register</title>
@endpush

@section('content')

<section>
<div class="container position-absolute top-50 start-50 translate-middle">
<div class="row align-items-center">

    <!-- Image -->
    <div class="col-lg-6">
        <img src="{{ asset('assets/images/review/e-commerce.png') }}" class="img-fluid">
    </div>

    <!-- Form -->
    <div class="col-lg-5 offset-lg-1 pt-5">
        @session('msg')

            <div class="alert alert-success">{{session('msg')}}</div>

        @endsession
        <form method="POST" action="{{url('vendor/signup')}}">

        @csrf

            <div class="row">
                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Full Name:</h4></label>
                    <input value="{{old('full_name')}}" type="text" class="form-control" name="full_name" placeholder="John Deo">
                
                @error("full_name")
                    <div class="text-danger">{{$message}}</div>
                @enderror
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label"><h4>Phone Number:</h4></label>
                    <input value="{{old('phone')}}" type="tel" class="form-control" name="phone" placeholder="+91">
                

                  @error("phone")
                    <div class="text-danger">{{$message}}</div>
                @enderror
                </div>

                <div class="col-lg-6 mb-3">
                    <label class="form-label"><h4>Email:</h4></label>
                    <input value="{{old('email')}}" type="email" class="form-control" name="email" placeholder="john@gmail.com">
                

                  @error("email")
                    <div class="text-danger">{{$message}}</div>
                @enderror
                </div>

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Password:</h4></label>
                    <input value="{{old('password')}}" type="password" class="form-control" name="password" placeholder="*******">
                

                  @error("password")
                    <div class="text-danger">{{$message}}</div>
                @enderror
                </div>

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Address:</h4></label>
                    <textarea class="form-control" name="address" placeholder="Please enter your address" style="height:100px">{{old('address')}}</textarea>
               

                  @error("address")
                    <div class="text-danger">{{$message}}</div>
                @enderror
                </div>

                <div class="col-lg-12">
                    <button type="submit" class="btn btn-primary w-100 mt-3">Signup</button>

                <div class="col-lg-12 text-center mt-4">
                    Have an account? 
                    <a href="{{url('vendor/login')}}" class="text-decoration-none">Login</a>
                </div>
                 </div>

            </div>

        </form>
    </div>

</div>
</div>
</section>

@endsection