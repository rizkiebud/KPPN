<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::active();

        // Filter by status if provided
        if ($request->has('status') && in_array($request->status, ['planning', 'ongoing', 'completed'])) {
            $query->byStatus($request->status);
        }

        $projects = $query->ordered()->paginate(12);

        return view('frontend.projects', compact('projects'));
    }

    public function show($slug)
    {
        $project = Project::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedProjects = Project::active()
            ->where('id', '!=', $project->id)
            ->ordered()
            ->take(3)
            ->get();

        return view('frontend.project-detail', compact('project', 'relatedProjects'));
    }
}
