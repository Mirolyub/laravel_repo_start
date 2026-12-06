<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class IntegrationsController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.integrations.index');
    }
}
