<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BillingController extends Controller
{
    public function index()
    {
        return view('pages.admin.billing.index');
    }
}
