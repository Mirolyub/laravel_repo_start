<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class SupportController extends Controller
{
    public function index()       { return view('pages.cabinet.support.index'); }
    public function show(int $id) { return view('pages.cabinet.support.show', compact('id')); }
}
