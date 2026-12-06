<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Demo\DemoReports;

class ReportsController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.reports.index', ['reports' => DemoReports::all()]);
    }

    public function show(int $id)
    {
        $report = collect(DemoReports::all())->firstWhere('id', $id);
        abort_unless($report, 404);
        return view('pages.cabinet.reports.show', compact('report'));
    }
}