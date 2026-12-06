<?php

namespace App\Http\Controllers;

class AuthPageController extends Controller
{
    public function login()    { return view('pages.auth.login'); }
    public function register() { return view('pages.auth.register'); }
    public function forgot()   { return view('pages.auth.forgot'); }
    public function reset(string $token) { return view('pages.auth.reset', compact('token')); }
    public function invite(string $token) { return view('pages.auth.invite', compact('token')); }
}