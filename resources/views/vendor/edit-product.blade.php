@extends('vendor.includes.main')

@push('title')

<title>Dashboard - Vendor</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                       
                             <div class="card p-4 mt-5">

                            <form method="POST" action="{{url('vendor/edit-product', $product->p_id )}}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                        <div class="row">
                            <div class="col-xl-8 col-md-8">
                                <h2>Edit Product</h2>
                                <div class="row mt-3">
                                    <div class="col-lg-12 my-4">
                                        <label class="form-label"><h4>Product Name:</h4></label>
                                         <input type="text" class="form-control" name="p_name" value="{{$product->p_name}}">
                                    </div>

                                     <div class="col-lg-12 my-4">
                                         <label class="form-label"><h4>Price:</h4></label>
                                         <input type="text" class="form-control" name="p_price" value="₹ {{$product->p_price}}">
                                    </div>

                                    <div class="col-lg-12 mt-4">
                                        <label class="form-label"><h4>Category:</h4></label>
                                         <select class="form-select form-select-lg mb-3" name="c_id" aria-label="Default select example">
                                            @foreach ($category as $cat)

                                             <option @if ( $cat->c_id==$product->c_id)
                                                selected
                                             @endif value="{{ $cat->c_id }}"> {{ $cat->c_name }} </option>
                                            @endforeach
                                       
                                        </select>
                                     </div>

                                    <div class="col-lg-12 mt-5">
                                        <label class="form-label"><h4>Stock Quantity:</h4></label>
                                         <input type="text" class="form-control" name="p_stock" value="{{$product->p_stock}}">
                                    </div>

                                    <div class="col-lg-12 mt-5">
                                        <label class="form-label"><h4>Product Description:</h4></label>
                                        <textarea class="form-control" name="p_description" placeholder="Fill product Description" id="floatingTextarea">{{$product->p_description}}</textarea>
                                    </div>

                                    <div class="col-lg-3">
    <button class="btn btn-primary mt-5" type="submit" ><h5>Edit Product</h5></button>
</div>


                                </div>
                            </div>
                            <div class="col-xl-4 col-md-4 mt-5">
                                <div class="text-center">
                                     <img src="{{asset('storage/'.$product->p_image)}}" style="width:155px;" >
                                     <div class="mt-3">
                                        <label for="image" class="form-label btn btn-primary text-center mt-4">Product Image</label>
                                        <input type="file" name= "p_image" class="form-control d-none" id="image">
                                    </div>
                                 </div>
                                 </div>
</form>
                                </div>

                </main>

                



@endsection

                 
