<?php

namespace App\Http\Controllers;

class QrController extends Controller
{
    public function show(string $code)
    {
        // Демо: код 'demo' активен, остальные — «неактивен»
        $active = $code === 'demo';
        return view('pages.public.qr', compact('code', 'active'));
    }
}