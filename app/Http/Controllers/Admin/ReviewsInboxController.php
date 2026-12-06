<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoReviews;
use App\Demo\DemoClinics;

class ReviewsInboxController extends Controller
{
    public function index()
    {
        return view('pages.admin.reviews.index', [
            'reviews' => DemoReviews::all(),
            'clinics' => DemoClinics::all(),
        ]);
    }

    public function show(int $id)
    {
        $review = collect(DemoReviews::all())->firstWhere('id', $id);
        abort_unless($review, 404);
        return view('pages.admin.reviews.show', compact('review'));
    }
}