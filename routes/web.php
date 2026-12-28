<?php
use App\Http\Controllers\HelpdeskController as H;
use Illuminate\Support\Facades\Route;

Route::redirect('/','/tickets');
Route::view('/login','auth.login')->name('login')->middleware('guest');
Route::post('/login',[H::class,'login'])->middleware('throttle:5,1');

Route::middleware('auth')->group(function() {
    Route::post('/logout',[H::class,'logout'])->name('logout');
    Route::get('/tickets',[H::class,'index'])->name('tickets.index');
    Route::post('/tickets',[H::class,'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}',[H::class,'show'])->name('tickets.show');
    Route::patch('/tickets/{ticket}',[H::class,'update'])->name('tickets.update');
    Route::get('/rotations',[H::class,'rotations'])->name('rotations.index');
    Route::post('/rotations',[H::class,'generate'])->name('rotations.generate');
});