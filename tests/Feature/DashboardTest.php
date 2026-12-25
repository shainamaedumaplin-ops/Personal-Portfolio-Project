<?php

use App\Models\Project;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $user->forceFill(['role' => 'owner'])->save();
    $this->actingAs($user);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('projectsCount', 0)
            ->where('skillsCount', 4)
            ->where('lastUpdated', 'No updates yet')
            ->where('messagesCount', 0),
        );
});

test('the dashboard shows dynamic project counts and latest update', function () {
    $user = User::factory()->create();
    $user->forceFill(['role' => 'owner'])->save();
    $this->actingAs($user);

    Project::query()->create([
        'title' => 'Portfolio',
        'description' => 'A portfolio project.',
        'category' => 'PORTFOLIO',
        'url' => 'https://example.com',
        'tech_stack' => ['Vue'],
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('projectsCount', 1)
            ->where('skillsCount', 4)
            ->where('lastUpdated', 'Today')
            ->where('messagesCount', 0),
        );
});

test('the dashboard shows the total number of contact messages', function () {
    $user = User::factory()->create();
    $user->forceFill(['role' => 'owner'])->save();
    $this->actingAs($user);

    \App\Models\ContactMessage::query()->create([
        'name' => 'A Visitor',
        'email' => 'visitor@example.com',
        'message' => 'A portfolio inquiry.',
    ]);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard')
            ->where('messagesCount', 1)
            ->where('unreadMessagesCount', 1),
        );
});

test('authenticated non-owners are forbidden from the dashboard', function () {
    $this->actingAs(User::factory()->create());

    $this->get(route('dashboard'))->assertForbidden();
});

test('public homepage remains available to guests', function () {
    $this->get(route('home'))->assertOk();
});
