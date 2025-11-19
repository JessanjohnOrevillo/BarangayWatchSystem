@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-100 to-slate-200 pt-24 pb-16">
  <div class="max-w-4xl mx-auto px-4">

    <div class="rounded-3xl bg-white/80 backdrop-blur-md shadow-xl ring-1 ring-black/5">
      <div class="px-6 sm:px-10 py-8 border-b border-slate-100 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-extrabold text-slate-800">✏️ Edit Incident</h1>
          <p class="text-slate-500 text-sm mt-1">Update details and save your changes.</p>
        </div>
        <a href="{{ route('incidents.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm">
          ← Back
        </a>
      </div>

      <form action="{{ route('incidents.update', $incident) }}" method="POST" class="px-6 sm:px-10 py-8 space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Title</label>
            <input type="text" name="title" value="{{ $incident->title }}" required
                   class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 px-4 py-3">
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="5" required
                      class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 px-4 py-3">{{ $incident->description }}</textarea>
          </div>

          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Location</label>
            <input type="text" name="location" value="{{ old('location', $incident->location) }}"
                   class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 px-4 py-3">
          </div>

          @php
            $d = optional($incident->incident_at)->toDateString();
            $t = optional($incident->incident_at)->format('H:i');
          @endphp

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-2">Date of Incident</label>
              <input type="date" name="date" value="{{ old('date', $d) }}"
                     class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 px-4 py-3">
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-2">Time of Incident</label>
              <input type="time" name="time" value="{{ old('time', $t) }}"
                     class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 px-4 py-3">
            </div>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <a href="{{ route('incidents.index') }}" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
            Cancel
          </a>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow">
            Save Changes
          </button>
        </div>
      </form>
    </div>

  </div>
</div>
@endsection
