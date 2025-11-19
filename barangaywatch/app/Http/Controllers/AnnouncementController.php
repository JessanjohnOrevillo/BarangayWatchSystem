<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('user')->latest()->get();
        return view('announcements.index', compact('announcements'));
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }

    public function create()
    {
        $user = Auth::user();

        // Only admin or staff can access create form
        if (!in_array($user->role, ['admin', 'staff'])) {
            return redirect()->route('announcements.index')
                ->with('error', 'You are not authorized to create announcements.');
        }

        return view('announcements.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Restrict to admin/staff only
        if (!in_array($user->role, ['admin', 'staff'])) {
            return redirect()->route('announcements.index')
                ->with('error', 'You are not authorized to post announcements.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Announcement::create([
            'title' => $request->title,
            'message' => $request->message,
            'user_id' => $user->id,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement posted successfully.');
    }

    public function edit(Announcement $announcement)
    {
        $user = Auth::user();

        // Only admin or staff who created it can edit
        if (!in_array($user->role, ['admin', 'staff']) && $announcement->user_id !== $user->id) {
            return redirect()->route('announcements.index')
                ->with('error', 'You are not authorized to edit this announcement.');
        }

        return view('announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $user = Auth::user();

        // Restrict update
        if (!in_array($user->role, ['admin', 'staff']) && $announcement->user_id !== $user->id) {
            return redirect()->route('announcements.index')
                ->with('error', 'You are not authorized to update this announcement.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $announcement->update([
            'title' => $request->title,
            'message' => $request->message,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        $user = Auth::user();

        // Only admin or staff can delete
        if (!in_array($user->role, ['admin', 'staff'])) {
            return redirect()->route('announcements.index')
                ->with('error', 'You are not authorized to delete this announcement.');
        }

        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully.');
    }
}
