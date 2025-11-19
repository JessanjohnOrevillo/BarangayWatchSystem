@extends('layouts.app')

@section('content')
<div class="flex justify-center items-start min-h-screen bg-gray-100 pt-20 pb-10">
    <div class="w-full max-w-5xl space-y-8">

        {{-- ✅ Flash message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg shadow text-center">
                {{ session('success') }}
            </div>
        @endif

        {{-- ✅ QUICK REPORT CARD --}}
        <div class="w-full bg-white rounded-2xl shadow-lg p-8 mt-8">
            <h1 class="text-3xl font-bold text-gray-800 text-center mb-6">🚨 Report Incident</h1>

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('incidents.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter incident title"
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Description</label>
                    <textarea name="description" rows="5" placeholder="Describe the incident..."
                              class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none" required>{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">Location</label>
                    <input type="text" name="location" value="{{ old('location') }}" placeholder="e.g., Purok 3, near market"
                           class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Date of Incident</label>
                        <input type="date" name="date" value="{{ old('date') }}"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Time of Incident</label>
                        <input type="time" name="time" value="{{ old('time') }}"
                               class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="anonymous" id="anonymous" class="h-4 w-4" {{ old('anonymous') ? 'checked' : '' }}>
                    <label for="anonymous" class="text-gray-700 font-medium">Report anonymously</label>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('dashboard') }}"
                       class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg shadow">← Back</a>
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">Submit Incident</button>
                </div>
            </form>
        </div>

        {{-- ✅ INCIDENT LIST --}}
        <div class="w-full bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">
                📋 All Reported Incidents
            </h2>

            @php
                $isPaginator = $incidents instanceof \Illuminate\Pagination\AbstractPaginator;
                $hasItems = $isPaginator ? $incidents->count() > 0 : $incidents->count() > 0;
            @endphp

            @if($hasItems)
                <div class="space-y-6">
                    @foreach($incidents as $incident)
                        <div class="bg-gray-50 p-6 rounded-xl shadow-sm hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">{{ $incident->title }}</h3>
                                    <p class="text-gray-700 mt-2">{{ $incident->description }}</p>
                                    <p class="text-sm text-gray-600 mt-2"><strong>Location:</strong> {{ $incident->location ?? '—' }}</p>
                                    <p class="text-sm text-gray-600"><strong>When:</strong> {{ $incident->incident_at ? $incident->incident_at->format('F j, Y g:i A') : '—' }}</p>
                                    <p class="text-sm text-gray-500 mt-3">
                                        Reported by <strong>{{ optional($incident->reporter)->name ?? 'Anonymous' }}</strong>
                                        on {{ $incident->created_at->format('F j, Y g:i A') }}
                                    </p>
                                </div>

                                <div class="mt-3 flex gap-2">
                                    <a href="{{ route('incidents.show', $incident) }}"
                                       class="px-3 py-1 rounded-md bg-blue-100 hover:bg-blue-200 text-blue-800 text-sm font-medium">
                                        View
                                    </a>
                                    @can('manage-incidents')
                                        <a href="{{ route('incidents.edit', $incident) }}"
                                           class="px-3 py-1 rounded-md bg-yellow-100 hover:bg-yellow-200 text-yellow-800 text-sm font-medium">
                                            Edit
                                        </a>
                                        <form action="{{ route('incidents.destroy', $incident) }}" method="POST"
                                              onsubmit="return confirm('Delete this incident?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1 rounded-md bg-red-100 hover:bg-red-200 text-red-800 text-sm font-medium">
                                                Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($isPaginator)
                    <div class="mt-6">{{ $incidents->links() }}</div>
                @endif
            @else
                <p class="text-gray-600 text-center py-10">No incidents reported yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
