<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        return view('pages.public.home');
    }

    public function storeLead(Request $request): RedirectResponse
    {
        // Демо: honeypot
        if ($request->filled('_hp')) {
            return back();
        }

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'phone'       => ['required', 'string', 'max:32'],
            'city'        => ['required', 'string', 'max:80'],
            'clinic_name' => ['required', 'string', 'max:160'],
            'url'         => ['nullable', 'url', 'max:255'],
            'updates'     => ['nullable', 'array'],
            'updates.*'   => ['string', 'in:Отзывы,Соцсети,Карты,Сайт,SEO'],
            'consent'     => ['accepted'],
        ], [
            'name.required'        => 'Как к вам обращаться?',
            'phone.required'       => 'Оставьте телефон для связи.',
            'city.required'        => 'Укажите город.',
            'clinic_name.required' => 'Как называется клиника?',
            'url.url'              => 'Ссылка должна начинаться с http:// или https://',
            'consent.accepted'     => 'Без согласия на обработку ПД мы не можем принять заявку.',
        ]);

        return redirect()
            ->route('landing')
            ->with('lead_sent', true)
            ->withFragment('lead-form');
    }
}