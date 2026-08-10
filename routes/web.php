<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;





// personal-site. com => welcome
// personal-site. /contacto => contact
// personal-site. com /blog => blog
// personal-site. com /nosotros => about

Route::view('/','welcome')->name('home');
Route::view('contacto','contact')->name('contacto');
Route::view('nosotros','about')->name('about');
// Route::get('blog', [PostController::class, 'index'])->name('posts.index');
// Route::post('blog', [PostController::class, 'store'])->name('posts.store');

// Route::get('blog/create', [PostController::class, 'create'])->name('posts.create');
// Route::get('blog/{post}', [PostController::class, 'show'])->name('posts.show');
// Route::get('blog/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
// Route::PATCH('blog/{post}', [PostController::class, 'update'])->name('posts.update');
// Route::DELETE('blog/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

// Todas esas rutas son equivalentes a esto:
Route::resource('blog', PostController::class, [
    'names' => 'posts',
    'parameters' => ['blog' => 'post']
]);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'password.confirm'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
require __DIR__.'/auth.php';