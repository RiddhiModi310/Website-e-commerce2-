@extends('layouts.main')

@push('title')
<title>Category</title>
@endpush
@section('content')

<div class="container-fluid bg-light mt-5 p-5">
    <h1 class="text-center"><i class="fa-solid fa-layer-group"></i>{{$category->c_name}}</h1>
</div>




<!-- Products -->



<section class="my-5">

        <div class="container">
            
      


                  <div class="row theme-product">

                  @if ($category->subcategory->count()>0)

                  @foreach($category->subcategory as $subcat)
                    @foreach($subcat->products as $product)
                    <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                    <a href="{{route('product_detail', ['category'=>$category->c_name,'sub_category'=>$subcat->c_name,'product_detail'=>$product->p_name])}}"><img src="{{asset('storage/'. $product->p_image)}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">{{ $product->p_name}}</a></h5>
                         <h4 class="card-title text-center">₹   {{ $product->p_price}}.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>
@endforeach
@endforeach
@else <p class="alert alert-danger text-center">Data not found</p>
 @endif
                    
                    <!--<div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                    <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Slide1 (Products).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Nikka Earrings</a></h5>
                         <h4 class="card-title text-center">₹ 19034.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                     <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Slide 3(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Pinky kruti</a></h5>
                         <h4 class="card-title text-center">₹ 23444.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     
                    <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Lide 9(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Awesome purse</a></h5>
                         <h4 class="card-title text-center">₹ 12555.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Microwave.png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Choice Mivrowave</a></h5>
                         <h4 class="card-title text-center">₹ 45667.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Fridge.avif')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Bluberry Fridge</a></h5>
                         <h4 class="card-title text-center">₹ 56440.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/School bag.png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Fency Bag</a></h5>
                         <h4 class="card-title text-center">₹ 34447.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/bracelets.png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Silver braclet</a></h5>
                         <h4 class="card-title text-center">₹ 5655.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>


                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Headphone.webp')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Boss Headphone</a></h5>
                         <h4 class="card-title text-center">₹ 7877.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Eyeshadow.avif')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Lorel Eyeshadow</a></h5>
                         <h4 class="card-title text-center">₹ 1000.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                     <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/Vase.avif')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Desinging Vase</a></h5>
                         <h4 class="card-title text-center">₹ 56577.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>


                    <div class="col-lg-3 mt-4 mb-4">
                     <div class="card">
                      


                   <a href="{{url('category/electronics/tv')}}"><img src="{{asset('assets/images/products/WallHanging.jpg')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Designing Material</a></h5>
                         <h4 class="card-title text-center">₹ 1500.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>-->





                </div>
        </div>

</section>


@endsection