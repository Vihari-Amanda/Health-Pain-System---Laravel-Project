<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title','Pain Up')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="
    background: linear-gradient(rgba(227, 227, 227, 0.4), rgba(115, 113, 113, 0.4)),
    url('images/bg.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg shadow py-2"
     style="background: linear-gradient(90deg,#43cea2,#185a9d)">
    <div class="container-fluid px-4">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center text-dark fw-semibold fs-5" href="/">
            <img src="{{ asset('images/telemedicine.png') }}" alt="Logo" width="40" height="40" class="me-2">
            Pain Up Tracker
        </a>

        <!-- Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-3">

                <!-- About -->
                <li class="nav-item">
                    <a href="{{ route('about') }}"
                       class="nav-link text-dark fw-semibold d-flex align-items-center gap-1 fs-5">
                        <i class="fa-solid fa-circle-info"></i>
                        About Us
                    </a>
                </li>

                <!-- Register -->
                <li class="nav-item">
                    <a href="{{ route('register') }}"
                       class="nav-link text-dark fw-semibold d-flex align-items-center gap-1 fs-5">
                        <i class="fa-solid fa-user-plus"></i>
                        Register
                    </a>
                </li>

                <!-- Login -->
                <li class="nav-item">
                    <a href="{{ route('login') }}"
                       class="nav-link text-dark fw-semibold d-flex align-items-center gap-1 fs-5">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        Login
                    </a>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="nav-link text-dark fw-semibold d-flex align-items-center gap-1 border-0 bg-transparent p-0 fs-5">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="py-5">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="text-dark fw-bold text-center py-2 position-fixed bottom-0 w-100 shadow fs-5"
        style="background: linear-gradient(90deg,#43cea2,#185a9d)">
    &copy; 2026 Pain & Health Tracker. All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>