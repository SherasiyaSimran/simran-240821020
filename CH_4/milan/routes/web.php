<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpController;
use App\Http\Controllers\StdController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/first', function () {
    return view('first');
});

Route::get('/home', function () {
    return view('home');
});
Route::get('/aboutus', function () {
    return view('aboutus');
});

Route::get('/contectus', function () {
    return view('contectus');
});

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/product', function () {
    return view('product');
});

Route::get('/save', function () {
    return view('insert',['val'=>'']);
});
Route::post('/save',[EmpController::class, 'store']);

Route::get('/std', function () {
    return view('std',['val'=>'']);
});
Route::post('/std',[EmpController::class, 'store']);