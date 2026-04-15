@extends('layouts.main')

@push('title')
<title>Checkout</title>
@endpush

@php
            $user = auth()->user();
            $billing = null;
            if($user && $user->is_login){
            $billing = \App\Models\Billing::where('user_id', $user->getKey())->first();
            }

@endphp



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

        <div class="col-lg-1 mb-5">
        <a href="{{url('cart-list/product')}}" class="btn theme-orange-btn text-white"><i class="fa-solid fa-arrow-left"></i>&nbsp; Back</a>
         </div> 
            <h2>Billing Details</h2>
        <div class="col-lg-12">
            <form id="billingForm">
                <div class="row my-3">

               
                

                <div class="col-lg-12 mb-3">
                <input type="tel" class="form-control " id="phone" name="phone" maxlength="10" placeholder="Enter Your Phone number" value="{{ ($user && $user->is_login) ? $user->phone : '' }}"
                @if ($user && $user->is_login)

                readonly

                @endif
                >
                </div>  

                

             {{-- Country --}}
                @php $selectedCountry = $billing?->country ?? ''; @endphp
                <select class="form-select form-control" name="country"
                    @if($user && $user->is_login) disabled @endif>
                    <option value="">Select your Country</option>
                    <option value="1" {{ $selectedCountry == '1' ? 'selected' : '' }}>India</option>
                    <option value="2" {{ $selectedCountry == '2' ? 'selected' : '' }}>Australia</option>
                    <option value="3" {{ $selectedCountry == '3' ? 'selected' : '' }}>Canada</option>
                    <option value="4" {{ $selectedCountry == '4' ? 'selected' : '' }}>USA</option>
                    <option value="5" {{ $selectedCountry == '5' ? 'selected' : '' }}>Switzerland</option>
                    <option value="6" {{ $selectedCountry == '6' ? 'selected' : '' }}>China</option>
                </select>

                <div class="col-lg-6 mb-3 mt-4">
                <input type="text" name="fullname" class="form-control" placeholder="Full Name"
                value="{{ $billing?->fullname }}"
                
                 @if ($user && $user->is_login)

                readonly

                @endif
                >
                </div>
                

                <div class="col-lg-6 mb-3 mt-4">
                <input type="email" name="email" class="form-control" placeholder="Your Email"
                
                 value="{{ $billing?->email }}"
                
                 @if ($user && $user->is_login)

                readonly

                @endif
                >
                </div>  

                <div class="col-lg-6 mb-3 mt-4">
                <input type="text" name="pincode" class="form-control" placeholder="Pin Code"
                 value="{{ $billing?-> pincode }}"
                
                 @if ($user && $user->is_login)

                readonly

                @endif
                >
                </div>

                <div class="col-lg-6 mb-3 mt-4">
                <input type="text" name="landmark" class="form-control" placeholder="Landmark"
                 value="{{ $billing?-> landmark }}"
                
                 @if ($user && $user->is_login)

                readonly

                @endif
                >
                </div>


                @php $selectedCity = $billing?->city ?? ''; @endphp
                <select class="form-select form-control" name="city"
                    @if($user && $user->is_login) disabled @endif>
                    <option value="">Select your City</option>
                    <option value="1" {{ $selectedCity == '1' ? 'selected' : '' }}>Mumbai</option>
                    <option value="2" {{ $selectedCity == '2' ? 'selected' : '' }}>Kolkata</option>
                    <option value="3" {{ $selectedCity == '3' ? 'selected' : '' }}>Sydney</option>
                    <option value="4" {{ $selectedCity == '4' ? 'selected' : '' }}>Toronto</option>
                    <option value="5" {{ $selectedCity == '5' ? 'selected' : '' }}>Los Angeles</option>
                    <option value="6" {{ $selectedCity == '6' ? 'selected' : '' }}>Zurich</option>
                    <option value="7" {{ $selectedCity == '7' ? 'selected' : '' }}>Chongqing</option>
                </select>
            
                </div>

                @php $selectedState = $billing?->state ?? ''; @endphp
            <select class="form-select form-control" name="state"
                @if($user && $user->is_login) disabled @endif>
                <option value="">Select your State</option>
                <option value="1" {{ $selectedState == '1' ? 'selected' : '' }}>Assam</option>
                <option value="2" {{ $selectedState == '2' ? 'selected' : '' }}>Jharkhand</option>
                <option value="3" {{ $selectedState == '3' ? 'selected' : '' }}>Victoria</option>
                <option value="4" {{ $selectedState == '4' ? 'selected' : '' }}>Washington</option>
                <option value="5" {{ $selectedState == '5' ? 'selected' : '' }}>Telangana</option>
                <option value="6" {{ $selectedState == '6' ? 'selected' : '' }}>Switzerland</option>
                <option value="7" {{ $selectedState == '7' ? 'selected' : '' }}>Tibet</option>
            </select>

                <div class="col-lg-12 mb-3 mt-4">
                    <textarea class="form-control" name="address" placeholder="Your Address" rows="4"
                    
                    @if ($user && $user->is_login)

                    readonly

                    @endif
                    >

                   {{ $billing?->address }}
                
                   
                    </textarea>
                </div> 

                <div class="col-lg-12 mt-5"></div>
                

               @if(!($user && $user->is_login))
                        <div class="col-lg-12 mb-3 text-end">
                            <button class="btn theme-green-btn btn-lg text-white" type="submit">
                                Submit
                            </button>
                        </div>
                        @endif

                        {{-- Place Order button for Logged in users --}}
                        @if($user && $user->is_login)
                        <div class="col-lg-12 mb-4 text-end mt-6">
                            <a href="#" class="btn theme-orange-btn btn-lg text-white rounded-pill px-4 py-2">
                                Place Order <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                        @endif

                    </div>

                </form>
                </div>

                    <!-- OTP Model -->

                    <div class="modal fade" id="otpModel" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Enter OTP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="text" 
                       id="otp" 
                       name="otp"
                       maxlength="6" 
                       class="form-control" 
                       placeholder="Enter 6-digit OTP">
            </div>

            <div class="modal-footer">
                <button type="button" 
                        class="btn theme-green-btn"
                        onclick="verifyOtp()">
                    Verify OTP
                </button>
            </div>

        </div>
    </div>
