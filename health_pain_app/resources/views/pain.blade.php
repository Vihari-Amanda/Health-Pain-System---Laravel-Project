@extends('layouts.app')

@section('title','Add Pain')

@section('content')

<!-- Include Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10 col-sm-12">

            <!-- Styled Form Card with fade-in -->
            <div class="card shadow-lg position-relative overflow-hidden animate__animated animate__fadeIn" style="
                border-radius: 1rem;
                background: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('{{ asset('images/pain-bg.png') }}') center/cover no-repeat;
                min-height: 650px;
            ">
                <!-- Overlay blur -->
                <div style="
                    position: absolute;
                    top:0; left:0; right:0; bottom:0;
                    backdrop-filter: blur(10px);
                    z-index:1;
                "></div>

                <!-- Form Content -->
                <div class="position-relative p-4 p-md-5 text-white" style="z-index:2;">
                    <h3 class="mb-4 text-center fw-bold" style="text-shadow: 0 0 10px rgba(0,0,0,0.7);">
                        Add Pain
                    </h3>

                    <form method="POST" action="{{ route('pains.store') }}">
                        @csrf

                        <!-- Pain Location -->
                        <div class="mb-3">
                            <label class="form-label fs-5">Pain Location</label>
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="location" class="form-control" placeholder="Back, Neck, Head..." required>
                            </div>
                        </div>

                        <!-- Pain Level -->
                        <div class="mb-3">
                            <label class="form-label fs-5">Pain Level (1–10)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white"><i class="bi bi-speedometer2"></i></span>
                                <input type="number" name="level" class="form-control" min="1" max="10" placeholder="Enter level (1–10)" required>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label class="form-label fs-5">Notes</label>
                            <div class="input-group">
                                <span class="input-group-text bg-danger text-white"><i class="bi bi-journal-text"></i></span>
                                <textarea name="notes" class="form-control" rows="3" placeholder="Describe cause or notes"></textarea>
                            </div>
                        </div>

                        <!-- Date -->
                        <div class="mb-3">
                            <label class="form-label fs-5">Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-danger w-100 fw-bold shadow" style="
                            font-size: 1.1rem;
                            transition: transform 0.2s, box-shadow 0.2s;
                        " onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.4)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='';">
                            Save Pain
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection
