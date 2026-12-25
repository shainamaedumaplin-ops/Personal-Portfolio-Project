<?php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Models\ContactMessage;
use App\Models\Project;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', PortfolioController::class)->name('home');
Route::post('contact', [ContactMessageController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'owner'])->group(function () {
    Route::get('dashboard', function () {
        $lastUpdatedAt = Project::query()->max('updated_at');
        $lastUpdated = 'No updates yet';

        if ($lastUpdatedAt !== null) {
            $updatedAt = Carbon::parse($lastUpdatedAt);
            $lastUpdated = $updatedAt->isToday()
                ? 'Today'
                : $updatedAt->format('M j, Y');
        }

        return Inertia::render('Dashboard', [
            'projectsCount' => Project::query()->count(),
            'skillsCount' => count(config('portfolio.profile.skills', [])),
            'lastUpdated' => $lastUpdated,
            'messagesCount' => ContactMessage::query()->count(),
        ]);
    })->name('dashboard');

    Route::get('manage/projects', [ProjectController::class, 'index'])->name('manage.projects.index');
    Route::post('manage/projects', [ProjectController::class, 'store'])->name('manage.projects.store');
    Route::put('manage/projects/{project}', [ProjectController::class, 'update'])->name('manage.projects.update');
    Route::delete('manage/projects/{project}', [ProjectController::class, 'destroy'])->name('manage.projects.destroy');

    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('messages/{message}/read', [ContactMessageController::class, 'markAsRead'])->name('messages.read');
});

require __DIR__.'/settings.php';
