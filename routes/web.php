
<?php

use App\Http\Controllers\ProjectController;
use App\Http\Middleware\OwnerMiddleware;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::latest()->get(),
    ]);
})->name('home');

Route::middleware(['auth', 'verified', OwnerMiddleware::class])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});

require __DIR__.'/settings.php';
