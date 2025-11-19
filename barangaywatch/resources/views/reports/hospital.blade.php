@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 pt-24 pb-16">
  <div class="max-w-5xl mx-auto px-4">
    <h1 class="text-3xl font-bold text-slate-800 mb-6">🏥 Hospital Reports</h1>
    @foreach($reports as $report)
      <div class="bg-white rounded-2xl shadow p-6 mb-4">
        <h2 class="text-xl font-semibold text-slate-800">{{ $report->title }}</h2>
        <p class="text-slate-600 mt-2">{{ $report->description }}</p>
        <p class="text-slate-500 text-sm mt-3">
          📍 {{ $report->location ?? '—' }} | {{ $report->incident_at?->format('F j, Y g:i A') }}
        </p>
      </div>
    @endforeach
  </div>
</div>
@endsection
