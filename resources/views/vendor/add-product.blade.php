@extends('vendor.includes.main')

@push('title')

<title>Add product</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                       
                             <div class="card p-4 mt-5">
                                  <form method="POST" action="{{url('vendor/add-product')}}" enctype="multipart/form-data">
                                 @csrf

                          
                             <div class="row">

                             @session('msg')
                            <div class="alert alert-success"> {{ session('msg') }} </div>
                             @endsession

                            <div class="col-xl-8 col-md-8">
                                <h2>Add Product</h2>    
                                <div class="row mt-3">


                                    
                                    <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Product Name:</h4></label>
                                         <input type="text" name="p_name" class="form-control" placeholder="Iphone">
                                         @error('p_name')
                                            
                                         <div class="text-danger">{{ $message }}</div>

                                         @enderror

                                    </div>

                                     <div class="col-lg-12 my-4">
                                         <label class="form-label"><h4>Price:</h4></label>
                                         <input type="text" name="p_price" class="form-control" placeholder="₹ 34555.00">

                                          @error('p_price')
                                            
                                         <div class="text-danger">{{ $message }}</div>

                                         @enderror
                                    </div>

                                    <div class="col-lg-12 mt-4">
                                        <label class="form-label"><h4>Category:</h4></label>
                                         <select class="form-select  form-select-lg mb-3" name="c_id" aria-label="Large select example">
                                            @if($category->count() > 0)
                                            @foreach($category as $cat)
                                                  <option value="{{ $cat->c_id }}">{{ $cat->c_name }}</option>
                                                    

                                            @endforeach
                                            @endif
                                        </select>

                                         @error('c_id')
                                            
                                         <div class="text-danger">{{ $message }}</div>

                                         @enderror
                                     </div>

                                    <div class="col-lg-12 mt-5">
                                        <label class="form-label"><h4>Stock Quantity:</h4></label>
                                         <input type="text" name="p_stock" class="form-control" placeholder="23 pics">

                                          @error('p_stock')
                                            
                                         <div class="text-danger">{{ $message }}</div>

                                         @enderror
                                    </div>

                                    <div class="col-lg-12 mt-5">
                                        <label class="form-label"><h4>Product Description:</h4></label>
                                        <textarea class="form-control" name="p_description" placeholder="Fill product Description" id="floatingTextarea"></textarea>

                                         @error('p_description')
                                            
                                         <div class="text-danger">{{ $message }}</div>

                                         @enderror
                                    </div>

                                    <div class="col-lg-3">
    <button class="btn btn-primary mt-5" type="submit"><h5>Add Product</h5></button>
</div>



                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4 mt-5">
                                <div class="text-center">
                                     <img src="{{asset('assets/images/products/bracelets.png')}}" style="width:155px;" >
                                     <div class="mt-3">
                                       <label for="p_image" class="form-label btn btn-primary text-center mt-4">
                                            Product Image
                                        </label>
                                        <input type="file" 
                                            name="p_image" 
                                            id="p_image" 
                                            class="form-control d-none" 
                                            accept="image/*"
                                            onchange="previewImage(this)">

                                        @error('p_image')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                 </div>
                                 </div>
</div>
                                 </form>
                                    </div>


                </main>

                



@endsection

                 
