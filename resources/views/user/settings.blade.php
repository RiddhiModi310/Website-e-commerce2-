@extends('user.layouts.main')
@push('title')
<title>Order History</title>
@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                   <div class="container my-5 mx-4">

                        <div class="card p-4">
                       

                        <div class="row">
                            <div class="col-xl-8 col-md-8">
                                <h2>Account Setting</h2>
                                <div class="row mt-3">
                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>First Name:</h4></label>
                                         <input type="text" class="form-control" placeholder="John">
                                    </div>

                                     <div class="col-lg-6 my-4">
                                         <label class="form-label"><h4>Last Name:</h4></label>
                                         <input type="text" class="form-control" placeholder="Deo">
                                    </div>

                                    <div class="col-lg-12 mb-5">
                                        <label class="form-label"><h4>Email:</h4></label>
                                         <input type="email" class="form-control" placeholder="john@gmail.com">
                                    </div>

                                    <div class="col-lg-12 mb-3">
                                        <label class="form-label"><h4>Phone Number:</h4></label>
                                         <input type="tel" class="form-control" placeholder="+91">
                                    </div>

                                    <div class="d-flex justify-content-center my-4">
    <button class="btn btn-primary mt-4">Save Changes</button>
</div>



                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4 mt-5">
                                <div class="text-center">
                                     <img src="{{asset('assets/images/review/user.avif')}}" style="width:155px;">
                                     <div class="mt-3">
                                        <label for="image" class="form-label btn btn-primary text-center">Choose Image</label>
                                        <input type="file" class="form-control d-none" id="image">
                                    </div>
                                 </div>
                                 </div>

                                  <div class="row mt-4">
                            <div class="col-xl-8 col-md-8 mt-4">
                                <h2>Billing Address</h2>
                                <div class="row mt-3">

                                     <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Country:</h4></label>
                                       <select class="form-select form-control" aria-label="Default select example">
                                    <option selected><h3>Select your Country</h3></option>
                                    <option value="1">India</option>
                                    <option value="2">Australia</option>
                                    <option value="3">Canada</option>
                                    <option value="4">USA</option>
                                    <option value="5">Hyderabad</option>
                                    <option value="6">Swizerland</option>
                                    <option value="7">China</option>
                                    </select>
                                    </div>


                                    <div class="col-lg-6 my-4">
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
                                    </div>


                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Pin Code:</h4></label>
                                         <input type="text" class="form-control" placeholder="1323312">
                                    </div>

                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Landmark:</h4></label>
                                         <input type="text" class="form-control" placeholder="Testimoney">
                                    </div>

                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>City:</h4></label>
                                       <select class="form-select form-control" aria-label="Default select example">
                                    <option selected>Select your City</option>
                                    <option value="1">Mumbai</option>
                                    <option value="2">Kolkata</option>
                                    <option value="3">Sydney</option>
                                    <option value="4">Toronto</option>
                                    <option value="5">Los Angeles</option>
                                    <option value="6">Zurich</option>
                                    <option value="7">Chongqing</option>
                                    </select>
                                    </div>

                                    <div class="col-lg-6 mb-3 my-4">
                                         <label class="form-label"><h4>State:</h4></label>
                                    <select class="form-select form-control" aria-label="Default select example">
                                    <option selected>Select your State</option>
                                    <option value="1">Assam</option>
                                    <option value="2">Jharkhand</option>
                                    <option value="3">Victoria</option>
                                    <option value="4">Washington</option>
                                    <option value="5">Telangana</option>
                                    <option value="6">Swizerland</option>
                                    <option value="7">Tibet</option>
                                    </select>
                                    </div>

                                    <div class="d-flex justify-content-center my-4">
    <button class="btn btn-primary">Save Changes</button>
</div>



                                



                            </div>

                          



                            </div>
                          
</div>



</div>



                       

    
</main>
                 

          
@endsection              
                