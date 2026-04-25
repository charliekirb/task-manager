<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('login');
});

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $userId = Auth::id();

        $stats = DB::select('CALL sp_task_statistics(?)', [$userId]);

        $stats = ! empty($stats) ? $stats[0] : (object) [
            'total'       => 0,
            'pending'     => 0,
            'in_progress' => 0,
            'done'        => 0,
            'overdue'     => 0,
        ];

        return view('dashboard', compact('stats'));

    })->name('dashboard');

    // Tasks resource routes
    Route::resource('tasks', TaskController::class);

});

require __DIR__ . '/auth.php';