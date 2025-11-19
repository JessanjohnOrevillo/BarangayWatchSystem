@extends('layouts.app')

@section('content')
<!-- Blue background (offset for fixed navbar) -->
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 flex justify-center px-6 pt-24 pb-16">

  <!-- Violet Panel -->
  <div class="w-full max-w-6xl rounded-3xl shadow-2xl text-white bg-gradient-to-r from-pink-600 to-purple-600 p-10 md:p-16">

    <div class="text-center mb-12 md:mb-14">
      <h2 class="text-4xl md:text-5xl font-extrabold">User Dashboard</h2>
      <p class="text-white/80 mt-3 text-base md:text-lg">
        Welcome! Access barangay services and updates here.
      </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

      <!-- Barangay Officials -->
      <div class="bg-white/10 border border-white/20 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center">
        <div class="w-24 h-24 rounded-full bg-white/15 border border-white/20 flex items-center justify-center mb-6">
          <i class="fas fa-user-tie fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Barangay Officials</h3>
        <p class="text-white/80 text-sm mt-1 mb-6">See elected officials and their roles.</p>
        <a href="{{ route('officials.index') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          View Officials
        </a>
      </div>

      <!-- Reports -->
      <div class="bg-white/10 border border-white/20 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center">
        <div class="w-24 h-24 rounded-full bg-white/15 border border-white/20 flex items-center justify-center mb-6">
          <i class="fas fa-flag fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Reports</h3>
        <p class="text-white/80 text-sm mt-1 mb-6">File a report or check your submissions.</p>
       <a href="{{ route('incidents.index') }}"

           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          Manage Reports
        </a>
      </div>

      <!-- Announcements -->
      <div class="bg-white/10 border border-white/20 rounded-2xl shadow-lg p-8 flex flex-col items-center text-center">
        <div class="w-24 h-24 rounded-full bg-white/15 border border-white/20 flex items-center justify-center mb-6">
          <i class="fas fa-bullhorn fa-2x text-white"></i>
        </div>
        <h3 class="text-2xl font-semibold">Announcements</h3>
        <p class="text-white/80 text-sm mt-1 mb-6">Latest barangay news and updates.</p>
        <a href="{{ route('announcements.index') }}"
           class="inline-flex items-center justify-center px-6 py-2 rounded-xl font-semibold bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition mt-auto">
          View Announcements
        </a>
      </div>

    </div>

    @isset($myIncidents)
      <div class="mt-12">
        <h3 class="text-2xl font-bold mb-4">My recent reports</h3>
        @if($myIncidents->isEmpty())
          <p class="text-white/80">You haven't submitted any reports yet.</p>
        @else
          <ul class="space-y-2">
            @foreach($myIncidents as $incident)
              <li class="bg-white/10 border border-white/20 rounded-xl px-4 py-3">
                <span class="font-semibold">{{ $incident->title ?? 'Report #'.$incident->id }}</span>
                <span class="text-white/70 text-sm"> — {{ $incident->created_at->format('M d, Y h:i A') }}</span>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    @endisset

  </div>
</div>
@endsection
