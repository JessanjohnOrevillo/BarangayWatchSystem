@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-r from-blue-500 to-cyan-500 flex justify-center px-6 pt-24 pb-16">
  <div class="w-full max-w-6xl rounded-3xl shadow-2xl text-white bg-gradient-to-r from-purple-700 to-pink-600 p-10 md:p-16">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row items-center justify-between mb-10">
      <h2 class="text-4xl font-extrabold text-center sm:text-left drop-shadow-md">
        Barangay Officials
      </h2>

      @if(auth()->check() && in_array(auth()->user()->role, ['admin','staff']))
        <a href="{{ route('officials.edit') }}"
           class="mt-4 sm:mt-0 inline-flex items-center justify-center px-5 py-2 rounded-xl font-semibold bg-white/20 hover:bg-white/30 transition shadow-md">
          <i class="fas fa-edit mr-2"></i> Edit Officials
        </a>
      @endif
    </div>

    <!-- Success Message -->
    @if(session('success'))
      <div class="mb-6 rounded-xl bg-green-500/20 border border-green-400/40 px-4 py-3 text-center text-white">
        {{ session('success') }}
      </div>
    @endif

    <!-- Officials List -->
    @forelse($officials as $position => $group)
      <div class="mb-10">
        <h3 class="text-2xl font-bold mb-6 text-yellow-300 border-b border-white/30 pb-2">
          {{ $position }}
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          @foreach($group as $official)
            <div class="bg-white/10 border border-white/20 rounded-2xl p-6 shadow-lg hover:scale-105 transition-transform">
              <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-full bg-white/20 border border-white/30 flex items-center justify-center shadow-inner">
                  <i class="fas fa-user-tie text-2xl text-yellow-300"></i>
                </div>
                <div>
                  <div class="text-lg font-semibold text-white drop-shadow">
                    {{ $official->name }}
                  </div>
                  <div class="text-sm text-white/80 italic">
                    {{ $position }}
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @empty
      <!-- No officials fallback -->
      <div class="text-center py-20">
        <i class="fas fa-users-slash text-5xl text-white/60 mb-4"></i>
        <p class="text-white/80 text-lg">No officials found in the system.</p>
      </div>
    @endforelse

  </div>
</div>
@endsection
