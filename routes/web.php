<?php

use App\Http\Controllers\GstBillsController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\PartiesController;
use App\Models\GstBills;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/',[AuthController::class,'login']);
Route::post('/',[AuthController::class,'login_post']);

Route::get('register',[AuthController::class,'register']);
Route::post('register',[AuthController::class,'register_post']);

Route::get('forgot-password',[AuthController::class,'forgot_password']);


Route::group(['middleware' => 'admin'], function(){
    
    Route::get('admin/dashboard',[DashboardController::class,'dashboard']);

    Route::get('admin/parties-type',[PartiesController::class,'parties_type_list']);

    Route::get('admin/parties-type/add',[PartiesController::class,'parties_type_add']);
    Route::post('admin/parties-type/add',[PartiesController::class,'parties_type_store']);
    
    Route::get('admin/parties-type/edit/{id}',[PartiesController::class,'parties_type_edit']);
    Route::post('admin/parties-type/edit/{id}',[PartiesController::class,'parties_type_update']);
    
    Route::get('admin/parties-type/delete/{id}',[PartiesController::class,'parties_type_delete']);

    Route::get('admin/parties-type/pdf_create',[PartiesController::class,'parties_type_pdf_create']);
    Route::get('admin/parties-type/pdf_single/{id}',[PartiesController::class,'parties_type_pdf_single']);
    
    
    Route::get('admin/parties',[PartiesController::class,'parties']);
    
    Route::get('admin/parties/add',[PartiesController::class,'parties_add']);
    Route::post('admin/parties/add',[PartiesController::class,'parties_store']);
    
    Route::get('admin/parties/edit/{id}',[PartiesController::class,'parties_edit']);
    Route::post('admin/parties/edit/{id}',[PartiesController::class,'parties_update']);
    
    Route::get('admin/parties/delete/{id}',[PartiesController::class,'parties_delete']);
    
    Route::get('admin/parties/pdf_create',[PartiesController::class,'parties_pdf_create']);
    Route::get('admin/parties/pdf_single/{id}',[PartiesController::class,'parties_pdf_single']);

    Route::get('admin/parties/view/{id}',[PartiesController::class,'parties_view']);
    

    Route::get('admin/gst_bills',[GstBillsController::class,'gst_bills']);

    Route::get('admin/gst_bills/add',[GstBillsController::class,'gst_bills_add']);
    Route::post('admin/gst_bills/add',[GstBillsController::class,'gst_bills_store']);

    Route::get('admin/gst_bills/edit/{id}',[GstBillsController::class,'gst_bills_edit']);
    Route::post('admin/gst_bills/edit/{id}',[GstBillsController::class,'gst_bills_update']);

    Route::get('admin/gst_bills/delete/{id}',[GstBillsController::class,'gst_bills_delete']);

    Route::get('admin/gst_bills/view/{id}',[GstBillsController::class,'gst_bills_view']);


    Route::get('admin/my_account',[MyAccountController::class,'my_account']);

    Route::post('admin/my_account/update',[MyAccountController::class,'my_account_update']);
});

Route::get('logout',[AuthController::class,'logout']);
