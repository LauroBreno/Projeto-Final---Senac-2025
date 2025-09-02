<?php

use App\Http\Controllers\AdmController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home;
use App\Http\Controllers\LoginController;
use App\Http\Middleware\Autenticacao;

Route::get('/', [Home::class, 'index'])->name('home.index');
Route::get('/pesquisa', [Home::class, 'pesquisa'])->name('home.pesquisa');
Route::post('/pesquisa/filtro', [Home::class, 'filtro'])->name('home.filtro');
Route::get('/pi/{id}', [Home::class, 'pi'])->name('home.pi');


Route::middleware(Autenticacao::class)->group(function () {
    Route::get('/adicionar', [AdmController::class, 'adicionar'])->name('adm.adicionar');
    Route::post('/adicionar', [AdmController::class, 'store'])->name('adm.store');
});


Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'logar'])->name('logar');
Route::get('/logout', [LoginController::class, 'destroy'])->name('logout');
