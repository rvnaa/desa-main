<?php

use Illuminate\Support\Facades\Route;

// landing pages routes
Route::get('/', 'App\Http\Controllers\Frontend\HomeController@index');


Route::resource('/galeri', 'App\Http\Controllers\Frontend\GalleryController');
Route::resource('/berita', 'App\Http\Controllers\Frontend\ArticleController');
Route::resource('/pengumuman', 'App\Http\Controllers\Frontend\AnnouncementController');
Route::resource('/umkm', 'App\Http\Controllers\Frontend\MerchandiseController');

Route::get('/perlombaan', 'App\Http\Controllers\Backend\CompetitionController@createviafrontend');

Route::get('/struktur-organisasi', function () {
    return view('pages.frontend.organizations.index');
});
Route::get('/kontak', function () {
    return view('pages.frontend.contact.index');
});

Route::get('/tentang', function () {
    return view('pages.frontend.about.index');
});

Route::prefix('dashboard')
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/', function () {
            return view('pages.backend.index');
        })->name('dashboard');
        Route::resource('members', 'App\Http\Controllers\Backend\MemberController');
        Route::resource('articles', 'App\Http\Controllers\Backend\ArticleController');
        Route::resource('galleries', 'App\Http\Controllers\Backend\GalleryController');
        Route::resource('merchandises', 'App\Http\Controllers\Backend\MerchandiseController');
        Route::resource('announcements', 'App\Http\Controllers\Backend\AnnouncementController');
        Route::resource('competitions', 'App\Http\Controllers\Backend\CompetitionController');
        Route::resource('active-competitions', 'App\Http\Controllers\Backend\ActiveCompetitionController');
    });

require __DIR__ . '/auth.php';
