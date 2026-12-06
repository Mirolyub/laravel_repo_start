<?php

namespace App\Http\Controllers;

class LegalController extends Controller
{
    public function privacy() { return view('pages.public.legal', ['type' => 'privacy']); }
    public function offer()   { return view('pages.public.legal', ['type' => 'offer']); }
    public function consent() { return view('pages.public.legal', ['type' => 'consent']); }
}