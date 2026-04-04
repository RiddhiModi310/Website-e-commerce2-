@extends('layouts.main')

@push('title')
<title>Register</title>
@endpush

@section('content')
<div class="container-fluid bg-light p-5 mt-5">
    <h1 class="text-center text-secondary">
       <i class="fa-solid fa-user"></i> User Register
    </h1>
</div>


<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-10">
                <div class="row">
                    <div class="col-lg-6">
                            <div>
                        <img src="{{ asset('assets/images/review/Register3.jpg') }}"  class="rounded-3" style="width:720px;">
                    </div>
                    </div>

                    <div class="col-lg-6 d-flex justify-content-end align-items-start pt-5">

                        <div>
                            <form>
                        <div class="mb-3">
                           <!-- <div  class="form-text mb-2"><h4>Please enter your mobile number</h4></div>-->
                            <input type="tel" class="form-control form-control-lg" placeholder="+91 45665715">
                            
                        </div>

                        <div class="mb-3">
                            <div  class="form-text mb-2"><h4>Please enter your OTP</h4></div>
                            <input type="password" class="form-control form-control-lg" placeholder="********">
                            
                        </div>
                        
                        
                        <button type="submit" class="btn theme-orange-btn text-light form-control form-control-lg">Signup</button>

                        <div class="text-center p-5 my-1">
                            Have an account? <a href="{{url('login')}}" class="text-decoration-none">Login</a>
                        </div>
                        </form>
                        </div>
                    
                    </div>
                    </div>
                    </div>
                    </div>

    </div>
</section>


@endsection