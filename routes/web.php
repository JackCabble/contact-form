<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\CmsEnquiryController;

Route::prefix('/contact')->group(function(){
        Route::get('/', [EnquiryController::class, 'create']);
        Route::post('/', [EnquiryController::class, 'store']);
});

Route::prefix('/admin/contact')->group(function(){
        Route::get('/', [CmsEnquiryController::class, 'index']);
        Route::prefix('/{enquiry}')->group(function(){
            Route::get('/', [CmsEnquiryController::class, 'edit']);
            Route::patch('/', [CmsEnquiryController::class, 'update']);
        });
});