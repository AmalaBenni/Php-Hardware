<?php

use Illuminate\Support\Facades\Route;
use Workdo\Grn\Http\Controllers\GrnController;

Route::group(['middleware' => ['web', 'auth', 'verified']], function () {

    // GRN main pages
    Route::resource('grn', GrnController::class);

    // ✅ AJAX: load PO details by PO number
    Route::get('grn/get-po/{poNumber}', [GrnController::class, 'getPoByNumber'])
        ->name('grn.get.po');
});
