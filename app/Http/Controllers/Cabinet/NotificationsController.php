<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;

class NotificationsController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.notifications.index');
    }
}
