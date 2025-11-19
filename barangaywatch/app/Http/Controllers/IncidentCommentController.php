<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\IncidentComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentCommentController extends Controller
{
    /**
     * Reporter, Staff, or Admin can add a comment.
     */
    public function store(Request $request, Incident $incident)
    {
        $user = Auth::user();
        // abort_unless expects a bool; pass a boolean, not the User object
        abort_if(!$user, 401);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        // Permissions
        $incidentUserId = (int) ($incident->getAttribute('user_id') ?? 0);
        $currentUserId  = (int) ($user->id ?? 0);
        $role           = (string) ($user->role ?? '');

        $isReporter  = $incidentUserId !== 0 && $incidentUserId === $currentUserId;
        $isModerator = in_array($role, ['admin', 'staff'], true);

        abort_unless($isReporter || $isModerator, 403, 'You are not allowed to comment on this incident.');

        IncidentComment::create([
            'incident_id' => $incident->getKey(),  // IDE-safe
            'user_id'     => $currentUserId,
            'body'        => $validated['body'],
        ]);

        return back()->with('success', 'Comment added successfully.');
    }

    /**
     * Reporter (author) or Admin/Staff can delete a comment.
     */
    public function destroy(Incident $incident, IncidentComment $comment)
    {
        $user = Auth::user();
        abort_if(!$user, 401);

        // Ensure the comment belongs to this incident (avoid deleting others')
        $belongsToIncident = (int) ($comment->getAttribute('incident_id') ?? 0) === (int) $incident->getKey();
        abort_unless($belongsToIncident, 404);

        // Permissions
        $isOwner     = (int) ($comment->getAttribute('user_id') ?? 0) === (int) ($user->id ?? 0);
        $role        = (string) ($user->role ?? '');
        $isModerator = in_array($role, ['admin', 'staff'], true);

        abort_unless($isOwner || $isModerator, 403, 'You are not allowed to delete this comment.');

        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }
}
