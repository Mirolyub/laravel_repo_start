<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SiteEditsController extends Controller
{
    public function index()
    {
        return view('pages.admin.site-edits.index');
    }
}
