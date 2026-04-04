@extends('layouts.main')

@push('title')
<title>Product Detail</title>
@endpush

@section('content')
<div class="container-fluid bg-light p-5 mt-5">
    <h1 class="text-center text-secondary">
       <i class="fa-solid fa-bag-shopping"></i> Cart List
    </h1>
</div>

<!-- Product Section -->

<section>
    <div class="container">
        <div class="row my-5">
            <div class="col-lg-12">

                {{-- ✅ Cart Table --}}
                <table class="table" id="cart-table" style="display:none;">
                    <thead>
                        <tr>
                            <th><h4>Product</h4></th>
                            <th><h4>Price</h4></th>
                            <th><h4>Quantity</h4></th>
                            <th><h4>Subtotal</h4></th>
                            <th><h4>Remove</h4></th>
                        </tr>
                    </thead>
                    {{-- ✅ id="cart-body" not class --}}
                    <tbody id="cart-body">
    <!--<tr>
      <th>
        <div class="d-flex">
            <div>
              <img src="{{ asset('assets/images/products/Earrings.avif') }}" style="width:70px;" class="rounded-3">
            </div>  
            <div>
            <h5 class="p-3">Niika Earrings</h5>
</div>
            </div>
             
        
      </th>
      <td><h5>₹ 19034.00</h5></td>
      <td><div class="d-flex flex-row mb-3">
  
  <div class="p-1">
    <span class="ms-1 btn btn-secondary btn-sm rounded-start-pill">
        <i class="fa-solid fa-minus"></i>
        
</span>

<span class="mx-2">
        01      
</span>

<span class="ms-1 btn btn-secondary btn-sm rounded-end-pill">
       <i class="fa-solid fa-plus"></i>
        
</span>
  </div>
</div>

</div></td>
      <td><h5>₹ 19034.00</h5></td>
       <td><h5><button type="button" class="btn-close" aria-label="Close"></button></h5></td>
    </tr>-->

   <!-- <tr>
      <th>
        <div class="d-flex">
            <div>
              <img src="{{ asset('assets/images/products/bracelets.png') }}" style="width:70px;" class="rounded-3">
            </div>  
            <div>
            <h5 class="p-3">bracelets.png</h5>
</div>
            </div>
             
        
      </th>
      <td><h5>₹ 64577.00</h5></td>
      <td><div class="d-flex flex-row mb-3">
  
  <div class="p-1">
    <span class="ms-1 btn btn-secondary btn-sm rounded-start-pill">
        <i class="fa-solid fa-minus"></i>
        
</span>

<span class="mx-2">
        01      
</span>

<span class="ms-1 btn btn-secondary btn-sm rounded-end-pill">
       <i class="fa-solid fa-plus"></i>
        
</span>
  </div>
</div>

</div></td>
      <td><h5>₹ 64577.00</h5></td>
       <td><h5><button type="button" class="btn-close" aria-label="Close"></button></h5></td>
    </tr>

    <tr>
      <th>
        <div class="d-flex">
            <div>
              <img src="{{ asset('assets/images/products/Fridge.avif') }}" style="width:70px;" class="rounded-3">
            </div>  
            <div>
            <h5 class="p-3">Blueberry Fridge</h5>
</div>
            </div>
             
        
      </th>
      <td><h5>₹ 56440.00</h5></td>
      <td><div class="d-flex flex-row mb-3">
  
  <div class="p-1">
    <span class="ms-1 btn btn-secondary btn-sm rounded-start-pill">
        <i class="fa-solid fa-minus"></i>
        
</span>

<span class="mx-2">
        01      
</span>

<span class="ms-1 btn btn-secondary btn-sm rounded-end-pill">
       <i class="fa-solid fa-plus"></i>
        
</span>
  </div>
</div>