</div>

     

                <!--<div class="col-lg-12 mb-3 mt-4">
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
</div> -->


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

  {{-- Guest section --}}
{{-- Payment Section - show for ALL users --}}
<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm border-0 p-4 rounded-4">
                    <h5 class="mb-4 fw-bold">Select Payment Method</h5>

                    <div class="form-check payment-option mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="upi" value="upi">
                        <label class="form-check-label ms-2" for="upi"><h5>UPI</h5></label>
                    </div>

                    <div class="form-check payment-option mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" id="card" value="card" checked>
                        <label class="form-check-label ms-2" for="card"><h5>Credit / Debit Card</h5></label>
                    </div>

                    <div class="form-check payment-option">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod">
                        <label class="form-check-label ms-2" for="cod"><h5>Cash on Delivery</h5></label>
                    </div>

                    <hr class="my-4">

                    <div class="text-end">
                        <button type="button"
                                class="btn theme-orange-btn text-light rounded-pill px-4 py-2"
                                onclick="placeOrder()">
                            Place Order <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

{{-- Only load billing form JS for guest users --}}
@if(!($user && $user->is_login))
document.getElementById('billingForm').addEventListener('submit', function(e){
    e.preventDefault();

    const formData = new FormData(this);
    const plainForm = Object.fromEntries(formData.entries());
    const phone = document.getElementById('phone').value;

    if(phone.length !== 10){
        alert('Please enter a valid 10-digit phone number!');
        return;
    }

    fetch('{{ route("submit.phone.billing") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(plainForm)
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            alert(data.message);
            setTimeout(function(){
                var modal = new bootstrap.Modal(document.getElementById('otpModel'));
                modal.show();
            }, 300);
        } else if(data.error === 'phone_exists'){
            alert('This phone number is already registered!');
        } else {
            alert(data.message || 'Something went wrong. Try again.');
        }
    })
    .catch(function(err){
        console.error('Error:', err);
        alert('Network error occurred. Please try again.');
    });
});

function verifyOtp(){
    const phone = document.getElementById('phone').value;
    const otp   = document.getElementById('otp').value;

    if(otp.length < 4){
        alert('Please enter a valid OTP!');
        return;
    }

    fetch('{{ route("verify.otp") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ phone: phone, otp: otp })
    })
    .then(response => response.json())
    .then(data => {
        if(data.verified){
            var myModal = bootstrap.Modal.getInstance(document.getElementById('otpModel'));
            if(myModal){ myModal.hide(); }
            document.getElementById('phone').disabled = true;
            alert('User Verified! Billing saved successfully.');
            setTimeout(function(){ location.reload(); }, 1000);
        } else {
            alert(data.message || 'Invalid OTP. Please try again.');
        }
    })
    .catch(function(error){
        console.error('verifyOtp Error:', error);
        alert('Something went wrong. Please try again.');
    });
}
@endif

{{-- placeOrder loads for ALL users - logged in and guest --}}
function placeOrder(){
    const cart = JSON.parse(localStorage.getItem('cart')) || [];

    if(cart.length === 0){
        alert('Your cart is empty!');
        return;
    }

    const paymentMode = document.querySelector('input[name="payment_method"]:checked')?.value;

    if(!paymentMode){
        alert('Please select a payment method!');
        return;
    }

    fetch('{{ route("place.order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            cart         : cart,
            payment_mode : paymentMode
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log('placeOrder response:', data);
        if(data.success){
            alert('Order placed successfully!');
            setTimeout(function(){
                localStorage.removeItem('cart');
                window.location.href = '{{ url("/") }}';
            }, 1000);
        } else {
            alert(data.message || 'Failed to place order.');
        }
    })
    .catch(function(error){
        console.error('placeOrder Error:', error);
        alert('Something went wrong. Please try again.');
    });
}

</script>

@endsection