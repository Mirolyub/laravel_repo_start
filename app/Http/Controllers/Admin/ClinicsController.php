<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoClinics;

class ClinicsController extends Controller
{
    public function index()
    {
        return view('pages.admin.clinics.index', ['clinics' => DemoClinics::all()]);
    }

    public function show(int $id)
    {
        $clinic = DemoClinics::find($id);
        abort_unless($clinic, 404);
        return view('pages.admin.clinics.show', compact('clinic'));
    }
}