<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Projects/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'link' => 'nullable|url:http,https|max:255',
        ]);

        Project::create($validated);

        return redirect()->back();
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'technologies' => 'nullable|string|max:255',
            'image' => 'nullable|string|max:255',
            'link' => 'nullable|url:http,https|max:255',
        ]);

        $project->update($validated);

        return redirect()->back();
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->back();
    }
}
