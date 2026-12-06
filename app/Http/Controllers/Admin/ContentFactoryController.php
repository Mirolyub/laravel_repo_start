<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Demo\DemoPosts;

class ContentFactoryController extends Controller
{
    public function kanban()
    {
        return view('pages.admin.content.kanban', ['columns' => DemoPosts::byStatus()]);
    }

    public function calendar()
    {
        return view('pages.admin.content.calendar', ['posts' => DemoPosts::all()]);
    }

    public function show(int $id)
    {
        $post = collect(DemoPosts::all())->firstWhere('id', $id);
        abort_unless($post, 404);
        return view('pages.admin.content.show', compact('post'));
    }

    public function templates()
    {
        return view('pages.admin.templates.index');
    }

    public function media()
    {
        return view('pages.admin.media.index');
    }
}
