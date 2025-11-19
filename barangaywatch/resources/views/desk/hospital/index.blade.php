@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 pt-24 pb-12">
  <div class="max-w-5xl mx-auto px-4">
    <div class="bg-white rounded-2xl shadow p-6">
      <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-bold">🏥 Hospital Desk</h1>
        <a href="{{ route('incidents.index') }}" class="text-sm px-3 py-2 rounded bg-gray-100 hover:bg-gray-200">← Incidents</a>
      </div>

      @if($reports->count())
        <div class="space-y-4">
          @foreach($reports as $r)
            <div class="rounded-xl border p-4 bg-gray-50">
              <h2 class="font-semibold text-lg">{{ $r->incident->title }}</h2>
              <p class="text-gray-700 mt-1">{{ $r->incident->description }}</p>
              <p class="text-sm text-gray-600 mt-2">
                <strong>Location:</strong> {{ $r->incident->location ?? '—' }} •
                <strong>When:</strong> {{ optional($r->incident->incident_at)->format('F j, Y g:i A') ?? '—' }} •
                <strong>Status:</strong> {{ ucfirst($r->status) }}
              </p>
              <p class="text-xs text-gray-500 mt-1">
                Reported by {{ optional($r->incident->reporter)->name ?? 'Anonymous' }}
                on {{ $r->incident->created_at->format('F j, Y g:i A') }}
              </p>
              <div class="mt-3">
                <a href="{{ route('incidents.show', $r->incident) }}" class="text-blue-600 hover:underline text-sm">View Incident</a>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-6">{{ $reports->links() }}</div>
      @else
        <p class="text-center text-gray-600 py-12">No hospital reports yet.</p>
      @endif
    </div>
  </div>
</div>
@endsection
