@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700 text-white font-poppins px-6">
    <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-3xl shadow-2xl p-10 max-w-2xl text-center border border-white/20">
        <i class="fa-solid fa-hospital text-7xl mb-5 text-red-300"></i>
        <h1 class="text-4xl font-extrabold mb-4">Nearby Hospital Information</h1>
        <p class="text-lg mb-8 text-gray-200">
            In case of medical emergencies, you can contact or visit the following hospitals.
        </p>

        <div class="space-y-6 text-left bg-white bg-opacity-10 rounded-2xl p-6 border border-white/20">
            <div>
                <h3 class="text-2xl font-bold text-red-300">Bohol Provincial Hospital</h3>
                <p class="text-gray-200">📍 Tagbilaran City, Bohol</p>
                <p class="text-gray-200">📞 Hotline: (038) 411-0135</p>
                <p class="text-gray-200">🕓 Open 24 Hours</p>
            </div>
            <div>
                <h3 class="text-2xl font-bold text-red-300">Trinidad Municipal Hospital</h3>
                <p class="text-gray-200">📍 Poblacion, Trinidad, Bohol</p>
                <p class="text-gray-200">📞 Hotline: (038) 527-1000</p>
                <p class="text-gray-200">🕓 Open 24 Hours</p>
            </div>
        </div>

        <a href="{{ url('/') }}"
           class="inline-block mt-10 px-8 py-3 bg-gradient-to-r from-cyan-400 to-blue-600 rounded-full font-semibold text-white shadow-lg hover:scale-105 transition">
            ← Back to Home
        </a>
    </div>
</div>
@endsection
