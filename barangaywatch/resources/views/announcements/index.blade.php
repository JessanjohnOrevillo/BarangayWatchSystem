@extends('layouts.app')

@section('content')
<!-- Blue background covering the full screen -->
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 px-6 pt-24 pb-16 flex justify-center">

  <!-- Violet Panel (center box) -->
  <div class="w-full max-w-6xl rounded-3xl shadow-2xl text-white
              bg-gradient-to-r from-pink-600 to-purple-600
              p-10 md:p-16">

    <!-- Header -->
    <div class="text-center mb-12 md:mb-14">
      <h2 class="text-4xl md:text-5xl font-extrabold flex justify-center items-center gap-3">
        <i class="fas fa-bullhorn"></i>
        Announcements
      </h2>
      <p class="text-white text-opacity-80 mt-3 text-base md:text-lg">
        Create and manage barangay-wide updates and notices.
      </p>

      @php $user = auth()->user(); @endphp
      @if($user && in_array(strtolower($user->role), ['admin','staff']))
        <a href="{{ route('announcements.create') }}"
           class="mt-6 inline-flex items-center justify-center px-6 py-2.5 rounded-xl font-semibold
                  bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition shadow-lg">
          <i class="fas fa-plus mr-2"></i>
          New Announcement
        </a>
      @endif
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
      <div class="mb-8 rounded-2xl bg-white bg-opacity-10 border border-white border-opacity-20 p-4 text-green-200">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="mb-8 rounded-2xl bg-white bg-opacity-10 border border-white border-opacity-20 p-4 text-red-200">
        {{ session('error') }}
      </div>
    @endif

    <!-- Announcement List -->
    @if($announcements->count())
      <div class="grid grid-cols-1 gap-8">
        @foreach($announcements as $announcement)
          @php
            $canEdit   = $user && in_array(strtolower($user->role), ['admin','staff']) && ($user->role === 'admin' || $announcement->user_id === $user->id);
            $canDelete = $user && in_array(strtolower($user->role), ['admin','staff']);
          @endphp

          <div class="relative bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-8
                      transition-transform hover:scale-[1.01]">
            <!-- Fixed action buttons -->
            <div class="absolute top-4 right-4 flex items-center gap-2">
              @if($canEdit)
                <a href="{{ route('announcements.edit', $announcement->id) }}"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg
                          bg-white bg-opacity-10 border border-white border-opacity-30
                          text-white hover:bg-opacity-20 transition"
                   title="Edit">
                  <i class="fas fa-edit"></i><span class="hidden sm:inline">Edit</span>
                </a>
              @endif
              @if($canDelete)
                <form action="{{ route('announcements.destroy', $announcement->id) }}" method="POST"
                      onsubmit="return confirm('Delete this announcement?')" class="inline">
                  @csrf @method('DELETE')
                  <button type="submit"
                          class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg
                                 bg-white bg-opacity-10 border border-white border-opacity-30
                                 text-white hover:bg-opacity-20 transition"
                          title="Delete">
                    <i class="fas fa-trash-alt"></i><span class="hidden sm:inline">Delete</span>
                  </button>
                </form>
              @endif
            </div>

            <a href="{{ route('announcements.show', $announcement->id) }}" class="block">
              <h3 class="text-2xl font-semibold flex items-center gap-2">
                <i class="fas fa-bullhorn"></i>
                {{ $announcement->title }}
              </h3>

              <p class="mt-3 text-white text-opacity-90">
                {{ $announcement->message }}
              </p>

              <div class="mt-5 text-sm text-white text-opacity-80">
                Posted by <span class="font-semibold">{{ $announcement->user->name ?? 'Admin' }}</span>
                • {{ $announcement->created_at->format('F j, Y g:i A') }}
              </div>
            </a>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-2xl shadow-lg p-12">
        <p class="text-white text-opacity-90">No announcements posted yet.</p>
        @if($user && in_array(strtolower($user->role), ['admin','staff']))
          <a href="{{ route('announcements.create') }}"
             class="mt-6 inline-flex items-center justify-center px-6 py-2.5 rounded-xl font-semibold
                    bg-gradient-to-r from-blue-400 to-blue-500 hover:opacity-90 transition shadow-lg">
            Create one
          </a>
        @endif
      </div>
    @endif

  </div>
</div>
@endsection
