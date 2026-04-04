@extends('layouts.main')

@push('title')
<title>Product Detail</title>
@endpush

@section('content')

<!-- Page Title -->
<div class="container-fluid bg-light p-5 mt-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-layer-group"></i> {{ $product_detail->p_name }}
    </h1>
</div>

<!-- Product Section -->
<section class="my-5">
    <div class="container">
        <div class="row">

            <!-- Product Image -->
            <div class="col-lg-4">
                <img src="{{asset('storage/'.$product_detail->p_image)}}" 
                     class="rounded img-fluid">
            </div>


          

            <!-- Product Details -->
            <div class="col-lg-8">
                <div class="card border-0">
                    <div class="card-body">

                        <h2>{{ $product_detail->p_name }}</h2>
                        <h5>₹ {{ $product_detail->p_price }}.00</h5>
                         
                        <div class="d-flex flex-row mb-3">
                        <div>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
</div>
<div class="p-1 mx-2">
     <h6>(2 Customer Ratings)</h6>
</div>
</div>
</div>

<p><h4>{{ $product_detail->p_description }}</h4></p>
                         
                           
                        

                        <div>
<div class="d-flex flex-row mb-3">
  <div class="p-1"><h5>Quantity</h5></div>
  <div class="p-1">
    <button class="ms-1 btn btn-secondary btn-sm rounded-start-pill dec-qty">
        <i class="fa-solid fa-minus"></i>
        
</button>

<input class="mx-2 qty-val text-center border-0 bg-white" value="1" disabled style="width: 30px;">
        
</input>

<button class="ms-1 btn btn-secondary btn-sm rounded-end-pill inc-qty">
       <i class="fa-solid fa-plus"></i>
        
</button>
  </div>
</div>

</div>

                        <div class="mt-3">
                            <button class="btn theme-green-btn text-light rounded-pill me-2 px-3 py-2 px-3 py-2 px-3 py-2 add-to-cart">
                                Add to Cart
                            </button>
                            <button class="btn theme-orange-btn text-light rounded-pill px-3 py-2 px-3 py-2 px-3 py-2">
                                Buy Now
                            </button>
                        </div>

                        

                        <!-- Description -->
                         <div class="my-4">
                        <h4>Product Description</h4>
                        <p><h4>
                           {{ $product_detail->p_description }}
</h4></p>
                   

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Recently Viewed Section (Correct Position) -->
<section class="my-5">
    <div class="container">

        <div class="d-flex mb-4">
            <div class="flex-grow-1">
                <h2>Related Products</h2>
            </div>
            <div>
                <a href="#" class="btn theme-orange-btn text-light rounded-pill px-3 py-2 px-3 py-2 px-3 py-2">
                    View All
                </a>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-3">
                <div class="card">
                    <a href="#"><img src="{{asset('assets/images/products/Eyeshadow.avif')}}" 
                         class="card-img-top" alt="..."></a>
                    <div class="card-body text-center">
                        <h4>Lorel Eyeshadow</h4>
                        <h5>₹ 1000.00</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card">
                    <a href="#"><img src="{{asset('assets/images/products/bracelets.png')}}" 
                         class="card-img-top"></a>
                    <div class="card-body text-center">
                        <h4>Silver Braclet</h4>
                        <h5>₹ 25000.00</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card">
                    <a href="#"><img src="{{asset('assets/images/products/Apple Laptop.jpg')}}" 
                         class="card-img-top"></a>
                    <div class="card-body text-center">
                        <h4>Apple Laptop</h4>
                        <h5>₹ 34443.00</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                <div class="card">
                    <a href="#"><img src="{{asset('assets/images/products/Microwave.png')}}" 
                         class="card-img-top"></a>
                    <div class="card-body text-center">
                        <h4>Choice Mivrowaver</h4>
                        <h5>₹ 45667.00</h5>
                     </div>
            </div>
</div>
</div>
</section>
                  

