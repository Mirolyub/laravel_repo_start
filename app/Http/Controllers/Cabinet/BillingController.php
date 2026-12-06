<?php

namespace App\Http\Controllers\Cabinet;

use App\Http\Controllers\Controller;
use App\Demo\DemoInvoices;

class BillingController extends Controller
{
    public function index()
    {
        return view('pages.cabinet.billing.index', ['invoices' => DemoInvoices::all()]);
    }

    public function result()
    {
        $status = request('status', 'success');
        return view('pages.cabinet.billing.result', compact('status'));
    }
}