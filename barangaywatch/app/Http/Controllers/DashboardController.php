<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Incident;
use App\Models\Announcement;

class DashboardController extends Controller
{
    public function index()
    {
        // Summary counts
        $residentCount = User::where('role', 'resident')->count();
        $incidentCount = Incident::count();
        $announcementCount = Announcement::count();

        // Separate reports by type
        $policeReports = Incident::where('report_type', 'police')
            ->latest()
            ->take(10)
            ->get();

        $hospitalReports = Incident::where('report_type', 'hospital')
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'residentCount',
            'incidentCount',
            'announcementCount',
            'policeReports',
            'hospitalReports'
        ));
    }
}
