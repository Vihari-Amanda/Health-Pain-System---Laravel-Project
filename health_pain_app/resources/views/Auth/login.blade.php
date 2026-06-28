@extends('layouts.app')

@section('title','Login')

@section('content')

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container min-vh-100 d-flex justify-content-center align-items-start pt-3">
    <div class="row shadow-lg rounded-4 overflow-hidden w-100 mt-4 animate__animated animate__fadeIn"
         style="max-width: 900px; background: #ffffff;">

        <!-- Left Form -->
        <div class="col-md-6 col-12 p-5 bg-light">
            <h2 class="fw-bold text-primary mb-2">Welcome Back 👋</h2>
            <p class="text-muted mb-4">Login to continue tracking your health</p>

            <form method="POST" action="/login">
                @csrf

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
                           placeholder="Enter your password" required>
                </div>

                <!-- Forgot -->
                <div class="text-end mb-4">
                    <a href="#" class="small text-decoration-none text-secondary">
                        Forgot password?
                    </a>
                </div>

                <!-- Button -->
                <button type="submit"
                        class="btn w-100 rounded-pill py-2 fw-bold text-white"
                        style="background: linear-gradient(90deg,#43cea2,#185a9d);">
                    Login
                </button>

                <!-- Register -->
                <p class="text-center mt-3 small">
                    Don’t have an account?
                    <a href="{{ route('register') }}"
                       class="fw-semibold text-primary text-decoration-none">
                        Register here
                    </a>
                </p>
            </form>
        </div>

        <!-- Right Image -->
        <div class="col-md-6 d-none d-md-block p-0 animate__animated animate__fadeIn">
            <div class="h-100"
                 style="
                 background: url('/images/login.jpg') center/cover no-repeat;
                 min-height: 500px;">
            </div>
        </div>

    </div>
</div>

@endsection
