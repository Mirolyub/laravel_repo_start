<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Demo\DemoReviews;
use App\Enums\ReviewStatus;
use Illuminate\Http\Request;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        $state = $request->state;
        $all = DemoReviews::forClinic(1);

        $reviews = $state === 'empty' ? [] : $all;
        $status = $request->query('status');
        if ($status) {
            $reviews = array_filter($reviews, fn($r) => $r['status']->value === $status);
        }

        return view('pages.cabinet.reviews.index', [
            'reviews' => $reviews,
            'state' => $state,
            'activeStatus' => $status,
        ]);
    }

    public function show(int $id)
    {
        $review = collect(DemoReviews::all())->firstWhere('id', $id);
        abort_unless($review, 404);
        return view('pages.cabinet.reviews.show', compact('review'));
    }

    public function approve(int $id)
    {
        return redirect()->route('cabinet.reviews.show', $id)->with('status', 'Ответ согласован');
    }

    public function reject(Request $request, int $id)
    {
        $request->validate(['reason' => ['required', 'string', 'min:5']]);
        return redirect()->route('cabinet.reviews.show', $id)->with('status', 'Отклонено');
    }
}