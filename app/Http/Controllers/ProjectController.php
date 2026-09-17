<?php

namespace App\Http\Controllers;

use App\Models\Project;

class ProjectController extends Controller
{
    public function index()
    {
        return view('pages.projects.index', [
            'featuredProjects' => Project::featured()->with('service')->orderBy('created_at', 'desc')->get(),
            'projects' => Project::with('service')->orderBy('created_at', 'desc')->get(),
        ]);
    }

    public function show(Project $project)
    {
        $project->load('service');

        return view('pages.projects.show', [
            'project' => $project,
            'otherProjects' => Project::whereKeyNot($project->getKey())
                ->with('service')
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),
        ]);
    }
}
