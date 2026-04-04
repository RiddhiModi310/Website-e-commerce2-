@extends('vendor.layouts.main')

@push('title')
<title>Admin Login</title>
@endpush

@section('content')

<section>
<div class="container position-absolute top-50 start-50 translate-middle">
<div class="row align-items-center">

    <!-- Image -->
    <div class="col-lg-6">
        <img src="{{ asset('assets/images/review/Admin_logo.avif') }}" class="img-fluid">
    </div>

    <!-- Form -->
    <div class="col-lg-5 offset-lg-1 pt-5">
        <form>

            <div class="row">

                

                <div class="col-lg-12 mb-3">
                    <label class="form-label"><h4>Username:</h4></label>
                    <input type="text" class="form-control" placeholder="John Deo">
                </div>

                

                <div class="col-lg-12 mb-3 mt-4">
                    <label class="form-label"><h4>Password:</h4></label>
                    <input type="password" class="form-control" placeholder="*******">
                </div>

               

                <div class="col-lg-12">
                    <a href="#" class="btn btn-primary w-100 mt-3">Login</a>
                </div>

                
            </div>

        </form>
    </div>

</div>
</div>
</section>

@endsection