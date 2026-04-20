<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomePageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::get('/statistics', [HomePageController::class, 'index']);

Route::post('login', LoginController::class);
Route::post('/get-one-id-token', [\App\Http\Controllers\Auth\OneIdAuthController::class, 'getOneIdUserAuth']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    $user = $request->user()->load('roles', 'tuman', 'viloyat', 'maxalla', 'university', 'roles');
    return response()->json(['data' => $user], 200);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('regions', \App\Http\Controllers\ViloyatController::class);
    Route::apiResource('districts', \App\Http\Controllers\TumanController::class);
    Route::apiResource('maxalla', \App\Http\Controllers\MaxallaController::class);
    Route::apiResource('roles', \App\Http\Controllers\RoleController::class);
    Route::apiResource('users', \App\Http\Controllers\UserController::class);
    Route::apiResource('universities', \App\Http\Controllers\UniversityController::class);
    Route::apiResource('students', \App\Http\Controllers\StudentController::class);
    Route::apiResource('dean-office', \App\Http\Controllers\DeanOfficeController::class);
    Route::apiResource('university-faculties', \App\Http\Controllers\UniversityFacultyController::class);
    Route::post('/get-pinfl-integrations', [\App\Http\Controllers\StudentController::class, 'getPinflIntegrations']);
    Route::post('/export-students-excel', [\App\Http\Controllers\ExportsController::class, 'exportStudents']);
});



// Viloyat, tuman, maxalla danniylarini excel fayldan o'qib bazaga yozadi agar baza pustoy bo'lsa ishlatilsin
//Route::get('/get-viloyat-collection', [\App\Http\Controllers\ExtractTumanExcelController::class, 'index']);
Route::get('/get-student-excel-extraction', [\App\Http\Controllers\ExtractStudentExcelController::class, 'index']);
Route::get('/get-extract-institutions', [\App\Http\Controllers\ExtractOtmExcelController::class, 'index']);
Route::get('/test-job-history', [\App\Http\Controllers\TestsController::class, 'testJobHistory']);
Route::get('/start-student-job', [\App\Http\Controllers\TestsController::class, 'startStudentJob']);
