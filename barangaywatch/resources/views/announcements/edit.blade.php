@extends('layouts.app')

@section('content')
<!-- Blue background covering the full screen -->
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 flex justify-center px-6 pt-24 pb-16">

  <!-- Violet Panel -->
  <div class="w-full max-w-3xl rounded-3xl shadow-2xl text-white
              bg-gradient-to-r from-pink-600 to-purple-600
              p-10 md:p-14">

    <!-- Header -->
    <div class="text-center mb-10 md:mb-12">
      <h2 class="text-3xl md:text-4xl font-extrabold flex justify-center items-center gap-3">
        <i class="fas fa-edit"></i>
        Edit Announcement
      </h2>
      <p class="text-white text-opacity-80 mt-3">Update your announcement details.</p>
    </div>

    @if ($errors->any())
      <div class="mb-6 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl p-4 text-red-200">
        <ul class="list-disc pl-6 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('announcements.update', $announcement->id) }}" method="POST" class="space-y-6">
      @csrf @method('PUT')

      <div>
        <label class="block font-semibold mb-2">Title</label>
        <input type="text" name="title" value="{{ old('title', $announcement->title) }}" placeholder="Enter announcement title"
               class="w-full rounded-xl px-4 py-3
                      bg-white bg-opacity-10 border border-white border-opacity-20
                      placeholder-white placeholder-opacity-70
                      focus:bg-opacity-20 focus:outline-none focus:ring-2 focus:ring-white/30" required>
      </div>

      <div>
        <label class="block font-semibold mb-2">Message</label>
        <textarea name="message" rows="6" placeholder="Write your announcement here..."
                  class="w-full rounded-xl px-4 py-3
                         bg-white bg-opacity-10 border border-white border-opacity-20
                         placeholder-white placeholder-opacity-70
                         focus:bg-opacity-20 focus:outline-none focus:ring-2 focus:ring-white/30" required>{{ old('message', $announcement->message) }}</textarea>
      </div>

      <div class="flex justify-center gap-3 pt-2">
        <a href="{{ route('announcements.index') }}"
           class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl font-semibold
                  bg-white bg-opacity-10 border border-white border-opacity-20 hover:bg-opacity-20 transition">
          Cancel
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl font-semibold
                       bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition shadow-lg">
          Save Changes
        </button>
      </div>
    </form>

  </div>
</div>
@endsection
