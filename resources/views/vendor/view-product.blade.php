@extends('vendor.includes.main')

@push('title')

<title>Dashboard - Vendor</title>

@endpush

@section('content')
        
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="card p-4 mt-5">

                            @session('msg')
                            <div class="alert alert-success">{{ session('msg') }}</div>
                            @endsession


                            <div class="row">
                                <div class="col-xl-12 col-md-12">
                                    <div class="d-flex">
                                        <h3>View detail</h3>
</div>
<div class="mt-4">
                       <table id="datatablesSimple">
    <thead class="table-light">
        <tr>
            <th class="text-start"><h3>Product</h3></th>
            <th><h3>Price</h3></th>
             <th><h3>Category</h3></th>
            <th><h3>Stock</h3></th>
            <th><h3>Description</h3></th>
            <th><h3>Action</h3></th>
             
            
        </tr>
    </thead>
    
    <tbody>

    @if($products->count() >0)

        @foreach($products as $product)


         <tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('storage/'.$product->p_image) }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0"><h5>{{ $product->p_name }}</h5></h7>
                </div>
            </td>

            <td><h5>₹ {{ $product->p_price }}.00</h5></td>

            <td><h5>
                {{ $product->category?->c_name }}
            </td></h5>

            <td><h5>
               {{ $product->p_stock }}
            </td></h5>

            <td><h5>{{ $product->p_description }}</h5></td>
            <td><h5>
                <a href="{{url('vendor/edit-product', $product->p_id)}}" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i></a>
                <form method="POST" action="{{url('vendor/delete-product',$product->p_id)}}" class="d-inline">
                    @csrf
                    @method('DELETE')
                <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
            </h5></td>
           
           
            
        </tr>

        @endforeach

    @endif

       

    
</tbody>

</table>

                    
                  </div>
                       
</div>
</div>
</div>
</div>
                       
                </main>

                



@endsection

                 
