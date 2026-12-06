<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Demo\DemoPosts;

class ContentController extends Controller
{
    public function calendar()
    {
        return view('pages.cabinet.content.calendar', ['posts' => DemoPosts::all()]);
    }

    public function pending()
    {
        $items = array_filter(DemoPosts::all(), fn($p) => $p['status']->value === 'pending_client');
        return view('pages.cabinet.content.pending', compact('items'));
    }

    public function show(int $id)
    {
        $post = collect(DemoPosts::all())->firstWhere('id', $id);
        abort_unless($post, 404);
        return view('pages.cabinet.content.show', compact('post'));
    }

    public function templates()
    {
        return view('pages.cabinet.content.templates');
    }

    public function media()
    {
        return view('pages.cabinet.content.media');
    }

    public function published()
    {
        $items = array_filter(DemoPosts::all(), fn($p) => $p['status']->value === 'published');
        return view('pages.cabinet.content.published', compact('items'));
    }
}