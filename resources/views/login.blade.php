@extends('layouts.main')

@push('title')
<title>Login</title>
@endpush

@section('content')
<div class="container-fluid bg-light p-5 mt-5">
    <h1 class="text-center text-secondary">
        <i class="fa-solid fa-user"></i> User Login
    </h1>
</div>

<section>
    <div class="container">
        <div class="row">
            <div class="col-lg-10 vh-99">
                <div class="row">
                    
                    <!-- Image Section -->
                    <div class="col-lg-6">
                        <img src="{{ asset('assets/images/review/Register3.jpg') }}"
                             class="rounded-3 img-fluid" alt="Login Image">
                    </div>

                    <!-- Login Form -->
                    <div class="col-lg-6 d-flex justify-content-end align-items-start pt-5">
                        <div class="w-100">
                            <form id="loginForm">
                                @csrf

                                <!-- Phone Input -->
                                <div class="mb-3">
                                    <label class="form-label">
                                        <h4>Please enter your mobile number</h4>
                                    </label>
                                    <input type="tel"
                                           id="phone"
                                           class="form-control form-control-lg"
                                           placeholder="+91"
                                           required>
                                </div>

                                <!-- OTP Section -->
                                <div id="otp-section" class="mb-3 d-none">
                                    <label class="form-label">Enter OTP</label>
                                    <input type="text"
                                           id="otp"
                                           class="form-control form-control-lg"
                                           placeholder="Enter OTP">
                                </div>

                                <!-- Error Message -->
                                <div id="loginError" class="text-danger mb-3"></div>

                                <!-- Submit Button -->
                                <button type="submit"
                                        class="btn theme-orange-btn text-light form-control form-control-lg">
                                    Login
                                </button>

                                <div class="text-center p-3">
                                    Don't have an account?
                                    <a href="{{ url('register') }}" class="text-decoration-none">
                                        Signup
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById('loginForm');
    const phoneInput = document.getElementById('phone');
    const otpInput = document.getElementById('otp');
    const otpSection = document.querySelector('#otp-section');
    const errorDiv = document.getElementById('loginError');

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const phone = phoneInput.value.trim();
        const otp = otpInput.value.trim();

        // Verify OTP
        if (!otpSection.classList.contains('d-none')) {
            fetch('{{ route("authentication.verify.otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone, otp })
            })
            .then(response => response.json())
            .then(data => {
                if (data.verified) {
                    window.location.href = data.dashboard_url;
                } else {
                    errorDiv.textContent = data.error || "Login failed.";
                }
            })
            .catch(() => {
                errorDiv.textContent = "Something went wrong.";
            });

        } else {
            // Request OTP
            fetch('{{ route("check.phone") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ phone })
            })
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    otpSection.classList.remove('d-none');
                    errorDiv.textContent = '';
                } else {
                    errorDiv.textContent = "Phone number not registered.";
                }
            })
            .catch(() => {
                errorDiv.textContent = "Network error occurred.";
            });
        }
    });
});
            </script>


                
            


    






@endsection