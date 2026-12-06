<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class RolesController extends Controller
{
    public function index()
    {
        return view('pages.admin.roles.index');
    }
}
