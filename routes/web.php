<?php
 
use App\Http\Controllers\HelloWorldController;
use Illuminate\Support\Facades\Route;
 
Route::get('/', function () {
    return view('welcome');
});
 
Route::controller(HelloWorldController::class)
->prefix('/hello-world')
->name('hello-world.')
->group(static function () {
Route::get('', 'show')
->name('show');
});