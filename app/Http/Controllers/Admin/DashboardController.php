<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoClinics;
use App\Demo\DemoLeads;

class DashboardController extends Controller
{
    public function index()
    {
        return view('pages.admin.dashboard', [
            'clinics' => DemoClinics::all(),
            'leads' => DemoLeads::all(),
        ]);
    }
}