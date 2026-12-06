<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class AuditController extends Controller
{
    public function index()
    {
        return view('pages.admin.audit.index');
    }
}
