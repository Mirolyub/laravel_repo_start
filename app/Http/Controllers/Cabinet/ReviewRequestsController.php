<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class ReviewRequestsController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.review-requests.index');
    }
}
