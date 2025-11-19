<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResidentController extends Controller
{
    /**
     * Display the latest residents (10 per page) with search and pagination.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */

        $search = $request->input('search');

        $residents = Resident::query()
            ->when($search, function ($query, $search) {
                $query->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('contact', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc') // newest first
            ->paginate(10)                  // only show 10 per page
            ->withQueryString();            // keep ?search= in pagination links

        return view('residents.index', compact('residents', 'search'));
    }

    /**
     * Show the form for completing resident profile details.
     *
     * @return \Illuminate\View\View
     */
    public function createDetails()
    {
        $user = Auth::user();
        return view('residents.create-details', compact('user'));
    }

    /**
     * Store newly created resident details linked to the logged-in user.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeDetails(Request $request)
    {
        /** @var \Illuminate\Http\Request $request */

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'contact'    => 'nullable|string|max:50',
            'address'    => 'required|string|max:255',
        ]);

        $user = Auth::user();

        // ✅ Prevent admins/staff from being demoted
        if (in_array($user->role, ['admin', 'staff'], true)) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Admins and staff should use the Admin “Add Resident” page, not the self-profile form.');
        }

        Resident::create([
            'user_id'    => $user->id,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->first_name . ' ' . $request->last_name,
            'contact'    => $request->contact,
            'address'    => $request->address,
        ]);

        $user->update(['role' => 'resident']);

        Auth::logout(); // logout after completing profile
        return redirect()->route('login')->with('success', 'Your profile has been completed. Please log in.');
    }

    /**
     * Promote a resident to staff (admin only).
     *
     * @param \App\Models\Resident $resident
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function promote(Resident $resident, Request $request)
    {
        /** @var \App\Models\Resident $resident */
        /** @var \Illuminate\Http\Request $request */

        $role = $request->input('role');
        if (!in_array($role, ['staff'])) {
            return back()->with('error', 'Invalid role.');
        }

        $user = $resident->user;
        if ($user) {
            $user->update(['role' => $role]);
        }

        return back()->with('success', "{$resident->name} has been promoted to {$role}.");
    }

    /**
     * Show the form for editing an existing resident.
     *
     * @param \App\Models\Resident $resident
     * @return \Illuminate\View\View
     */
    public function edit(Resident $resident)
    {
        /** @var \App\Models\Resident $resident */

        return view('residents.edit', compact('resident'));
    }

    /**
     * Update the specified resident record.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Resident $resident
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Resident $resident)
    {
        /** @var \Illuminate\Http\Request $request */
        /** @var \App\Models\Resident $resident */

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'contact'    => 'nullable|string|max:50',
            'address'    => 'required|string|max:255',
        ]);

        $resident->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->first_name . ' ' . $request->last_name,
            'contact'    => $request->contact,
            'address'    => $request->address,
        ]);

        return redirect()->route('residents.index')->with('success', 'Resident updated successfully.');
    }

    /**
     * Remove a resident record from the database.
     *
     * @param \App\Models\Resident $resident
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Resident $resident)
    {
        /** @var \App\Models\Resident $resident */

        $resident->delete();
        return back()->with('success', 'Resident deleted successfully.');
    }
}
