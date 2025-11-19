<?php

namespace App\Http\Controllers;

use App\Models\HospitalReport;

class HospitalReportController extends Controller
{
    public function index()
    {
        $reports = HospitalReport::with(['incident.reporter'])->latest()->paginate(10);
        return view('desk.hospital.index', compact('reports'));
    }
}
