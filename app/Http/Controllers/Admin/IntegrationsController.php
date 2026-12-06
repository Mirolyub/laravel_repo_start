<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class IntegrationsController extends Controller
{
    public function index()
    {
        return view('pages.admin.integrations.index');
    }
}
