<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserCompanyController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});




// ---------------- USERS API ----------------
Route::get('/users', [UserController::class, 'index']);   
// Get ALL users

Route::get('/users/{id}', [UserController::class, 'show']); 
// Get a SINGLE user by ID

Route::post('/users', [UserController::class, 'store']);    
// Create (store) a NEW user

Route::put('/users/{id}', [UserController::class, 'update']); 
// Update an EXISTING user by ID

Route::delete('/users/{id}', [UserController::class, 'destroy']); 
// Delete a user by ID

Route::post('/users/{id}/upload-image', [UserController::class, 'uploadImage']); 
// Upload an IMAGE for a user


// ---------------- COMPANY API ----------------
Route::apiResource('companies', UserCompanyController::class);  
// RESTful APIs for Company (index, show, store, update, destroy)


// ---------------- CUSTOM API ----------------
Route::get('/usercompanydetails', [UserCompanyController::class, 'userCompanyDetails']);  
// Get ALL users along with their COMPANY details



