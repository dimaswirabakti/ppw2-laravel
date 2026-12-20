<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\ProfileController;
use App\Http\Controllers\Panel\ProjectController as PanelProjectController;
use App\Http\Controllers\Panel\ProjectImageController;
use App\Http\Controllers\Panel\TrashedProjectController;
use App\Http\Controllers\Public\AboutController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('proyek', [ProjectController::class, 'index'])->name('projects.index');
Route::get('proyek/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('tentang', AboutController::class)->name('about');
Route::get('kontak', [ContactController::class, 'create'])->name('contact.create');
Route::post('kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('masuk', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('masuk', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');
    Route::get('daftar', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('daftar', [RegisteredUserController::class, 'store'])->middleware('throttle:register');
});

Route::post('keluar', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('panel')->name('panel.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('projects', PanelProjectController::class)->except('show');
    Route::resource('projects.images', ProjectImageController::class)->only(['store', 'update', 'destroy'])->scoped();
    Route::resource('trashed-projects', TrashedProjectController::class)
        ->only(['index', 'update', 'destroy'])
        ->parameters(['trashed-projects' => 'project'])
        ->withTrashed(['update', 'destroy']);

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('skills', SkillController::class)->only(['index', 'edit', 'update']);
    Route::resource('experiences', ExperienceController::class)->except('show');
    Route::resource('educations', EducationController::class)->except('show');
    Route::resource('messages', MessageController::class)->only(['index', 'show', 'destroy']);
});
