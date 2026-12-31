<?php
use App\Http\Controllers\AdminController as A;
use App\Http\Controllers\ExtraController as E;
use App\Http\Controllers\HelpdeskController as H;
use App\Http\Controllers\TeamController as T;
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
    Route::patch('/tickets/{ticket}/assign', [A::class,'assign'])->name('tickets.assign');
    Route::get('/tickets/{ticket}/attachment',[E::class,'attachment'])->name('tickets.attachment');
    Route::patch('/tickets/{tickets}/rate',[E::class,'rate'])->name('tickets.rate');
    Route::post('/solutions',[E::class,'storesolution'])->name('solutions.store');
    Route::get('/solutions',[E::class,'solutions'])->name('solutions');
    Route::get('/report',[E::class,'report'])->name('report');
    Route::get('/team',[T::class,'index'])->name('team');
    Route::post('/team/notes',[T::class,'note'])->name('team.note');
    Route::post('/team/leave',[T::class,'leave'])->name('team.leave');
    Route::patch('/tickets/{ticket}/respond',[T::class,'respond'])->name('tickets.respond');
    Route::get('/rotations',[H::class,'rotations'])->name('rotations.index');
    Route::post('/rotations',[H::class,'generate'])->name('rotations.generate');
    Route::get('/dashboard',[A::class,'dashboard'])->name('dashboard');
    Route::get('/people',[A::class,'people'])->name('people');
    Route::post('/people',[A::class,'storeUser'])->name('people.store');
    Route::patch('/people/{user}',[A::class,'resetPassword'])->name('people.password');
    Route::post('/departments',[A::class,'storeDepartment'])->name('departments.store');
});