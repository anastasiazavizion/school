<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\PackageController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('teachers', TeacherController::class);
Route::apiResource('students', StudentController::class);
Route::get('languages', [LanguageController::class, 'index']);
Route::post('students/{student}/deposit', [StudentController::class, 'deposit']);

Route::middleware('guest')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function(){

Route::post('/payment/create-intent', [
    PaymentController::class,
    'createIntent'
]);

Route::get('/packages', [PackageController::class, 'index']);
});


Route::post('/stripe/webhook', [
    StripeWebhookController::class,
    'handle'
]);
