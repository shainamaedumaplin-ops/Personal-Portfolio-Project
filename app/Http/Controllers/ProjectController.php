<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('projects/Index', [
            'projects' => Project::query()->latest()->get()->map(static fn (Project $project): array => [
                'id' => $project->id,
                'title' => $project->title,
                'description' => $project->description,
                'category' => $project->category,
                'url' => $project->url,
                'tech_stack' => $project->tech_stack ?? [],
            ]),
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project added successfully.']);

        return to_route('manage.projects.index');
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project updated successfully.']);

        return to_route('manage.projects.index');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project deleted successfully.']);

        return to_route('manage.projects.index');
    }
}
