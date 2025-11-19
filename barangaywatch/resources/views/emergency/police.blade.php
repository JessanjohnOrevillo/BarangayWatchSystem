@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-700 via-blue-700 to-cyan-600 text-white font-poppins px-6">
    <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-3xl shadow-2xl p-10 max-w-2xl text-center border border-white/20">
        <i class="fa-solid fa-shield-halved text-7xl mb-5 text-yellow-300"></i>
        <h1 class="text-4xl font-extrabold mb-4">Police Assistance Information</h1>
        <p class="text-lg mb-8 text-gray-200">
            Contact your local police stations for help, reports, or emergencies.
        </p>

        <div class="space-y-6 text-left bg-white bg-opacity-10 rounded-2xl p-6 border border-white/20">
            <div>
                <h3 class="text-2xl font-bold text-yellow-300">Bohol Provincial Police Office</h3>
                <p class="text-gray-200">📍 Camp Dagohoy, Tagbilaran City</p>
                <p class="text-gray-200">📞 Hotline: (038) 411-2063</p>
                <p class="text-gray-200">📧 Email: bpptagbohol@gmail.com</p>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-yellow-300">Trinidad Municipal Police Station</h3>
                <p class="text-gray-200">📍 Poblacion, Trinidad, Bohol</p>
                <p class="text-gray-200">📞 Hotline: 0998-967-4255</p>
                <p class="text-gray-200">🕓 Open 24 Hours</p>
            </div>
        </div>

        <a href="{{ url('/') }}"
           class="inline-block mt-10 px-8 py-3 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-full font-semibold text-white shadow-lg hover:scale-105 transition">
            ← Back to Home
        </a>
    </div>
</div>
@endsection
