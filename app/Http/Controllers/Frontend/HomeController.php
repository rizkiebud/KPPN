<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\{Slider, Service, Project, Team, Testimonial, Post, Client, CompanyInfo};
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'sliders' => Slider::active()->ordered()->get(),
            'services' => Service::active()->ordered()->take(6)->get(),
            'projects' => Project::active()->featured()->ordered()->take(6)->get(),
            'testimonials' => Testimonial::active()->ordered()->take(6)->get(),
            'posts' => Post::published()->latest()->take(3)->get(),
            'clients' => Client::active()->ordered()->get(),
            'companyInfo' => CompanyInfo::first(),
        ];

        return view('frontend.home', $data);
    }
}
