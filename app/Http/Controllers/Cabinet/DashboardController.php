<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Demo\DemoClinics;
use App\Demo\DemoReviews;
use App\Demo\DemoPosts;

class DashboardController extends Controller
{
    public function index()
    {
        $state = request('state');
        $clinic = DemoClinics::find(1);
        $reviews = $state === 'empty' ? [] : DemoReviews::forClinic(1);
        $posts = $state === 'empty' ? [] : array_slice(DemoPosts::all(), 0, 4);

        return view('pages.cabinet.dashboard', compact('clinic', 'reviews', 'posts', 'state'));
    }

    public function onboarding()
    {
        return view('pages.cabinet.onboarding');
    }
}