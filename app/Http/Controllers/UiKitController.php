<?php

namespace App\Http\Controllers;

class UiKitController extends Controller
{
    public function __invoke()
    {
        return response()
            ->view('ui-kit')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}