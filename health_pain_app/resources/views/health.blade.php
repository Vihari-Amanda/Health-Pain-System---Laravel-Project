@extends('layouts.app')

@section('title','Health Tracker')

@section('content')

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container my-3">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <!-- Advanced Card with fade-in -->
            <div class="card shadow-lg position-relative overflow-hidden animate__animated animate__fadeIn" style="
                border-radius: 1rem;
                background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('{{ asset('images/health-bg.png') }}') center/cover no-repeat;
                min-height: 700px;
            ">
                <!-- Overlay blur effect -->
                <div style="
                    position: absolute;
                    top:0; left:0; right:0; bottom:0;
                    backdrop-filter: blur(10px);
                    z-index:1;
                "></div>

                <!-- Card Content -->
                <div class="position-relative p-4 p-md-5 text-white" style="z-index:2;">
                    <h3 class="mb-4 text-center fw-bold" style="text-shadow: 0 0 10px rgba(0,0,0,0.7);">
                        Track Your Health Daily
                    </h3>
                    <p class="text-center fs-5 text-light mb-5" style="text-shadow: 0 0 5px rgba(0,0,0,0.5);">
                        Record workouts, meals, water intake & sleep to improve your wellness.
                    </p>

                    <form method="POST" action="{{ route('healths.store') }}">
                        @csrf

                        <!-- Date -->
                        <div class="mb-3">
                            <label for="date" class="form-label fs-5">Date</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-calendar2-date"></i></span>
                                <input type="date" class="form-control" id="date" name="date" required>
                            </div>
                        </div>

                        <!-- Workout -->
                        <div class="mb-3">
                            <label for="workout" class="form-label fs-5">Workout</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-heart-pulse"></i></span>
                                <input type="text" class="form-control" id="workout" name="workout" placeholder="Running, Gym, Yoga..." required>
                            </div>
                        </div>

                        <!-- Water Intake -->
                        <div class="mb-3">
                            <label for="water" class="form-label fs-5">Water Intake (Liters)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-droplet"></i></span>
                                <input type="number" class="form-control" id="water" name="water" step="0.1" placeholder="Ex: 2.0" required>
                            </div>
                        </div>

                        <!-- Meals -->
                        <div class="mb-3">
                            <label for="meals" class="form-label fs-5">Meals</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-egg-fried"></i></span>
                                <textarea class="form-control" id="meals" name="meals" rows="3" placeholder="Breakfast, Lunch, Dinner..." required></textarea>
                            </div>
                        </div>

                        <!-- Sleep -->
                        <div class="mb-3">
                            <label for="sleep" class="form-label fs-5">Sleep Hours</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-moon"></i></span>
                                <input type="number" class="form-control" id="sleep" name="sleep" placeholder="Ex: 7" min="0" max="24" required>
                            </div>
                        </div>

                        <!-- Pain Level -->
                        <div class="mb-3">
                            <label for="pain_level" class="form-label fs-5">Pain Level (0-10)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-success text-white"><i class="bi bi-activity"></i></span>
                                <input type="number" class="form-control" id="pain_level" name="pain_level" placeholder="Ex: 3" min="0" max="10" required>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-success w-100 fw-bold shadow" style="
                            font-size: 1.1rem;
                            transition: transform 0.2s, box-shadow 0.2s;
                        " onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='';">
                            Save Health Record
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
