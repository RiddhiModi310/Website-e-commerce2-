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
        <form>

            <div class="row">

                

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Phone Number:</h4></label>
                    <input type="tel" class="form-control" placeholder="+91">
                </div>

                

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>New Password:</h4></label>
                    <input type="password" class="form-control" placeholder="*******">
                </div>

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Confirm Password:</h4></label>
                    <input type="password" class="form-control" placeholder="*******">
                </div>

               

                <div class="col-lg-12">
                    <a href="#" class="btn btn-primary w-100 mt-3">Change Password</a>
                </div>

                <div class="col-lg-12 text-center mt-4">
                    Have an account? 
                    <a href="{{url('vendor/login')}}" class="text-decoration-none">Login</a>
                </div>

                

            </div>

        </form>
    </div>

</div>
</div>
</section>

@endsection