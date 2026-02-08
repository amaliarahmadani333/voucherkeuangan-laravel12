<?php
use Illuminate\Support\Facades\Route;

Route::get('/vouchers/create', fn() => view('vouchers.create'));
Route::get('/reports', fn() => view('reports.index'));
Route::get('/approvals', fn() => view('approvals.index'));


