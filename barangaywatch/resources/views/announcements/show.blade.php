@extends('layouts.app')

@section('content')
<!-- Blue background covering the full screen -->
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 flex justify-center px-6 pt-24 pb-16">

  <!-- Violet Panel -->
  <div class="w-full max-w-3xl rounded-3xl shadow-2xl text-white
              bg-gradient-to-r from-pink-600 to-purple-600
              p-10 md:p-14">

    <!-- Header -->
    <div class="mb-6">
      <h1 class="text-3xl md:text-4xl font-extrabold flex items-start gap-3">
        <i class="fas fa-bullhorn mt-1"></i>
        {{ $announcement->title }}
      </h1>
    </div>

    <p class="text-white text-opacity-95 leading-relaxed">
      {{ $announcement->message }}
    </p>

    <div class="mt-6 text-sm text-white text-opacity-80">
      Posted by <span class="font-semibold">{{ $announcement->user->name ?? 'Admin' }}</span>
      • {{ $announcement->created_at->format('F j, Y g:i A') }}
    </div>

    <div class="mt-8">
      <a href="{{ route('announcements.index') }}"
         class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl font-semibold
                bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition shadow-lg">
        ← Back to Announcements
      </a>
    </div>

  </div>
</div>
@endsection
