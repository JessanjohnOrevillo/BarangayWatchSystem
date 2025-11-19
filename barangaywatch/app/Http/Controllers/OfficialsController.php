<?php

namespace App\Http\Controllers;

use App\Models\Official;
use Illuminate\Http\Request;

class OfficialsController extends Controller
{
    /**
     * Display a listing of the officials for all authenticated users.
     */
    public function index(Request $request) // ✅ Add $request here to please Intelephense
    {
        // Order and group officials by position
        $officials = Official::orderByRaw("FIELD(position,
            'Mayor','Vice Mayor','Barangay Captain',
            'Barangay Secretary','Barangay Treasurer','SK Chairman','Barangay Kagawad'
        )")
        ->orderBy('name')
        ->get()
        ->groupBy('position');

        return view('officials.index', compact('officials'));
    }

    /**
     * Show the form for editing the officials (admin/staff only).
     */
    public function edit(Request $request) // ✅ Add $request for consistency
    {
        $this->authorizeAdmin();

        $officials = Official::orderBy('position')->orderBy('name')->get();

        $positions = [
            'Mayor',
            'Vice Mayor',
            'Barangay Captain',
            'Barangay Secretary',
            'Barangay Treasurer',
            'SK Chairman',
            'Barangay Kagawad',
        ];

        return view('officials.edit', compact('officials', 'positions'));
    }

    /**
     * Update the officials list (admin/staff only).
     */
    public function update(Request $request)
    {
        $this->authorizeAdmin();

        // Validate data
        $data = $request->validate([
            'officials' => ['array'],
            'officials.*.position' => ['required', 'string', 'max:255'],
            'officials.*.name' => ['required', 'string', 'max:255'],
        ]);

        // Update each record
        foreach ($data['officials'] ?? [] as $id => $row) {
            $official = Official::find($id);
            if (!$official) {
                continue;
            }

            $official->update([
                'position' => $row['position'],
                'name' => $row['name'],
            ]);
        }

        return redirect()
            ->route('officials.index')
            ->with('success', 'Officials updated successfully!');
    }

    /**
     * Allow only admin or staff roles.
     */
    private function authorizeAdmin(): void
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['admin', 'staff'], true)) {
            abort(403, 'Unauthorized access.');
        }
    }
}
