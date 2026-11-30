<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommitteeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\RegistrationController;
use App\Models\Committee;
use App\Models\Event;
use App\Models\Participant;
use App\Models\Registration;
use Illuminate\Support\Facades\Route;

// redirect root path to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// guest-only authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// protected application routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // dashboard summary page
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalEvents' => Event::count(),
            'totalCommittees' => Committee::count(),
            'totalParticipants' => Participant::count(),
            'totalRegistrations' => Registration::count(),
        ]);
    })->name('dashboard');

    // resource routes for all four crud modules
    Route::resource('events', EventController::class);
    Route::resource('committees', CommitteeController::class);
    Route::resource('participants', ParticipantController::class);
    Route::resource('registrations', RegistrationController::class);
});
