@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-r from-blue-400 to-blue-600 flex justify-center px-6 pt-24 pb-16">
  <div class="w-full max-w-6xl rounded-3xl shadow-2xl text-white bg-gradient-to-r from-pink-600 to-purple-600 p-10 md:p-16">
    <div class="flex items-center justify-between mb-8">
      <h2 class="text-3xl md:text-4xl font-extrabold">Edit Barangay Officials</h2>
      <a href="{{ route('officials.index') }}" class="px-4 py-2 rounded-xl font-semibold bg-white/10 hover:bg-white/20 transition">← Back</a>
    </div>

    <form action="{{ route('officials.update') }}" method="POST" class="space-y-6">
      @csrf

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($officials as $official)
          <div class="bg-white/10 border border-white/20 rounded-2xl p-5">
            <label class="block text-sm text-white/80 mb-1">Position</label>
            <select name="officials[{{ $official->id }}][position]" class="w-full rounded-lg px-3 py-2 text-black mb-3">
              @foreach($positions as $pos)
                <option value="{{ $pos }}" @selected($official->position === $pos)>{{ $pos }}</option>
              @endforeach
            </select>

            <label class="block text-sm text-white/80 mb-1">Name</label>
            <input type="text" name="officials[{{ $official->id }}][name]" value="{{ $official->name }}" class="w-full rounded-lg px-3 py-2 text-black" required>
          </div>
        @endforeach
      </div>

      <div class="flex justify-end">
        <button type="submit" class="px-6 py-2 rounded-xl font-semibold bg-gradient-to-r from-green-400 to-green-600 hover:opacity-90 transition">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
