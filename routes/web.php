<?php

use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberRiskScoreController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
Route::get('/members/{member}/risk-score', MemberRiskScoreController::class)->name('members.risk-score');
