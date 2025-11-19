<?php

namespace App\Http\Controllers;

use App\Models\PoliceReport;

class PoliceReportController extends Controller
{
    public function index()
    {
        $reports = PoliceReport::with(['incident.reporter'])->latest()->paginate(10);
        return view('desk.police.index', compact('reports'));
    }
}
