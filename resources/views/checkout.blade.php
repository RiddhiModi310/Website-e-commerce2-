@extends('layouts.main')

@push('title')
<title>Checkout</title>
@endpush

<!--Billing Section-->

@section('content')
<div class="container-fluid bg-light p-5 mt-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-cart-shopping"></i>Checkout
    </h1>
</div>
 <section>
    <div class="container my-5 mt-4">

      <div class="row">

        <div class="col-lg-1 mb-3">
        <a href="{{url('cart-list/product')}}" class="btn theme-orange-btn text-white"><i class="fa-solid fa-arrow-left"></i>&nbsp; Back</a>
         </div> 

        <div class="col-lg-12">
            <form id="phoneForm">
                <div class="row my-3">

                <!--If not login-->
                

                <div class="col-lg-11 mb-3">
                <input type="tel" class="form-control form-control-lg" maxlength="10" placeholder="Enter Your Phone number">
                </div>  

                

                <div class="col-lg-1 mb-3">
                <button class="btn theme-green-btn btn-lg text-white ">Submit</button>
                </div>  

                <!-- If logged-->

               <!-- <div class="col-lg-6 mb-3">
                <input type="tel" class="form-control" value="6755647867" placeholder="Enter Your Phone number">
                </div>  

               

                <div class="col-lg-1 mb-3">
                <button class="btn theme-green-btn text-white ">Dasboard</button>
                </div>  -->


                </form>
                </div>

                    <!-- OTP Model -->

                    <div class="modal fade" id="otpModel" tabindex="-1" role="dialog">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form id="otpForm">
                        <div class="modal-header">
                            <h5 class="modal-title">Enter OTP</h5>     
                        </div>
                        <div class="modal-body">
                          <input type="text" name="otp" id="otp" maxlength="17" class="form-control" placeholder="Enter 16-digit OTP"> <!--</input>-->
                        </div>
                        <div class="modal-footer">
                         
                            <button type="submit" class="btn theme-green-btn">Verify OTP</button>
                        </div>
                        </form>
                        </div>
                        </div>
                        </div>

                </div>

        <h2>Billing Details</h2>
     <div class="row">
        <div class="col-lg-12">
            <form>
                <div class="row my-3">

                 <div class="col-lg-12 mb-3 mt-4">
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

<div class="col-lg-6 mb-3 mt-4">
<input type="text" class="form-control" placeholder="Full Name">
</div>
 

<div class="col-lg-6 mb-3 mt-4">
<input type="email" class="form-control" placeholder="Your Email">
</div>  

 <div class="col-lg-6 mb-3 mt-4">
<input type="text" class="form-control" placeholder="Pin Code">
</div>

 <div class="col-lg-6 mb-3 mt-4">
<input type="text" class="form-control" placeholder="Landmark">
</div>



<div class="col-lg-6 mb-3 mt-4">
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

<div class="col-lg-6 mb-3 mt-4">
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

<div class="col-lg-12 mb-3 mt-4">
    <textarea class="form-control" placeholder="Your Address" rows="4"></textarea>
</div> 



</div>
</form>
</div>
</div>
</div>
</section>

<!-- Your Order -->

<!--<section>
<div class="container">
    <h2>Your Orders</h2>
 <div class="row my-5">
    <div class="col-lg-12">
<table class="table align-middle text-center fs-5">
</div>
    <thead class="table-light">
        <tr>
            <th class="text-start"><h3>Product</h3></th>
            <th><h3>Price</h3></th>
            <th><h3>Quantity</h3></th>
            <th><h3>Sub total</h3></th>
            
        </tr>
    </thead>
    
    <tbody>-->

        <!-- ROW 1 -->
        <!--<tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('assets/images/products/Earrings.avif') }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0">Nikka Earrings</h7>
                </div>
            </td>

            <td>₹ 19034.00</td>

            <td>
                01
            </td>

            <td>₹ 19034.00</td>

            
        </tr>-->

        <!-- ROW 2 -->
        <!--<tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('assets/images/products/bracelets.png') }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0">Silver Bracelet</h7>
                </div>
            </td>

            <td>₹ 64577.00</td>

            <td>
                07
            </td>

            <td>₹ 64577.00</td>

           
        </tr>-->

        <!-- ROW 3 -->
        <!--<tr>
            <td class="text-start">
                <div class="d-flex align-items-center gap-4">
                    <img src="{{ asset('assets/images/products/Fridge.avif') }}"
                         style="width:80px; height:80px; object-fit:cover;">

                    <h7 class="mb-0">Blueberry Fridge</h7>
                </div>
            </td>

            <td>₹ 56440.00</td>

            <td>
                04
            </td>

            <td>₹ 56440.00</td>

           
        </tr>
<tr class="fw-bold bg-light">
    <th colspan="3" class="text-start fs-5 pt-5"><h3>Total</h3></th>
    <th class="text-end fs-5 mt-4 pt-4"><h4>₹ 1,40,051</h4></th>
</tr>
    
</tbody>

</table>
</div>
</div>
</section>-->

<!-- Payment -->

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-lg-6">
                
                <div class="card shadow-sm border-0 p-4 rounded-4">
                    
                    <h5 class="mb-4 fw-bold">Select Payment Method</h5>

                    <!-- UPI -->
                    <div class="form-check payment-option mb-3">
                        <input class="form-check-input" 
                               type="radio" 
                               name="payment_method" 
                               id="upi" 
                               value="upi">
                        <label class="form-check-label ms-2" for="upi">
                            <h5>UPI</h5>
                        </label>
                    </div>

                    <!-- Card -->
                    <div class="form-check payment-option mb-3">
                        <input class="form-check-input" 
                               type="radio" 
                               name="payment_method" 
                               id="card" 
                               value="card" 
                               checked>
                        <label class="form-check-label ms-2" for="card">
                            <h5>Credit / Debit Card</h5>
                        </label>
                    </div>

                    <!-- COD -->
                    <div class="form-check payment-option">
                        <input class="form-check-input" 
                               type="radio" 
                               name="payment_method" 
                               id="cod" 
                               value="cod">
                        <label class="form-check-label ms-2" for="cod">
                            <h5>Cash on Delivery</h5>
                        </label>
                    </div>

                    <hr class="my-4">

                    <div class="text-end">
                        <a class="btn theme-orange-btn text-light rounded-pill px-4 px-3 py-2 px-3 py-2 px-3 py-2">
                            Place Order <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script> 
    
</script>

@endsection