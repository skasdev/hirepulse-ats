<?php

use App\Http\Controllers\RecruitmentController;
use Illuminate\Support\Facades\Route;

// Public Application Portal
Route::get('/', fn () => redirect('/apply'));
Route::get('/apply', [RecruitmentController::class, 'showApplyForm']);
Route::post('/apply', [RecruitmentController::class, 'submitApplication']);

// HR Dashboard & Auth Gate
Route::get('/dashboard', [RecruitmentController::class, 'dashboard']);
Route::post('/hr/login', [RecruitmentController::class, 'verifyPin']);
Route::post('/hr/lock', [RecruitmentController::class, 'lock']);

// Candidates & Pipeline Actions
Route::post('/candidates', [RecruitmentController::class, 'storeCandidate']);
Route::patch('/candidates/{candidate}/stage', [RecruitmentController::class, 'updateStage']);
Route::post('/candidates/{candidate}/logs', [RecruitmentController::class, 'storeLog']);
Route::get('/candidates/{candidate}/report', [RecruitmentController::class, 'report']);
Route::delete('/candidates/{candidate}', [RecruitmentController::class, 'destroyCandidate']);

// Job Openings Manager
Route::post('/jobs', [RecruitmentController::class, 'storeJob']);
Route::delete('/jobs/{job}', [RecruitmentController::class, 'destroyJob']);