<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanTasController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\MenController;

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
    return view('welcome');
});

// Routes untuk Penjualan Tas
Route::get('/penjualan-tas', 'PenjualanTasController@index')->name('penjualanTas.index');
Route::get('/penjualan-tas/create', 'PenjualanTasController@create')->name('penjualanTas.create');
Route::post('/penjualan-tas/store', 'PenjualanTasController@store')->name('penjualanTas.store');
Route::get('/penjualan-tas/{id}/edit', 'PenjualanTasController@edit')->name('penjualanTas.edit');
Route::put('/penjualan-tas/{id}', 'PenjualanTasController@update')->name('penjualanTas.update');
Route::delete('/penjualan-tas/{id}', 'PenjualanTasController@destroy')->name('penjualanTas.destroy');

// Route untuk Menampilkan Detail Post
Route::get('/post/{post}', 'postController@show')->name('post.show');

// Menampilkan detail menu (opsional sebelum hapus)
Route::get('/admin/show/{id}', 'MenuController@show')->name('admin.show');

// Hapus menu
Route::post('/admin/delete/{id}', 'MenuController@delete')->name('admin.delete');
