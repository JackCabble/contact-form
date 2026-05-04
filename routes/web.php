<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnquiryController;

use App\Services\ContactService;

Route::get('/', function () {
    return view('welcome');
});



Route::prefix('/contact')->group(function(){
        Route::get('/', [EnquiryController::class, 'create']);
        Route::post('/', [EnquiryController::class, 'store']);
});

Route::get('/admin/contact', function () {
    return view('admin.contact');
});