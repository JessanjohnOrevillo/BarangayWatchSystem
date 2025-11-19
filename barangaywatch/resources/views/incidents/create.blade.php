@extends('layouts.app')

@section('content')
<div
  class="pt-24 pb-16 min-h-screen flex items-center justify-center px-4"
  style="background: linear-gradient(135deg, #6dd5fa, #8e2de2); font-family: 'Poppins', sans-serif;"
>
  <!-- Card container -->
  <div
    class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl p-10 transition-transform transform hover:scale-[1.02]"
  >

    <!-- Header -->
    <div class="text-center mb-6">
      <h2 class="text-3xl font-bold text-gray-800">Report an Incident</h2>
      <p class="text-gray-600 mt-2">
        Fill out the form below to submit your report to the Barangay Watch System.
      </p>
    </div>

    {{-- Flash --}}
    @if(session('success'))
      <div class="mb-4 text-green-600 font-medium text-center">
        {{ session('success') }}
      </div>
    @endif

    {{-- Errors --}}
    @if ($errors->any())
      <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3">
        <ul class="list-disc list-inside text-red-600 text-sm">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Form -->
    <form action="{{ route('incidents.store') }}" method="POST" class="space-y-5">
      @csrf

      <!-- Title -->
      <div>
        <label for="title" class="block text-gray-700 font-medium mb-1">Incident Title</label>
        <input id="title" type="text" name="title" value="{{ old('title') }}"
               placeholder="e.g., Motorcycle accident near market"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:border-purple-600 focus:ring-2 focus:ring-purple-300 outline-none transition"
               required>
      </div>

      <!-- Description -->
      <div>
        <label for="description" class="block text-gray-700 font-medium mb-1">Description</label>
        <textarea id="description" name="description" rows="4"
                  placeholder="Describe what happened..."
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:border-purple-600 focus:ring-2 focus:ring-purple-300 outline-none transition"
                  required>{{ old('description') }}</textarea>
      </div>

      <!-- Location -->
      <div>
        <label for="location" class="block text-gray-700 font-medium mb-1">Location</label>
        <input id="location" type="text" name="location" value="{{ old('location') }}"
               placeholder="e.g., Purok 3, near market"
               class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:border-purple-600 focus:ring-2 focus:ring-purple-300 outline-none transition">
      </div>

      <!-- Date & Time -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="date" class="block text-gray-700 font-medium mb-1">Date of Incident</label>
          <input id="date" type="date" name="date" value="{{ old('date') }}"
                 class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:border-purple-600 focus:ring-2 focus:ring-purple-300 outline-none transition">
        </div>
        <div>
          <label for="time" class="block text-gray-700 font-medium mb-1">Time of Incident</label>
          <input id="time" type="time" name="time" value="{{ old('time') }}"
                 class="w-full border border-gray-300 rounded-md px-3 py-2 text-gray-700 focus:border-purple-600 focus:ring-2 focus:ring-purple-300 outline-none transition">
        </div>
      </div>

      <!-- Anonymous -->
      <div class="flex items-center">
        <input type="checkbox" id="anonymous" name="anonymous"
               class="h-4 w-4 text-purple-600 border-gray-300 rounded focus:ring-purple-400"
               {{ old('anonymous') ? 'checked' : '' }}>
        <label for="anonymous" class="ml-2 text-gray-700 text-sm">Report anonymously</label>
      </div>

      <!-- Buttons -->
      <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4">
        <a href="{{ route('dashboard') }}"
           class="w-full sm:w-auto px-6 py-2.5 rounded-md font-semibold text-white text-center shadow-md transition duration-300
                  bg-gradient-to-r from-gray-500 to-gray-700 hover:from-gray-600 hover:to-gray-800">
          ← Back
        </a>

        <button type="submit"
                class="w-full sm:w-auto px-6 py-2.5 rounded-md font-semibold text-white text-center shadow-md transition duration-300
                       bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700">
          Submit Report
        </button>
      </div>
    </form>

    <!-- Footer -->
    <div class="mt-8 text-sm text-center text-gray-700 space-x-4">
      <a href="{{ route('incidents.index') }}"
         class="text-blue-600 hover:text-blue-800 font-medium transition">View Reported Incidents</a>
      <span>•</span>
      <a href="{{ route('dashboard') }}"
         class="text-purple-600 hover:text-purple-800 font-medium transition">Back to Dashboard</a>
    </div>
  </div>
</div>
@endsection
