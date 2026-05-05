<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function showHome() {
        return view('welcome.home');
    }

    public function showAbout() {
        return view('welcome.about');
    }

    public function showContact() {
        return view('welcome.contact');
    }

}
