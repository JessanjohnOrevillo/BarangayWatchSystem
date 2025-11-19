@extends('layouts.app')

@section('content')
<div class="flex justify-center items-start min-h-screen bg-gradient-to-br from-gray-100 to-gray-200 pt-24 pb-10">
    <div class="w-full max-w-5xl space-y-8">

        <h1 class="text-4xl font-extrabold text-gray-800 text-center mb-4">
            <i class="fas {{ $icon }} text-{{ $color }}-600"></i> {{ $type }}
        </h1>

        <div class="text-center mb-8">
            <a href="{{ route('reports.index') }}"
               class="px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg shadow-sm transition">
                ← Back to Manage Reports
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-200">
            @if($incidents->count())
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700 text-sm uppercase">
                                <th class="py-3 px-4 text-left">Title</th>
                                <th class="py-3 px-4 text-left">Location</th>
                                <th class="py-3 px-4 text-left">Reported By</th>
                                <th class="py-3 px-4 text-left">Date</th>
                                <th class="py-3 px-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($incidents as $incident)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 font-semibold text-gray-800">{{ $incident->title }}</td>
                                    <td class="py-3 px-4 text-gray-600">{{ $incident->location ?? '—' }}</td>
                                    <td class="py-3 px-4 text-gray-700">{{ optional($incident->reporter)->name ?? 'Anonymous' }}</td>
                                    <td class="py-3 px-4 text-gray-700">{{ $incident->incident_at ? $incident->incident_at->format('F j, Y g:i A') : '—' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <a href="{{ route('incidents.show', $incident) }}"
                                           class="px-3 py-1 text-sm rounded-md bg-blue-100 hover:bg-blue-200 text-blue-800 transition">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $incidents->links() }}
                </div>
            @else
                <p class="text-gray-600 text-center py-10">No {{ strtolower($type) }} available yet.</p>
            @endif
        </div>
    </div>
</div>
@endsection
