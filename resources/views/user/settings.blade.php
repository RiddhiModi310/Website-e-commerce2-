@extends('user.layouts.main')
@push('title')
<title>Order History</title>
@endpush

@php
            $user = auth()->user();
            $billing = null;
            if($user && $user->is_login){
            $billing = \App\Models\Billing::where('user_id', $user->getKey())->first();
            $orders = \App\Models\Order::where('user_id', $user->getKey())->get();
            }

@endphp

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                   <div class="container my-5 mx-4">

                   @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✓ Success!</strong> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($message = Session::get('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>✗ Error!</strong> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                          
                            <form action="{{ route('user.settings.update')}}" method="POST">
                                @csrf

                        <div class="card p-4">


                    

                        <div class="row">
                            <div class="col-xl-8 col-md-8">
                                <h2>Account Setting</h2>

                                <div class="row mt-3">
                                    <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Full Name:</h4></label>
                                         <input type="text"  name="fullname" class="form-control" placeholder="John" value="{{$billing->fullname}}">
                                    </div>

                                     <!--<div class="col-lg-6 my-4">
                                         <label class="form-label"><h4>Last Name:</h4></label>
                                         <input type="text" class="form-control" placeholder="Deo">
                                    </div>-->

                                    <div class="col-lg-12 mb-5">
                                        <label class="form-label"><h4>Email:</h4></label>
                                         <input type="email" name="email" class="form-control" placeholder="john@gmail.com" value="{{$billing->email}}">
                                    </div>

                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label"><h4>Phone Number:</h4></label>
                                         <input type="tel" name="phone" class="form-control" placeholder="+91" disabled value="{{$user->phone}}">
                                    </div>

                                    <!--<div class="d-flex justify-content-center my-4">
    <button class="btn btn-primary mt-4">Save Changes</button>
</div>-->



                                </div>
                            </div>
                           <!-- <div class="col-xl-4 col-md-4 mt-5">
                                <div class="text-center">
                                     <img src="{{asset('assets/images/review/user.avif')}}" style="width:155px;">
                                     <div class="mt-3">
                                        <label for="image" class="form-label btn btn-primary text-center">Choose Image</label>
                                        <input type="file" class="form-control d-none" id="image">
                                    </div>
                                 </div>
                                 </div>-->

                                  <div class="row mt-4">
                            <div class="col-xl-8 col-md-8 mt-4">
                                <h2>Billing Address</h2>
                                <div class="row mt-3">

                                    <div class="col-lg-12 my-4">
    <label class="form-label"><h4>Country:</h4></label>
    <select class="form-select form-control" name="country" aria-label="Default select example">
        <option disabled {{ $billing->country == null ? 'selected': ''}}>
            <h3>Select your Country</h3>
        </option>
        
        
        <option value="India" {{ $billing->country == 'India' ? 'selected': ''}}>India</option>
        <option value="Australia" {{ $billing->country == 'Australia' ? 'selected': ''}}>Australia</option>
        <option value="Canada" {{ $billing->country == 'Canada' ? 'selected': ''}}>Canada</option>
        <option value="USA" {{ $billing->country == 'USA' ? 'selected': ''}}>USA</option>
        <option value="Hyderabad" {{ $billing->country == 'Hyderabad' ? 'selected': ''}}>Hyderabad</option>
        <option value="Switzerland" {{ $billing->country == 'Switzerland' ? 'selected': ''}}>Switzerland</option>
        <option value="China" {{ $billing->country == 'China' ? 'selected': ''}}>China</option>
    </select>
</div>


                                    <!--<div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>First Name:</h4></label>
                                         <input type="text" class="form-control" placeholder="John">
                                    </div>

                                     <div class="col-lg-6 my-4">
                                         <label class="form-label"><h4>Last Name:</h4></label>
                                         <input type="text" class="form-control" placeholder="Deo">
                                    </div>

                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Email:</h4></label>
                                         <input type="email" class="form-control" placeholder="john@gmail.com">
                                    </div>

                                     <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Phone number:</h4></label>
                                         <input type="tel" class="form-control" placeholder="+91">
                                    </div>-->


                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Pin Code:</h4></label>
                                         <input type="text" name="pincode" class="form-control" placeholder="1323312" value="{{$billing->pincode}}">
                                    </div>

                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Landmark:</h4></label>
                                         <input type="text" name="landmark" class="form-control" placeholder="Testimoney" value="{{$billing->landmark}}">
                                    </div>

                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>City:</h4></label>
                                       <select class="form-select form-control" name="city" aria-label="Default select example">
                                        
                                    <option disabled {{ $billing->city == null ? 'selected': ''}}>Select your City</option>
                                    <option value="Mumbai" {{ $billing->country == 'Mumbai' ? 'selected': ''}}>Mumbai</option>
                                    <option value="Kolkata" {{ $billing->country == 'Kolkata' ? 'selected': ''}}>Kolkata</option>
                                    <option value="Sydney" {{ $billing->country == 'Sydney' ? 'selected': ''}}>Sydney</option>
                                    <option value="Toronto" {{ $billing->country == 'Toronto' ? 'selected': ''}}>Toronto</option>
                                    <option value="Los Angeles" {{ $billing->country == 'Los Angeles' ? 'selected': ''}}>Los Angeles</option>
                                    <option value="Switzerland" {{ $billing->country == 'Switzerland' ? 'selected': ''}}>Switzerland</option>
                                    <option value="Chongqing" {{ $billing->country == 'Chongqing' ? 'selected': ''}}>Chongqing</option>
                                </select>
                            </div>



                                     
                                    <div class="col-lg-6 mb-3 my-4">
                                         <label class="form-label"><h4>State:</h4></label>
                                    <select class="form-select form-control" name="state" aria-label="Default select example">
                                    <option disabled {{ $billing->state == null ? 'selected': ''}}>Select your State</option>
                                     <option value="Assam" {{ $billing->state == 'Assam' ? 'selected': ''}}>Assam</option>
                                    <option value="Jharkhand" {{ $billing->state == 'Jharkhand' ? 'selected': ''}}>Jharkhand</option>
                                    <option value="Victoria" {{ $billing->state == 'Victoria' ? 'selected': ''}}>Victoria</option>
                                    <option value="Washington" {{ $billing->state == 'Washington' ? 'selected': ''}}>Washington</option>
                                    <option value="Telangana" {{ $billing->state == 'Telangana' ? 'selected': ''}}>Telangana</option>
                                    <option value="Swizerland" {{ $billing->state == 'Swizerland' ? 'selected': ''}}>Swizerland</option>
                                    <option value="Tibet" {{ $billing->state == 'Tibet' ? 'selected': ''}}>Tibet</option>
                                    </select>
                                    </div>

                                   

                                    <div class="d-flex justify-content-center my-4">
    <button type="submit" class="btn btn-primary">Save Changes</button>
</div>
</form>


                                



                            </div>

                          



                            </div>
                          
</div>



</div>



                       

    
</main>
                 

          
@endsection              
                