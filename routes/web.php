<?php

use Illuminate\Support\Facades\Route;
use App\Models\Rule;
use App\Http\Controllers\ExpertSystemController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-mongo', function () {
    return Rule::count();
});

Route::get('/ping', function(){
    return 'OK';
});

Route::get('/kelayakan', [ExpertSystemController::class, 'form']);

Route::post('/kelayakan', [ExpertSystemController::class, 'process']);
