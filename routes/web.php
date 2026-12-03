<?php

use App\Models\Course;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

// Route::view('/', 'welcome')->name('home');

// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::view('dashboard', 'dashboard')->name('dashboard');
// });

// require __DIR__.'/settings.php';



Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home', ['name' => 'Ahonn']);
});

Route::get('/dashboard', function () {
    return view('dashboard', ['title' => 'Hello' ,'posts' => Course::all()]);
});

Route::get('/schedule/{slug}', function($slug) {

    $course = Course::find($slug);

    return view('schedule_single', ['title' => 'Single Post', 'post' => $course]);
});

Route::get('/schedule', function () {
    return view('schedule', ['title' => 'Organize Your Schedule']);
});

Route::get('/tasks', function () {
    return view('tasks', ['title' => 'Organize Your Tasks']);
});



