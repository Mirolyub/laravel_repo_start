<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoLeads;

class LeadsController extends Controller
{
    public function index()
    {
        return view('pages.admin.leads.index', ['columns' => DemoLeads::byStatus()]);
    }

    public function show(int $id)
    {
        $lead = collect(DemoLeads::all())->firstWhere('id', $id);
        abort_unless($lead, 404);
        return view('pages.admin.leads.show', compact('lead'));
    }
}