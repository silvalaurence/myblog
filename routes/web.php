<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('home');

Route::get('/welcome', [WelcomeController::class, 'index'])->name('welcome');

Route::get('/helloworld', [WelcomeController::class, 'index'])->name('helloworld');

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();
    $onlyMine = $request->query('feed') === 'mine';
    $posts = Post::query()
        ->with('user:id,name')
        ->when($onlyMine, fn ($query) => $query->where('user_id', $user->id))
        ->latest()
        ->orderByDesc('id')
        ->paginate(10)
        ->appends($onlyMine ? ['feed' => 'mine'] : []);

    return view('dashboard', [
        'user' => $user,
        'posts' => $posts,
        'onlyMine' => $onlyMine,
        'totalPosts' => $onlyMine ? Post::count() : $posts->total(),
        'myPosts' => $onlyMine ? $posts->total() : $user->posts()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('posts', PostController::class);
});

require __DIR__.'/auth.php';
