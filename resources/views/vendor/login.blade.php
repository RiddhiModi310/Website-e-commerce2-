@extends('vendor.layouts.main')

@push('title')
<title>Vendor Login</title>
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
        <div class="alert alert-danger">{{session('msg')}}</div>

        @endsession
  
  
            <div>
            <form method="POST" action="{{url('vendor/login')}}">
            @csrf            

            <div class="row">

                

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Phone Number:</h4></label>
                    <input value="{{old('phone')}}" type="tel" name="phone" class="form-control" placeholder="+91">
                    @error("phone")
                       <div class="text-danger"> {{$message}} </div>
                    @enderror

                </div>

                

                <div class="col-lg-12 mt-4">
                    <label class="form-label"><h4>Password:</h4></label>
                    <input type="password" name="password" class="form-control" placeholder="*******">
                     @error("password")
                       <div class="text-danger"> {{$message}} </dov>
                    @enderror
                </div>

               

                <div class="col-lg-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
                </div>

                <div class="col-lg-12 text-center mt-4">
                    Don't have an account? 
                    <a href="{{url('vendor/signup')}}" class="text-decoration-none">Signup</a>
                </div>

                <div class="col-lg-12 text-center mt-3">
                    <a href="{{url('vendor/forget')}}" class="text-decoration-none">Forgotten Password?</a>
                </div>

            </div>

        </form>
    </div>

</div>
</div>
</section>

@endsection