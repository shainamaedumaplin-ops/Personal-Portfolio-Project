<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Welcome', [
            'profile' => config('portfolio.profile'),
            'projects' => Project::query()->latest()->get()->map(function (Project $project): array {
                return [
                    'id' => $project->id,
                    'title' => $project->title,
                    'description' => $project->description,
                    'category' => $project->category,
                    'url' => $project->url,
                    'tech_stack' => $project->tech_stack ?? [],
                ];
            }),
        ]);
    }
}
