<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/', function () {
    return redirect()->route('estudiantes.index');
});
Route::get('estudiantes', 'EstudianteController@index')->name('estudiantes.index');
Route::get('estudiantes/create', 'EstudianteController@create')->name('estudiantes.create');
Route::post('estudiantes', 'EstudianteController@store')->name('estudiantes.store');
