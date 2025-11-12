<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\{
    DashboardController,
    CompanyInfoController,
    ServiceController as AdminServiceController,
    ProjectController as AdminProjectController,
    TeamController as AdminTeamController,
    TestimonialController,
    PostController as AdminPostController,
    SliderController,
    ClientController,
    CertificateController
};
use App\Http\Controllers\Frontend\{
    HomeController,
    AboutController,
    ServiceController as FrontendServiceController,
    ProjectController as FrontendProjectController,
    TeamController as FrontendTeamController,
    PostController as FrontendPostController,
    ContactController
};
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/services', [FrontendServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [FrontendServiceController::class, 'show'])->name('services.show');
Route::get('/projects', [FrontendProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [FrontendProjectController::class, 'show'])->name('projects.show');
Route::get('/team', [FrontendTeamController::class, 'index'])->name('team');
Route::get('/blog', [FrontendPostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [FrontendPostController::class, 'show'])->name('blog.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('company-info', CompanyInfoController::class)->except(['show', 'destroy']);
    Route::resource('services', AdminServiceController::class);
    Route::resource('projects', AdminProjectController::class);
    Route::resource('team', AdminTeamController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('posts', AdminPostController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('certificates', CertificateController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
