<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\ApplicationStageController;



Route::middleware('guest')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/jobs', [LandingController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{job:slug}', [LandingController::class, 'show'])->name('jobs.show');
    Route::get('/login',  [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/admin/dashboard', function () {
        return view('admin.home');
    })->name('admin.dashboard');
    Route::get('/admin/perusahaan/request', [CompanyController::class, 'request']);
    Route::get('/admin/lowongan/kategori', [JobController::class, 'kategori']);
    Route::post('/admin/lowongan/kategori/create', [JobController::class, 'kategoriStore'])->name('lowongan.kategori.store');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::resource('perusahaan', CompanyController::class);
    Route::resource('lowongan', JobController::class);
    Route::resource('lowongan/kategori', JobCategoryController::class)->names('lowongan.kategori');
    Route::resource('lamaran/tahapan', ApplicationStageController::class)->names('lamaran.tahapan');
    Route::resource('lamaran', ApplicationController::class);
    Route::resource('kandidat', CandidateController::class);
});
