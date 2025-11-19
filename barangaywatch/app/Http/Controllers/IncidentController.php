<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Carbon;

class IncidentController extends Controller
{
    /**
     * Display a paginated list of all incidents.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $incidents = Incident::with('reporter')->latest()->paginate(10);
        return view('incidents.list', compact('incidents')); // <-- use list.blade.php
    }

    /**
     * Show the form for creating a new incident.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('incidents.create');
    }

    /**
     * Store a newly created incident.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location'    => ['nullable', 'string', 'max:255'],
            'date'        => ['nullable', 'date'],
            'time'        => ['nullable', 'date_format:H:i'],
            'anonymous'   => ['nullable', 'boolean'],
        ]);

        // Combine date and time into one datetime
        $incidentAt = null;
        if (!empty($validated['date'])) {
            $time = $validated['time'] ?? '00:00';
            $incidentAt = Carbon::parse($validated['date'] . ' ' . $time);
        }

        $userId = $request->boolean('anonymous') ? null : Auth::id();

        Incident::create([
            'title'        => $validated['title'],
            'description'  => $validated['description'],
            'location'     => $validated['location'] ?? null,
            'incident_at'  => $incidentAt,
            'user_id'      => $userId,
        ]);

        return redirect()->route('incidents.index')->with('success', 'Incident reported successfully!');
    }

    /**
     * Display the specified incident details.
     *
     * @param  \App\Models\Incident  $incident
     * @return \Illuminate\View\View
     */
    public function show(Incident $incident)
    {
        /** @var \App\Models\Incident $incident */
        $incident->load(['reporter', 'comments.author']);
        return view('incidents.show', compact('incident'));
    }

    /**
     * Show the form for editing an incident.
     *
     * @param  \App\Models\Incident  $incident
     * @return \Illuminate\View\View
     */
    public function edit(Incident $incident)
    {
        /** @var \App\Models\Incident $incident */
        Gate::authorize('manage-incidents');
        return view('incidents.edit', compact('incident'));
    }

    /**
     * Update the specified incident.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Incident  $incident
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Incident $incident)
    {
        /** @var \Illuminate\Http\Request $request */
        /** @var \App\Models\Incident $incident */
        Gate::authorize('manage-incidents');

        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location'    => ['nullable', 'string', 'max:255'],
            'date'        => ['nullable', 'date'],
            'time'        => ['nullable', 'date_format:H:i'],
        ]);

        $incidentAt = $incident->getAttribute('incident_at');

        if (($validated['date'] ?? null) || ($validated['time'] ?? null)) {
            $date = $validated['date'] ?? optional($incidentAt)->toDateString();
            $time = $validated['time'] ?? (optional($incidentAt)->format('H:i') ?? '00:00');
            $incidentAt = Carbon::parse($date . ' ' . $time);
        }

        $incident->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'location'    => $validated['location'] ?? null,
            'incident_at' => $incidentAt,
        ]);

        return redirect()->route('incidents.show', $incident)
            ->with('success', 'Incident updated successfully.');
    }

    /**
     * Remove the specified incident.
     *
     * @param  \App\Models\Incident  $incident
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Incident $incident)
    {
        /** @var \App\Models\Incident $incident */
        Gate::authorize('manage-incidents');

        $incident->delete();

        return redirect()->route('incidents.index')
            ->with('success', 'Incident deleted successfully.');
    }
}
