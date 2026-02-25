<?php

use Illuminate\Support\Facades\Route;
use Workdo\Po\Http\Controllers\PoController;
use Workdo\Po\Http\Controllers\VendorInvoiceController;


Route::group(['middleware' => ['web']], function () {
    Route::get('dashboard/po', [PoController::class, 'dashboard'])->name('po.dashboard');
   Route::get('po/{id}/send', [PoController::class, 'send'])->name('po.send');
Route::get('po/{id}/download', [PoController::class, 'download'])->name('po.download');

    Route::resource('po', PoController::class);
    Route::get('vendor/purchase-orders', [PoController::class, 'vendorIndex'])
    ->name('vendor.po.index');
    Route::get('vendor/purchase-orders/{id}', [PoController::class, 'vendorShow'])
    ->name('vendor.po.show');

Route::post('vendor/purchase-orders/{id}/accept', [PoController::class, 'vendorAccept'])
    ->name('vendor.po.accept');

Route::post('vendor/po/{id}/reject', [PoController::class, 'vendorReject'])
    ->name('vendor.po.reject');


Route::get('vendor/invoice/create/{poId}', 
    [VendorInvoiceController::class, 'create'])
    ->name('vendor.invoice.create');



Route::get('vendor/invoice/{invoiceId}', [VendorInvoiceController::class, 'show'])
    ->name('vendor.invoice.show');
Route::post('vendor/invoice/store/{poId}', [VendorInvoiceController::class, 'store'])
    ->name('vendor.invoice.store');

    Route::get('vendor/invoice/{invoiceId}/download', [VendorInvoiceController::class, 'downloadPdf'])
    ->name('vendor.invoice.download');
Route::post('vendor/invoice/{invoiceId}/send', [VendorInvoiceController::class, 'send'])
    ->name('vendor.invoice.send');
Route::get('company/vendor-invoices', [VendorInvoiceController::class, 'companyIndex'])
    ->name('company.invoice.index');
Route::get('company/vendor-invoice/{invoiceId}', [VendorInvoiceController::class, 'companyShow'])
    ->name('company.invoice.show');
    Route::get('company/vendor-invoice/{invoiceId}/download', [VendorInvoiceController::class, 'companyDownloadPdf'])
    ->name('company.invoice.download');












});