<!-- Review -->
<section class="my-5">
    <div class="container">

        <h2>02 Reviews</h2>

        <div class="row mt-5">
            <div class="col-lg-2">
                 <img src="{{asset('assets/images/review/user.avif')}}"
                     class="rounded-circle img-fluid" style="width:140px; height:180px; object-fit:cover;">
            </div>

            <div class="col-lg-10">
                <div>
                    <h4 class="mt-3">John Deo</h4>
                    <div>
                         <div class="d-flex mb-4">
            <div class="flex-grow-1"> <h5>19th Dec, 2024</h5> </div>
            <div>
                <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star"></span>
            </div>
        </div>
                    </div>
                  <p class="mb-0"><h5>Amazing product. Quality is very good and delivery was fast.</h5></p>
                    <div>
                       <a class="btn theme-orange-btn  text-light rounded-pill px-3 py-2 px-3 py-2 px-3 py-2">
                                Reply
                            </a>  
                    </div>
                </div>
            </div>
              <div class="col-lg-2 mt-4">
                 <img src="{{asset('assets/images/review/user.avif')}}"
                     class="rounded-circle img-fluid" style="width:140px; height:180px; object-fit:cover;">
            </div>

            <div class="col-lg-10 mt-4">
                <div>
                    <h4 class="mt-3">Alex Jendar</h4>
                    <div>
                         <div class="d-flex mb-4">
            <div class="flex-grow-1"> <h5>21th Dec, 2023</h5> </div>
            <div>
                <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
                        <span class="fa fa-star checked"></span>
            </div>
        </div>
                    </div>
                  <p class="mb-0"><h5>Your attention to detail really elevated the final product. Amazing work.</h5></p>
                    <div>
                       <a class="btn theme-orange-btn  text-light rounded-pill px-3 py-2 px-3 py-2 px-3 py-2">
                                Reply
                            </a>  
                    </div>
                </div>
        </div>

    </div>
</section>


<!-- Add a Review -->
 <section>
    <div class="container my-5 bg-light p-5">
        <h2>Add a Review</h2>
     <div class="row">
        <div class="col-lg-12">
            <form>
                 <div class="form-text">Rate this Product? * 

                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>
                        <span class="fa fa-star"></span>

                 </div>
                <div class="row my-3">
                  <div class="col-lg-6 mb-3">
<input type="text" class="form-control form-control-lg" placeholder="Your Name">
</div>

<div class="col-lg-6 mb-3">
<input type="email" class="form-control form-control-lg" placeholder="Your Email">
</div>  

<div class="col-lg-12 mb-3">
    <textarea class="form-control form-control-lg" placeholder="Your Message" rows="4"></textarea>
</div>  

<div>
<a class="btn theme-orange-btn text-light rounded-pill px-3 py-2 px-3 py-2 px-3 py-2">Post a Comment<i class="fa-solid fa-arrow-right"></i></a>  
</div>

</div>
</form>
</div>
</div>
</div>
</section>
<!--</div>
</div>-->

       <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script>

            function increase_qty(){
                var _qty=$(".qty-val").val();
                _qty=parseInt(_qty)+parseInt(1);
                $(".qty-val").val(_qty);

            }

            function decrease_qty(){
                var _qty=$(".qty-val").val();
                if (_qty >1){
                _qty=parseInt(_qty)-parseInt(1);
                $(".qty-val").val(_qty);

            }else{
                alert('Qty should be atleat 1');
            }
}

          function add_to_cart(){
        var qty   = parseInt($(".qty-val").val());
        var name  = "{{ $product_detail->p_name }}";
        var price = parseFloat("{{ $product_detail->p_price }}");
        var total = qty * price;
        var image = "{{ asset('storage/'.$product_detail->p_image) }}";

        var cartData = {
            'product_name'  : name,
            'quantity'      : qty,
            'product_price' : price,
            'total_price'   : total,
            'image_url'     : image
        };

        // Get existing cart
        var cart = JSON.parse(localStorage.getItem("cart")) || [];

        //  Check if already in cart
        var existingIndex = cart.findIndex(function(item){
            return item.product_name === name;
        });

        if(existingIndex > -1){
            //  Update existing item
            cart[existingIndex].quantity    = parseInt(cart[existingIndex].quantity) + qty;
            cart[existingIndex].total_price = cart[existingIndex].quantity * price;
        } else {
            // Add new item
            cart.push(cartData);
        }

        // Save to localStorage
        localStorage.setItem("cart", JSON.stringify(cart));

        //  Debug — check console
        console.log("Cart saved:", JSON.parse(localStorage.getItem("cart")));

        // Update cart count
        updateCartCount();

        alert("Item added to cart!");
    }

    function updateCartCount(){
        var cart = JSON.parse(localStorage.getItem("cart")) || [];
        var totalItems = 0;
        cart.forEach(function(item){
            totalItems += parseInt(item.quantity);
        });
        $(".cart-count").text(totalItems);
    }

    $(document).ready(function(){
        $(document).on('click', '.inc-qty', increase_qty);
        $(document).on('click', '.dec-qty', decrease_qty);
        $(document).on('click', '.add-to-cart', add_to_cart);
        updateCartCount();
        console.log("Current cart:", JSON.parse(localStorage.getItem("cart")));
    });

</script>

<!--</section>-->


@endsection