<?php

namespace App\Http\Controllers\clients;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() {
        $tours = Tour::get();
        return view('client.home', compact('tours'));
    }
    public function about() {
        return view('client.about');
    }
    public function tours() {
        return view('client.tours');
    }
    public function travelGuide() {
        return view('client.travel-guide');
    }
    public function destination() {
        return view('client.destination');
    }
    public function blog() {
        return view('client.blog');
    }
    public function contact() {
        return view('client.contact');
    }
    public function faqs() {
        return view('client.faqs');
    }
    public function login() {
        return view('client.login');
    }
}
