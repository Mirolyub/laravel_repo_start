<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NotificationsController extends Controller
{
    public function index()
    {
        return view('pages.admin.notifications.index');
    }
}
