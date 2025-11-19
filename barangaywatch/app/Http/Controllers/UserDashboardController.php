<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Announcement;

class UserDashboardController extends Controller
{
    public function index()
    {
        $incidentCount = Incident::count();
        $announcementCount = Announcement::count();
        $myIncidents = Incident::where('user_id', auth()->id())->latest()->take(5)->get();

        return view('user-dashboard', compact(
            'incidentCount',
            'announcementCount',
            'myIncidents'
        ));
    }
}