</div></td>
      <td><h5>₹ 56440.00</h5></td>
       <td><h5><button type="button" class="btn-close" aria-label="Close"></button></h5></td>
    </tr>-->
    
 </tbody>
                </table>

                {{--  Empty cart message shown by default --}}
                <div id="empty-cart-message" class="text-center py-5">
                    <i class="fa-solid fa-cart-shopping fa-3x text-muted mb-3 d-block"></i>
                    <h3>Your cart is empty!</h3>
                    <p>You have no item in your shopping cart.</p>
                    <a href="{{ url('/') }}"
                       class="btn theme-green-btn text-light rounded-pill px-4 py-2 mt-3">
                        Continue Shopping
                    </a>
                </div>

                {{--  Price summary hidden by default --}}
                <div class="col-lg-5 ms-auto my-5" id="price-summary" style="display:none;">
                    <h3 class="text-center">Price Details</h3>

                    <div class="d-flex justify-content-between align-items-center mb-3 px-2 mt-5">
                        <h4 class="mb-0">SubTotal</h4>
                        {{--  Fixed id="subtotal-val" --}}
                        <h4 class="mb-0" id="subtotal-val">₹ 0.00</h4>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 px-2 mt-4">
                        <h4 class="mb-0">GST(18%)</h4>
                        {{--  Fixed id="gst-val" --}}
                        <h4 class="mb-0" id="gst-val">₹ 0.00</h4>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3 px-2 mt-4">
                        <h4 class="mb-0">Delivery Charge</h4>
                        <h4 class="mb-0">Free</h4>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between align-items-center mb-3 px-2 mt-4">
                        <h4 class="mb-0">Total</h4>
                        {{--  Fixed id="total-val" --}}
                        <h4 class="mb-0" id="total-val">₹ 0.00</h4>
                    </div>

                    <div class="mt-4">
                        <a href="{{ url('checkout/product') }}"
                           class="btn theme-orange-btn text-light rounded-pill w-100 px-3 py-2 mt-4">
                            Proceed to Checkout
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        renderCart();
    });

    function renderCart(){
        const cart         = JSON.parse(localStorage.getItem("cart")) || [];
        const cartBody     = document.getElementById("cart-body");
        const emptyMessage = document.getElementById("empty-cart-message");
        const priceSummary = document.getElementById("price-summary");
        const cartTable    = document.getElementById("cart-table");

        let subTotal = 0;

        //  Clear table body
        cartBody.innerHTML = "";

        if(cart.length === 0){
            // Cart is empty — show message, hide table and prices
            emptyMessage.style.display = "block";
            priceSummary.style.display = "none";
            cartTable.style.display    = "none";

        } else {
            //  Cart has items — hide message, show table and prices
            emptyMessage.style.display = "none";
            priceSummary.style.display = "block";
            cartTable.style.display    = "table";

            // Render each cart item as table row
            cart.forEach(function(item, index){
                subTotal += parseFloat(item.total_price);

                cartBody.innerHTML += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="${item.image_url}"
                                     style="width:70px; border-radius:8px;"
                                     alt="${item.product_name}">
                                <h5 class="mb-0">${item.product_name}</h5>
                            </div>
                        </td>
                        <td><h5>₹ ${parseFloat(item.product_price).toFixed(2)}</h5></td>
                        <td><h5>${item.quantity}</h5></td>
                        <td><h5>₹ ${parseFloat(item.total_price).toFixed(2)}</h5></td>
                        <td>
                            <button type="button"
                                    class="btn-close"
                                    onclick="removeItem(${index})">
                            </button>
                        </td>
                    </tr>
                `;
            });

            //  Calculate GST and Total
            let gst   = subTotal * 0.18;
            let total = subTotal + gst;

            //  Update price values with correct IDs
            document.getElementById("subtotal-val").innerHTML = `₹ ${subTotal.toFixed(2)}`;
            document.getElementById("gst-val").innerHTML      = `₹ ${gst.toFixed(2)}`;
            document.getElementById("total-val").innerHTML    = `₹ ${total.toFixed(2)}`;
            return;
        }
    }

    //  Remove item from cart
    function removeItem(index){

        if(!confirm("Are you sure you want to delete item from the cart"))return
        var cart = JSON.parse(localStorage.getItem("cart")) || [];
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCart();
    }
</script>

@endsection