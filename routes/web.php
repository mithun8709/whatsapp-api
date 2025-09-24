<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/campaigns',[CampaignController::class,'index'])->name('campaigns.index');
Route::get('/campaigns/create',[CampaignController::class,'create'])->name('campaigns.create');
Route::post('/campaigns/store',[CampaignController::class,'store'])->name('campaigns.store');
Route::get('/campaigns/{id}',[CampaignController::class,'show'])->name('campaigns.show');
Route::post('/campaigns/{id}/send',[CampaignController::class,'sendAll'])->name('campaigns.sendAll');

Route::get('/contacts/create/{campaign_id}',[ContactController::class,'create'])->name('contacts.create');
Route::post('/contacts/store',[ContactController::class,'store'])->name('contacts.store');