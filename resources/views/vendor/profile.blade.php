@extends('vendor.includes.main')

@push('title')

<title>Profile</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <form method="POST" action="{{url('vendor/profile')}}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                    <div class="container-fluid px-4">
                    @session('msg') 
                    <div class="alert alert-success mt-4">{{ session('msg') }}</div> 
                    @endsession
                             <div class="card p-4 mt-5">
                        <div class="row">
                            <div class="col-xl-8 col-md-8">
                                <h2>Basic Information</h2>
                                <div class="row mt-3">

                                 <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Identification Number:</h4></label>
                                         <input type="text" name="id_number" class="form-control" value="{{$vendor?->id_number}}">
                                            @error('id_number')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror

                                    </div>

                                    <div class="col-lg-6 mb-4">
                                        <label class="form-label"><h4>Business Name:</h4></label>
                                         <input type="text" name="business_name" class="form-control" value="{{$vendor?->business_name}}">
                                           @error('business_name')
                                                 <p class="text-danger">{{$message }}</p>
                                            @enderror
                                    </div>

                                     <div class="col-lg-6 mb-4">
                                         <label class="form-label"><h4>User Name:</h4></label>
                                         <input type="text" name="full_name" class="form-control" value="{{ $vendor?->full_name }}">
                                           @error('full_name')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                    <div class="col-lg-6 mb-4">
                                        <label class="form-label"><h4>Email:</h4></label>
                                         <input type="email" name="email" class="form-control" value="{{ $vendor?->email }}">
                                          @error('email')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                    <div class="col-lg-6 mb-4">
                                        <label class="form-label"><h4>Phone Number:</h4></label>
                                         <input type="tel" name="phone" class="form-control" value="{{ $vendor?->phone }}">
                                           @error('phone')
                                                 <p class="text-danger">{{ $message  }}</p>
                                            @enderror
                                    </div>

                                    <div class="col-lg-12 mb-4">
                                        <label class="form-label"><h4>Address:</h4></label>
                                        <textarea class="form-control" name="address">{{ $vendor?->address }}</textarea>
                                          @error('address')
                                                 <p class="text-danger">{{ $message  }}</p>
                                            @enderror
                                    </div>

                                  



                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4 mt-5">
                                <div class="text-center">
                                     <img src="{{asset('storage/'.$vendor->image )}}" style="width:155px;">
                                     <div class="mt-3">
                                        <label for="image" class="form-label btn btn-primary text-center">Choose Image</label>
                                        <input type="file" name="image" class="form-control d-none" id="image">

                                         @error('image')
                                                 <p class="text-danger">{{ $message  }}</p>
                                            @enderror
                                    </div>
                                 </div>
                                 </div>

                                  <div class="row mt-4">
                            <div class="col-xl-8 col-md-8 mt-4">
                                <h2>Business Information</h2>
                                <div class="row mt-3">

                                     <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Business Type:</h4></label>
                                       <select class="form-select form-control" aria-label="Default select example" name="business_type">
                                 
                                    <option @if ($vendor?->business_type=='sole proprietor')
                                        selected
                                    @endif value="sole proprietor">Sole Proprietor</option>
                                    <option @if ($vendor?->business_type=='patnership')
                                        selected
                                    @endif value="patnership">Patnership</option>
                                    <option @if ($vendor?->business_type=='co-operation')
                                        selected
                                    @endif value="co-operation">Co-operation</option>
                                    
                                    </select>

                                      @error('business_type')
                                                 <p class="text-danger">{{ $message  }}</p>
                                            @enderror
                                    </div>


                                    <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>GST Number:</h4></label>
                                         <input type="text" name="gst_number" class="form-control" value="{{ $vendor?->gst_number }}">
                                           @error('gst_number')
                                                 <p class="text-danger">{{ $message  }}</p>
                                            @enderror
                                    </div>

                                     <div class="col-lg-6 my-4">
                                         <label class="form-label"><h4>Business Category:</h4></label>
                                         <input type="text" name="business_category" class="form-control" value="{{ $vendor?->business_category }}">
                                           @error('business_category')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                     <div class="col-xl-8 col-md-8 mt-4">
                                <h2>Payment Information</h2>

                                

                                <div class="row mt-3">

                                 <div class="col-lg-6 my-4">
                                         <label class="form-label"><h4>Bank Account No:</h4></label>
                                         <input type="text" name="bank_account_no" class="form-control" value="{{ $vendor?->bank_account_no }}">
                                           @error('bank_account_no')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                   


                                     <div class="col-lg-6 my-4">
                                        <label class="form-label"><h4>Prefer Payment Method:</h4></label>
                                       <select class="form-select form-control" aria-label="Default select example" name="payment_method">
                                   
                                    <option @if ($vendor?->payment_method=='paypel')
                                        selected
                                    @endif value="paypel">Paypel</option>
                                    <option @if ($vendor?->payment_method=='bank transfer')
                                        selected
                                    @endif value="bank transfer">Bank Transfer</option>
                                    <option @if ($vendor?->payment_method=='e-wallet')
                                        selected
                                    @endif value="e-Wallet">E-Wallet</option>
                                    
                                    </select>

                                      @error('payment_method')
                                                 <p class="text-danger">{{ $message }}</p>
                                            @enderror
                                    </div>

                                    <div class="col-lg-3">
                                        <button class="btn btn-primary" type="submit">Save Changes</button>
                                    </div>
                                    

                                   

                                    

                                    



                                



                            </div>

                          



                            </div>
                          
</div>



                      
                                 </div>

                                 </form>


                </main>

                



@endsection

                 
