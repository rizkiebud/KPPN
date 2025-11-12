<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Service, Project, Team, Post, Testimonial, Client, Certificate};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'services' => Service::count(),
            'projects' => Project::count(),
            'team_members' => Team::count(),
            'posts' => Post::count(),
            'testimonials' => Testimonial::count(),
            'clients' => Client::count(),
            'certificates' => Certificate::count(),
            'recent_projects' => Project::latest()->take(5)->get(),
            'recent_posts' => Post::latest()->take(5)->get(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
