@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

<!-- HERO SECTION -->
<div class="container-fluid px-5 pb-3" style="background:#ffffff80; min-height:470px; overflow:hidden;">

    <div id="heroRow" class="row align-items-center animate__animated animate__slideInRight">

        <!-- LEFT CONTENT -->
        <div class="col-md-6">
            <h1 class="fw-bold text-primary mb-3" style="
                background: linear-gradient(90deg,#38a985,#185a9d);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;">
                Track Pain.<br>Improve Health.<br>Live Better.
            </h1>

            <p class="text-dark mb-5">
                Your smart health companion for tracking pain, building healthy habits, and seeing real progress — all in one simple dashboard.
            </p>

            <a href="{{ url('/pain') }}" class="btn btn-outline-primary me-2 px-4">
                Track Pain
            </a>
            <a href="{{ url('/health') }}" class="btn btn-outline-primary px-4">
                Track Health
            </a>
        </div>

        <!-- RIGHT IMAGE -->
        <div class="col-md-6 text-center" style="height:450px;">
            <img id="heroImage"
                 src="{{ asset('images/telemedicine.png') }}"
                 class="img-fluid rounded"
                 style="max-height:400px;">
        </div>

    </div>
</div>


<!-- WHY CHOOSE PLATFORM -->
<div class="container-fluid my-5">
    <h3 class="text-center fw-bold text-primary mb-6 animate__animated animate__fadeIn">
        Why Choose Our Platform? Then you can.. 
    </h3>

    <div class="row g-4">

        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 text-center shadow-sm border-0" style="background:#ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-user-injured fa-3x text-danger mb-3"></i>
                    <h5 class="fw-bold">Daily Pain Tracking</h5>
                    <p class="text-muted">Log your pain levels daily.</p>
                    <a href="{{ url('/pain') }}" class="btn btn-sm btn-danger">Add Pain</a>
                </div>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 text-center shadow-sm border-0" style="background:#ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-heart fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Health Monitoring</h5>
                    <p class="text-muted">Track sleep & habits.</p>
                    <a href="{{ url('/health') }}" class="btn btn-sm btn-success">Add Health</a>
                </div>
            </div>
        </div>

        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
            <div class="card h-100 text-center shadow-sm border-0" style="background:#ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-chart-line fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Progress</h5>
                    <p class="text-muted">View charts.</p>
                    <a href="{{ url('/progress') }}" class="btn btn-sm btn-primary">View Progress</a>
                </div>
            </div>
        </div>

    </div>
</div>


<!-- AOS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({ duration:1000, once:true });
</script>


<!-- FULL HERO SLIDE SCRIPT -->
<script>
const images = [
    "{{ asset('images/telemedicine.png') }}",
    "{{ asset('images/tea.png') }}",
    "{{ asset('images/rest.png') }}"
];

let currentIndex = 0;
const heroImage = document.getElementById('heroImage');
const heroRow = document.getElementById('heroRow');

setInterval(() => {

    // slide whole hero left
    heroRow.classList.remove('animate__slideInRight');
    heroRow.classList.add('animate__slideOutLeft');

    setTimeout(() => {

        // change image
        currentIndex = (currentIndex + 1) % images.length;
        heroImage.src = images[currentIndex];

        // slide whole hero from right
        heroRow.classList.remove('animate__slideOutLeft');
        heroRow.classList.add('animate__slideInRight');

    }, 800);

}, 5000);
</script>

@endsection
