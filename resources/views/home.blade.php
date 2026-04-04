@extends('layouts.main')
@push('title')
<title>Home Page</title>
@endpush
@section('content')


<div id="carouselExampleIndicators" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{asset('assets/images/slide1.png') }}" class="d-block w-100" alt="Slider 1">
    </div>
    <div class="carousel-item">
      <img src="{{asset('assets/images/slide2.png') }}" class="d-block w-100" alt="Slider 2">
    </div>
    <div class="carousel-item">
      <img src="{{asset('assets/images/slide3.png') }}" class="d-block w-100" alt="Slider 3">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<!-- Product section -->

<section class="my-5">

        <div class="container">
            

            <div class="d-flex">
            <div class="p-2 flex-grow-1"><h1 class="mb-3">Top Deals</h1></div>
            <div class="p-2"><a href="{{url('category/electronics')}}" class="btn theme-green-btn text-light rounded-pill px-3 py-2">View All</a></div>
            
            </div>
                            <div class="row theme-product row-gap-4">

                            @foreach($products as $product)
                              
                            
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('storage/'.$product->p_image)}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">{{ $product->p_name }}</a></h5>
                         <h4 class="card-title text-center">₹ {{ $product->p_price }}.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>
                    @endforeach

                    
                   <!-- <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('assets/images/products/Slide1 (Products).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Nikka Earrings</a></h5>
                         <h4 class="card-title text-center">₹ 19034.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                     <a href="#"><img src="{{asset('assets/images/products/Slide 3(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Pinky kruti</a></h5>
                         <h4 class="card-title text-center">₹ 23444.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                   <a href="#"><img src="{{asset('assets/images/products/Lide 9(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Awesome purse</a></h5>
                         <h4 class="card-title text-center">₹ 12555.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>-->
                </div>
        </div>

</section>

<!--Best of Electronics-->

<section class="my-5">

        <div class="container">
            

            <div class="d-flex">
            <div class="p-2 flex-grow-1"><h1 class="mb-3">Best of Electronics</h1></div>
            <div class="p-2"><a href="{{url('category/electronics/tv')}}" class="btn theme-green-btn text-light rounded-pill px-3 py-2">View All</a></div>
            
            </div>
                            <div class="row theme-product">
                              @foreach ($electronics as $electronic)

                                
                              
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('storage/'.$electronic->p_image)}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none"> {{$electronic->p_name}}</a></h5>
                         <h4 class="card-title text-center">₹ {{$electronic->p_price}}.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>
                              @endforeach

                    
                    <!--<div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('assets/images/products/Apple watch.jpeg')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple watch</a></h5>
                         <h4 class="card-title text-center">₹ 4566.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                     <a href="#"><img src="{{asset('assets/images/products/iphone13(2).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Apple phone</a></h5>
                         <h4 class="card-title text-center">₹ 34555.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                   <a href="#"><img src="{{asset('assets/images/products/Fridge.avif')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Blueberry Fridge</a></h5>
                         <h4 class="card-title text-center">₹ 56440.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>-->
                </div>
        </div>

</section>

<!-- Poplualr Product-->

<section class="my-5">

        <div class="container">
            

            <div class="d-flex">
            <div class="p-2 flex-grow-1"><h1 class="mb-3">Poplular Products</h1></div>
            <div class="p-2"><a href="{{url('category/electronics/tv')}}" class="btn theme-green-btn text-light rounded-pill px-3 py-2">View All</a></div>
            
            </div>
                            <div class="row theme-product">
                              @foreach ( $popular as $pop)

                              
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('storage/'.$pop->p_image)}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">{{ $pop->p_name }}</a></h5>
                         <h4 class="card-title text-center">₹ {{ $pop->p_price }}.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>
                    @endforeach

                    
                   <!--<div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('assets/images/products/Fridge.avif')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Bluberry Fridge</a></h5>
                         <h4 class="card-title text-center">₹ 56440.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                     <a href="#"><img src="{{asset('assets/images/products/Microwave.png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Choice Mivrowave</a></h5>
                         <h4 class="card-title text-center">₹ 45667.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                   <a href="#"><img src="{{asset('assets/images/products/Dishwasher.jpeg')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Hero Dishwasher</a></h5>
                         <h4 class="card-title text-center">₹ 75000.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>-->
                </div>
        </div>

</section>


<!--Recently Viewed-->

<section class="my-5">

        <div class="container">
            

            <div class="d-flex">
            <div class="p-2 flex-grow-1"><h1 class="mb-3">Recently Viewed</h1></div>
            <div class="p-2"><a href="{{url('category/electronics/tv')}}" class="btn theme-orange-btn text-light rounded-pill px-3 py-2">View All</a></div>
            
            </div>
                            <div class="row theme-product">
                              @foreach($recent as $rec)

                              
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('storage/'.$rec->p_image)}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">{{ $rec->p_name }}</a></h5>
                         <h4 class="card-title text-center">₹ {{ $rec->p_price }}.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>
                    @endforeach

                    
                   <!-- <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                    <a href="#"><img src="{{asset('assets/images/products/Slide 2(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Carten Perfume</a></h5>
                         <h4 class="card-title text-center">₹ 25008.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                     <a href="#"><img src="{{asset('assets/images/products/Slide 7(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Jokky Shoes</a></h5>
                         <h4 class="card-title text-center">₹ 3422.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>

                    
                    <div class="col-lg-3 mt-4">
                     <div class="card">
                      


                   <a href="#"><img src="{{asset('assets/images/products/Slide 4(Product).png')}}" class="card-img-top" alt="..."></a>
                    <div class="card-body">
                        <h5 class="card-title text-center"><a href="#" class="text-dark text-decoration-none">Nyara Diamond Ring</a></h5>
                         <h4 class="card-title text-center">₹ 3456.00</h4>
                       
                       
                    </div>
                    </div>
                    </div>-->
                </div>
        </div>
        

</section>


@endsection
