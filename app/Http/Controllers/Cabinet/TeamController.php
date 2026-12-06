<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class TeamController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.team.index');
    }
}
