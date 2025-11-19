@extends('layouts.app')

@section('content')
<div class="relative w-full min-h-screen text-white font-poppins">

    <!-- Background image -->
    <div
        class="absolute inset-0 bg-center bg-cover"
        style="background-image: url('{{ asset('images/watchImg.jpg') }}');"
    ></div>

    <!-- Purple overlay -->
    <div class="absolute inset-0 bg-purple-900/40"></div>

    <!-- Top Navbar -->
    <nav class="absolute top-0 left-0 w-full flex justify-between items-center px-10 py-5 z-20">
        <!-- Left: System Title -->
        <h1 class="text-2xl md:text-3xl font-extrabold tracking-wide hover:text-purple-200 transition duration-300">
            Barangay Watch Systems
        </h1>

        <!-- Right: Auth Buttons -->
        <div class="flex items-center gap-4">
            <a href="{{ route('login') }}"
               class="px-5 py-2.5 bg-white/10 border border-white/30 rounded-xl font-semibold text-white hover:bg-white hover:text-purple-900 shadow-md transition duration-300">
                Login
            </a>
            <a href="{{ route('register') }}"
               class="px-5 py-2.5 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl font-semibold text-white hover:opacity-90 shadow-md transition duration-300">
                Register
            </a>
        </div>
    </nav>

    <!-- Centered Welcome Text -->
    <div class="relative z-10 flex flex-col justify-center items-center min-h-screen px-6 text-center">
        <h1 class="text-6xl md:text-8xl font-extrabold drop-shadow-[0_4px_8px_rgba(0,0,0,0.8)]">
            Barangay Watch
        </h1>
        <p class="mt-6 max-w-3xl text-lg md:text-2xl font-semibold text-gray-200 drop-shadow-[0_2px_4px_rgba(0,0,0,0.6)]">
            A community platform that helps residents report incidents, post announcements,
            and stay informed about barangay updates.
        </p>

        <!-- Call-to-action button -->
        <a href="{{ route('login') }}"
           class="mt-10 px-8 py-3 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full text-lg font-bold shadow-lg hover:scale-105 hover:shadow-xl transition duration-300">
            Get Started
        </a>

        <!-- Emergency Icons Section -->
        <div class="mt-16 flex flex-wrap justify-center gap-12">
            <!-- Hospital -->
            <a href="{{ route('hospital.info') }}"
               class="flex flex-col items-center bg-white/10 hover:bg-white/20 rounded-2xl p-8 transition shadow-lg w-40">
                <i class="fa-solid fa-hospital text-6xl mb-3"></i>
                <span class="text-xl font-semibold">Hospital</span>
            </a>

            <!-- Police -->
            <a href="{{ route('police.info') }}"
               class="flex flex-col items-center bg-white/10 hover:bg-white/20 rounded-2xl p-8 transition shadow-lg w-40">
                <i class="fa-solid fa-shield-halved text-6xl mb-3"></i>
                <span class="text-xl font-semibold">Police</span>
            </a>
        </div>
    </div>
</div>
@endsection
