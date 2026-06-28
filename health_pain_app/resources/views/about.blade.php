@extends('layouts.app')

@section('title','About Us')

@section('content')

<!-- HERO SECTION -->
<section class="py-5 text-white"
         style="background:
         linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55));">
    <div class="container text-center">
        <h1 class="fw-bold display-5">About Us</h1>
        <p class="fs-5 mt-2">Pain Up Tracker – Your Health Companion</p>
    </div>
</section>

<!-- COMPANY ABOUT -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Image -->
            <div class="col-md-6">
                <img src="{{ asset('images/About1.png') }}"
                     class="img-fluid rounded-4 shadow-lg hover-zoom">
            </div>

            <!-- Content -->
            <div class="col-md-6">
                <h6 class="text-success fw-semibold">ABOUT THE APP</h6>
                <h2 class="fw-bold mb-3">
                    Your simple companion to track health and pain
                </h2>

                <p class="text-muted mb-4">
                    Pain Up Tracker is designed for anyone who wants to understand their body better. 
                    Track pain levels, daily wellness, and small health changes effortlessly.
                </p>

                <ul class="list-unstyled text-muted">
                    <li class="mb-3">
                        <i class="fa-solid fa-check text-success me-2"></i>
                        Easy pain & health tracking
                    </li>
                    <li class="mb-3">
                        <i class="fa-solid fa-check text-success me-2"></i>
                        Clear insights for better decision-making
                    </li>
                    <li class="mb-3">
                        <i class="fa-solid fa-check text-success me-2"></i>
                        Secure and private data storage
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- MISSION / VISION -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Text -->
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">
                    Helping you understand your health daily
                </h2>

                <p class="text-muted mb-4">
                    Tracking your health doesn’t have to be complicated. Pain Up Tracker helps you see patterns, take small actions, and understand your body better.
                </p>

                <div class="mt-4">
                    <h5 class="fw-semibold mb-1">
                        <i class="fa-solid fa-bullseye text-success me-2"></i>
                        Mission
                    </h5>
                    <p class="text-muted mb-3">
                        Provide a simple, reliable platform for health tracking.
                    </p>

                    <h5 class="fw-semibold mb-1">
                        <i class="fa-solid fa-eye text-success me-2"></i>
                        Vision
                    </h5>
                    <p class="text-muted">
                        A world where everyone can manage their health better.
                    </p>
                </div>
            </div>

            <!-- Image -->
            <div class="col-md-6">
                <img src="{{ asset('images/About2.png') }}"
                     class="img-fluid rounded-4 shadow-lg hover-zoom">
            </div>

        </div>
    </div>
</section>

<!-- CONTACT INFORMATION -->
<section class="py-5" style="background: #f0f4f8;">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Contact Us</h2>
            <p class="text-muted">Reach out to us via any of the following ways.</p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- Phone Card -->
            <div class="col-md-4">
                <div style="background: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)); border-radius: 1rem; padding: 2.5rem; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer;"
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.4)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.2)';">
                    <!-- Icon Circle -->
                    <div class="icon-circle" style="width: 80px; height: 80px; margin: 0 auto 1rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-telephone-fill fs-2 text-white"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-white">Phone</h5>
                    <p class="text-white mb-0">+94 75 250 8537</p>
                </div>
            </div>

            <!-- Email Card -->
            <div class="col-md-4">
                <div style="background: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)); border-radius: 1rem; padding: 2.5rem; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer;"
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.4)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.2)';">
                    <!-- Icon Circle -->
                    <div class="icon-circle" style="width: 80px; height: 80px; margin: 0 auto 1rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-envelope-fill fs-2 text-white"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-white">Email</h5>
                    <p class="text-white mb-0">support@painuptracker.com</p>
                </div>
            </div>

            <!-- Address Card -->
            <div class="col-md-4">
                <div style="background: linear-gradient(rgba(0,0,0,0.55),rgba(0,0,0,0.55)); border-radius: 1rem; padding: 2.5rem; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.15); transition: all 0.3s ease; cursor: pointer;"
                     onmouseover="this.style.transform='translateY(-10px)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,0.2)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.4)';"
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.15)'; this.querySelector('.icon-circle').style.background='rgba(255,255,255,0.2)';">
                    <!-- Icon Circle -->
                    <div class="icon-circle" style="width: 80px; height: 80px; margin: 0 auto 1rem; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-geo-alt-fill fs-2 text-white"></i>
                    </div>
                    <h5 class="fw-semibold mb-2 text-white">Address</h5>
                    <p class="text-white mb-0">No:123, Wellness Street, Colombo, Sri Lanka</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection

@section('scripts')
<style>
/* Hover zoom effect for images */
.hover-zoom:hover {
    transform: scale(1.05);
    transition: all 0.5s ease;
}

/* Lift effect for cards */
.hover-lift:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}

/* Hover scale effect for contact cards */
.transition {
    transition: all 0.3s ease;
}
.hover-scale:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.1);
}
</style>
@endsection