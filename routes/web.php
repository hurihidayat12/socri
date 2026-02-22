<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SocController;


//code default laravel | code awal laravel

// Route::get('/', function () {
//     return view('welcome');
// });


// update dan tambah sendiri by huri@huri


Route::get('/soc', [SocController::class , 'dashboard']);
Route::post('/soc/ip', [SocController::class , 'checkIp']);
Route::post('/soc/domain', [SocController::class , 'getDomain']);
Route::post('/soc/hash', [SocController::class , 'getFile']);