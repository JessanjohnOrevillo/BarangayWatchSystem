@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-200 via-sky-200 to-purple-200 pt-24 pb-16">
    <div class="max-w-6xl mx-auto px-4">

        <!-- Card Container -->
        <div class="bg-white/90 backdrop-blur-md border border-white/30 shadow-2xl rounded-3xl p-8 transition-transform hover:scale-[1.01]">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-800 flex items-center justify-center gap-3">
                    <span>📋</span> Reported Incidents
                </h1>
                <p class="text-gray-600 mt-1">List of all reported incidents submitted by residents.</p>
            </div>

            <!-- Flash Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-6 text-center font-medium shadow">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Incidents Table -->
            @if($incidents->count())
                <div class="overflow-x-auto rounded-xl shadow-inner border border-gray-200">
                    <table class="min-w-full text-sm text-gray-700">
                        <thead class="bg-gradient-to-r from-indigo-500 to-blue-600 text-white uppercase text-xs font-semibold">
                            <tr>
                                <th class="px-4 py-3 text-left">Title</th>
                                <th class="px-4 py-3 text-left">Location</th>
                                <th class="px-4 py-3 text-left">Reporter</th>
                                <th class="px-4 py-3 text-left">Date & Time</th>
                                <th class="px-4 py-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($incidents as $incident)
                                <tr class="hover:bg-blue-50 transition">
                                    <td class="px-4 py-3 font-semibold text-gray-900">{{ $incident->title }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $incident->location ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-700">{{ $incident->reporter_name }}</td>
                                    <td class="px-4 py-3 text-gray-700">
                                        {{ $incident->incident_at ? $incident->incident_at->format('F j, Y g:i A') : '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('incidents.show', $incident) }}"
                                           class="inline-block px-4 py-1.5 rounded-md text-white font-medium text-xs
                                                  bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700
                                                  shadow-md hover:shadow-lg transition-all duration-200">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $incidents->links() }}
                </div>

            @else
                <div class="text-center py-12">
                    <p class="text-gray-600 text-lg">No incident reports found.</p>
                    <a href="{{ route('incidents.create') }}"
                       class="mt-4 inline-block px-5 py-2.5 rounded-lg text-white font-semibold
                              bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 shadow-md transition-all">
                        Report a New Incident
                    </a>
                </div>
            @endif

            <!-- Footer Buttons -->
            <div class="mt-8 flex justify-center gap-4">
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 rounded-md text-white font-semibold shadow-md transition
                          bg-gradient-to-r from-gray-500 to-gray-700 hover:from-gray-600 hover:to-gray-800">
                    ← Back to Dashboard
                </a>
                <a href="{{ route('incidents.create') }}"
                   class="px-5 py-2.5 rounded-md text-white font-semibold shadow-md transition
                          bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700">
                    + Report New
                </a>
            </div>

        </div>
    </div>
</div>
@endsection
