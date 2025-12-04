<?php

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

// No API authentication routes or protected routes here anymore
// as Sanctum is not being used and ApiAuthController was removed.

// Example of a public API route (if needed)
// Route::get('/status', function () {
//     return response()->json(['status' => 'API is running']);
// });