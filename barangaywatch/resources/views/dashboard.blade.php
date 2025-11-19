@extends('layouts.app')

@section('content')
<!-- Blue background covering the full screen -->
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 flex justify-center px-6 pt-24 pb-16">

  <!-- Violet Panel (center box) -->
  <div class="w-full max-w-6xl rounded-3xl shadow-2xl text-white
              bg-gradient-to-r from-pink-600 to-purple-600
              p-10 md:p-16">

    <!-- Header -->
    <div class="text-center mb-12 md:mb-14">
      <h2 class="text-4xl md:text-5xl font-extrabold flex justify-center items-center">
        Admin Dashboard
      </h2>
      <p class="text-white text-opacity-80 mt-3 text-base md:text-lg">
        Manage residents, reports, announcements, and officials in one place.
      </p>
    </div>

    <!-- Four cards in one row (stack on small screens) -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-10">

      <!-- Residents -->
      <div class="bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-8
                  flex flex-col items-center text-center transition-transform hover:scale-105">
        <div class="w-24 h-24 rounded-full bg-white bg-opacity-20 border border-white border-opacity-20
                    flex items-center justify-center mb-6">
          <i class="fas fa-users fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Residents</h3>
        <p class="text-white text-opacity-80 text-sm mt-1 mb-6">Add, view, or manage residents.</p>
        <a href="{{ route('residents.index') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold
                  bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          Manage Residents
        </a>
      </div>

      <!-- Reports -->
      <div class="bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-8
                  flex flex-col items-center text-center transition-transform hover:scale-105">
        <div class="w-24 h-24 rounded-full bg-white bg-opacity-20 border border-white border-opacity-20
                    flex items-center justify-center mb-6">
          <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Reports</h3>
        <p class="text-white text-opacity-80 text-sm mt-1 mb-6">View, file, or handle incident reports.</p>
        <a href="{{ route('incidents.create') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold
                  bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          Manage Reports
        </a>
      </div>

      <!-- Announcements -->
      <div class="bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-8
                  flex flex-col items-center text-center transition-transform hover:scale-105">
        <div class="w-24 h-24 rounded-full bg-white bg-opacity-20 border border-white border-opacity-20
                    flex items-center justify-center mb-6">
          <i class="fas fa-bullhorn fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Announcements</h3>
        <p class="text-white text-opacity-80 text-sm mt-1 mb-6">Create and manage announcements.</p>
        <a href="{{ route('announcements.index') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold
                  bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          Manage Announcements
        </a>
      </div>

      <!-- Officials (NEW CARD) -->
      <div class="bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-8
                  flex flex-col items-center text-center transition-transform hover:scale-105">
        <div class="w-24 h-24 rounded-full bg-white bg-opacity-20 border border-white border-opacity-20
                    flex items-center justify-center mb-6">
          <i class="fas fa-user-tie fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Officials</h3>
        <p class="text-white text-opacity-80 text-sm mt-1 mb-6">View and update barangay officials.</p>
        <a href="{{ route('officials.index') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold
                  bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          Manage Officials
        </a>
      </div>

    </div>
  </div>
</div>
@endsection
