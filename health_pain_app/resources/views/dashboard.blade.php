@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<!-- Include Animate.css & AOS CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">


<!-- HERO SECTION -->
<div class="container-fluid px-5 pb-3" style="background: #ffffff90; max-width:fit-content; margin: 1 auto;">
    <div class="row align-items-center">

        <!-- LEFT CONTENT -->
        <div class="col-md-6" id="heroText">
            <h1 class="fw-bold text-primary mb-5 fs-large animate__animated" 
                style="background: linear-gradient(90deg,#38a985,#185a9d);
                       -webkit-background-clip: text;
                       -webkit-text-fill-color: transparent;">
                Pain-Up Tracker 
            </h1>

            <h4 class="fw-bold text-primary mb-5 animate__animated" 
                style="background: linear-gradient(90deg,#38a985,#185a9d);
                       -webkit-background-clip: text;
                       -webkit-text-fill-color: transparent;">
                Track Pain. Improve Health. Live Better.
            </h4>

            <p class="text-dark mb-4 animate__animated">
                Take control of your well-being with our smart health companion. Easily monitor your daily pain levels, track important health habits, and visualize your progress through clear, interactive insights. By recording symptoms, routines, and lifestyle patterns in one place, you can better understand your health journey and make informed decisions every day. With reminders, trend reports, and simple tracking tools, staying consistent and proactive about your health has never been easier.
            </p>
        </div>

        <!-- RIGHT IMAGE -->
<div class="col-md-6 text-center" style="height:450px; overflow:hidden;">
    <img id="heroImage" 
         src="{{ asset('images/telemedicine.png') }}" 
         class="img-fluid rounded animate__animated"
         style="max-height:450px; width:auto;">
</div>


    </div>
</div>

<!-- Hero Image & Text Animation JS -->
<script>
    const images = [
        "{{ asset('images/telemedicine.png') }}",
        "{{ asset('images/rest.png') }}",
        "{{ asset('images/tea.png') }}"
    ];

    let currentIndex = 0;
    const heroImage = document.getElementById('heroImage');
    const heroText = document.getElementById('heroText');

    setInterval(() => {
        // Animate text & image out
        heroText.querySelectorAll('.animate__animated').forEach(el => {
            el.classList.remove('animate__slideInRight');
            el.classList.add('animate__slideOutLeft');
        });
        heroImage.classList.remove('animate__slideInRight');
        heroImage.classList.add('animate__slideOutLeft');
        heroImage.style.opacity = 0;

        setTimeout(() => {
            // Change image
            currentIndex = (currentIndex + 1) % images.length;
            heroImage.src = images[currentIndex];

            // Animate text & image in
            heroText.querySelectorAll('.animate__animated').forEach(el => {
                el.classList.remove('animate__slideOutLeft');
                el.classList.add('animate__slideInRight');
            });
            heroImage.classList.remove('animate__slideOutLeft');
            heroImage.classList.add('animate__slideInRight');
            heroImage.style.opacity = 1;

        }, 500); // fade out duration

    }, 4000); // change every 4 seconds
</script>



<!-- WHY CHOOSE PLATFORM -->
<div class="container-fluid my-5">
    <h3 class="text-center fw-bold text-primary mb-6 animate__animated animate__fadeIn">
        Why Choose Our Platform?
    </h3>

    <div class="row g-4">

        <!-- PAIN -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 text-center shadow-sm border-0" style="background: #ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-user-injured fa-3x text-danger mb-3"></i>
                    <h5 class="fw-bold">Daily Pain Tracking</h5>
                    <p class="text-muted">
                        Log your pain levels daily and identify patterns over time.
                    </p>
                </div>
            </div>
        </div>

        <!-- HEALTH -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 text-center shadow-sm border-0" style="background: #ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-heart fa-3x text-success mb-3"></i>
                    <h5 class="fw-bold">Health Monitoring</h5>
                    <p class="text-muted">
                        Track sleep, exercise, mood, and daily health habits.
                    </p>
                </div>
            </div>
        </div>

        <!-- PROGRESS -->
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
            <div class="card h-100 text-center shadow-sm border-0" style="background: #ffffff80;">
                <div class="card-body">
                    <i class="fa-solid fa-chart-line fa-3x text-primary mb-3"></i>
                    <h5 class="fw-bold">Progress Visualization</h5>
                    <p class="text-muted">
                        See your improvement through charts and summaries.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Include AOS JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    easing: 'ease-in-out',
    once: true,
  });
</script>

<!-- Hero Image & Text Animation JS -->
<script>
    const images = [
        "{{ asset('images/telemedicine.png') }}",
        "{{ asset('images/rest.png') }}",
        "{{ asset('images/tea.png') }}"
    ];

    let currentIndex = 0;
    const heroImage = document.getElementById('heroImage');
    const heroText = document.getElementById('heroText');

    setInterval(() => {
        // Fade out image
        heroImage.style.opacity = 0;
        // Animate left text
        heroText.classList.remove('animate__fadeInLeft');
        heroText.classList.add('animate__fadeOutLeft');

        setTimeout(() => {
            // Change image
            currentIndex = (currentIndex + 1) % images.length;
            heroImage.src = images[currentIndex];
            heroImage.style.opacity = 1;

            // Animate left text in
            heroText.classList.remove('animate__fadeOutLeft');
            heroText.classList.add('animate__fadeInLeft');

        }, 500); // match fade out time

    }, 4000); // every 4 seconds
</script>

@endsection
