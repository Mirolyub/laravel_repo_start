<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class SiteEditsController extends Controller
{
    public function index()       { return view('pages.cabinet.site-edits.index'); }
    public function create()      { return view('pages.cabinet.site-edits.create'); }
    public function show(int $id) { return view('pages.cabinet.site-edits.show', compact('id')); }
}
