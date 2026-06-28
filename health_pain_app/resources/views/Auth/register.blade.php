@extends('layouts.app')

@section('title','Register')

@section('content')

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container min-vh-100 d-flex justify-content-center align-items-start pt-3">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100 animate__animated animate__fadeIn"
         style="max-width: 900px; background: #ffffff;">

        <!-- Left Image -->
        <div class="col-md-6 d-none d-md-block p-0">
            <div class="h-100"
                 style="
                 background: url('/images/register.jpg') center/cover no-repeat;
                 min-height: 520px;">
            </div>
        </div>

        <!-- Right Form -->
        <div class="col-md-6 col-12 p-5 bg-light">
            <h2 class="fw-bold text-primary mb-2">Create Account</h2>
            <p class="text-muted mb-4">Join with us and track your health easily</p>

            <form method="POST" action="/register">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name"
                           class="form-control rounded-pill px-4 py-2"
                           placeholder="Enter your full name" required>
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email"
                           class="form-control rounded-pill px-4 py-2"
                           placeholder="Enter your email" required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password"
                           class="form-control rounded-pill px-4 py-2"
                           placeholder="Create a strong password" required>
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control rounded-pill px-4 py-2"
                           placeholder="Re-enter password" required>
                </div>

                <!-- Terms -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="terms" required>
                    <label class="form-check-label small" for="terms">
                        I agree to the <a href="#" class="text-decoration-none">Terms</a> &
                        <a href="#" class="text-decoration-none">Privacy Policy</a>
                    </label>
                </div>

                <!-- Button -->
                <button type="submit"
                        class="btn w-100 rounded-pill py-2 fw-bold text-white"
                        style="background: linear-gradient(90deg,#43cea2,#185a9d);">
                    Register
                </button>

                <!-- Login -->
                <p class="text-center mt-3 small">
                    Already have an account?
                    <a href="{{ route('login') }}" class="fw-semibold text-primary text-decoration-none">
                        Log in
                    </a>
                </p>

            </form>
        </div>
    </div>
</div>

@endsection
