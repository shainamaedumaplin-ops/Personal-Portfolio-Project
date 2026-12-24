<?php

use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function createPortfolioOwner(): User
{
    $owner = User::factory()->create();
    $owner->forceFill(['role' => 'owner'])->save();

    return $owner;
}

test('guests are redirected to login from project management', function () {
    $project = Project::query()->create([
        'title' => 'Private project',
        'description' => 'Project details.',
        'category' => 'Web',
        'url' => null,
    ]);

    $this->get(route('manage.projects.index'))
        ->assertRedirect(route('login'));

    $this->post(route('manage.projects.store'), [])
        ->assertRedirect(route('login'));
    $this->put(route('manage.projects.update', $project), [])
        ->assertRedirect(route('login'));
    $this->delete(route('manage.projects.destroy', $project))
        ->assertRedirect(route('login'));
});

test('authenticated non-owners are forbidden from project management', function () {
    $project = Project::query()->create([
        'title' => 'Private project',
        'description' => 'Project details.',
        'category' => 'Web',
        'url' => null,
    ]);

    $this->actingAs(User::factory()->create());

    $this->get(route('manage.projects.index'))->assertForbidden();
    $this->post(route('manage.projects.store'), [])->assertForbidden();
    $this->put(route('manage.projects.update', $project), [])->assertForbidden();
    $this->delete(route('manage.projects.destroy', $project))->assertForbidden();
});

test('the owner can access and manage projects', function () {
    $this->actingAs(createPortfolioOwner());

    $this->get(route('manage.projects.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('projects/Index')
            ->has('projects', 0),
        );

    $this->post(route('manage.projects.store'), [
        'title' => 'Portfolio',
        'description' => 'Portfolio project description',
        'category' => ' web ',
        'url' => 'https://example.com',
        'tech_stack' => ' HTML, CSS, , JavaScript ',
    ])->assertRedirect(route('manage.projects.index'));

    $project = Project::query()->firstOrFail();
    expect($project->category)->toBe('WEB')
        ->and($project->url)->toBe('https://example.com')
        ->and($project->tech_stack)->toBe(['HTML', 'CSS', 'JavaScript']);

    $this->get(route('manage.projects.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('projects.0.url', 'https://example.com')
            ->where('projects.0.tech_stack', ['HTML', 'CSS', 'JavaScript']),
        );

    $this->put(route('manage.projects.update', $project), [
        'title' => 'Updated portfolio',
        'description' => 'Updated project description',
        'category' => 'Portfolio',
        'url' => null,
        'tech_stack' => [' GitHub ', '', 'Vue'],
    ])->assertRedirect(route('manage.projects.index'))
        ->assertSessionHasNoErrors();
    $this->assertDatabaseHas('projects', [
        'id' => $project->id,
        'title' => 'Updated portfolio',
    ]);
    expect($project->fresh()->category)->toBe('PORTFOLIO')
        ->and($project->fresh()->tech_stack)->toBe(['GitHub', 'Vue']);

    $this->delete(route('manage.projects.destroy', $project))
        ->assertRedirect(route('manage.projects.index'));
    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});

test('project validation rejects a missing title without saving', function () {
    $this->actingAs(createPortfolioOwner());

    $this->post(route('manage.projects.store'), [
        'title' => '',
        'description' => 'A project without a title',
        'category' => 'Web',
        'url' => null,
    ])->assertSessionHasErrors('title');

    expect(Project::query()->count())->toBe(0);
});

test('the public portfolio receives only saved projects when the database is empty', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->has('projects', 0),
        );
});

test('the public portfolio displays saved projects without authentication', function () {
    $olderProject = Project::query()->create([
        'title' => 'Earlier project',
        'description' => 'An older project description.',
        'category' => 'Web',
        'url' => null,
        'tech_stack' => ['Earlier'],
    ]);
    $olderProject->forceFill(['created_at' => now()->subDay()])->save();

    Project::query()->create([
        'title' => 'Latest portfolio project',
        'description' => 'The newest project description.',
        'category' => 'Web',
        'url' => null,
        'tech_stack' => ['Latest'],
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('profile.name', 'Shaina Mae Dumaplin')
            ->where('profile.introduction', 'Passionate about learning, solving problems, and creating simple and useful digital experiences.')
            ->has('profile.skills', 4)
            ->has('projects', 2)
            ->where('projects.0.title', 'Latest portfolio project'),
        );
});

test('the public portfolio supplies each saved project tech stack and url', function () {
    $projects = [
        [
            'title' => 'Personal Portfolio Website',
            'description' => 'A personal website showcasing my background, skills, and projects.',
            'category' => 'Web',
            'url' => 'https://portfolio.example',
            'tech_stack' => ['HTML', 'CSS'],
        ],
        [
            'title' => 'Library Management System',
            'description' => 'An application that enables users to browse, search, and instantly download a wide range of digital books anytime, anywhere.',
            'category' => 'Web',
            'url' => null,
            'tech_stack' => ['HTML', 'CSS'],
        ],
        [
            'title' => 'Altar Server Attendance Checker',
            'description' => 'A web-based system for managing altar server recruitment applicants and attendance.',
            'category' => 'Web',
            'url' => null,
            'tech_stack' => ['HTML', 'CSS', 'JavaScript', 'GitHub'],
        ],
    ];

    foreach ($projects as $index => $attributes) {
        $project = Project::query()->create($attributes);
        $project->forceFill(['created_at' => now()->addMinutes($index)])->save();
    }

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('projects', 3)
            ->where('projects.0.title', 'Altar Server Attendance Checker')
            ->where('projects.0.tech_stack', ['HTML', 'CSS', 'JavaScript', 'GitHub'])
            ->where('projects.1.title', 'Library Management System')
            ->where('projects.1.tech_stack', ['HTML', 'CSS'])
            ->where('projects.2.title', 'Personal Portfolio Website')
            ->where('projects.2.tech_stack', ['HTML', 'CSS'])
            ->where('projects.2.url', 'https://portfolio.example'),
        );
});

test('the portfolio owner can be safely assigned to an existing account', function () {
    $existingOwner = createPortfolioOwner();
    $newOwner = User::factory()->create(['email' => 'next-owner@example.com']);

    $this->artisan('portfolio:assign-owner', ['email' => $newOwner->email])
        ->expectsConfirmation(
            "Assign owner access to {$newOwner->email}? This will revoke it from other accounts.",
            'yes',
        )
        ->assertExitCode(0);

    expect($newOwner->fresh()->isOwner())->toBeTrue();
    expect($existingOwner->fresh()->isOwner())->toBeFalse();
});
