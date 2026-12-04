<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController as Home;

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

Route::view('/', 'index')->name('home');
Route::view('/ABC-Policy', 'abc_policy')->name('abc_policy');
Route::view('/Work-Health-and-Safety-Policy', 'safty_policy')->name('safty_policy');
Route::redirect('/Safty-Policy', '/Work-Health-and-Safety-Policy', 301);
Route::view('/Data-Privacy-Policy', 'data_privacy')->name('data_privacy');
Route::view('/Terms-and-Conditions', 'terms_and_conditions')->name('terms_and_conditions');
Route::view('/Sustainability', 'Sustainability')->name('Sustainability');
Route::view('/Blueprint', 'blueprint')->name('blueprint');
Route::view('/ipad-camera-test', 'ipad-camera-test')->name('ipad-camera-test');

Route::view('/contact-us', 'contact')->name('contact');
Route::post('/contact-form', [Home::class, 'contact'])->name('contact-form');
Route::post('/career-form', [Home::class, 'career'])->name('career-form');

Route::view('/scroll-spy', 'test');


Route::get('sendbasicemail', [Home::class, 'basic_email']);
Route::get('sendhtmlemail', [Home::class, 'html_email']);
Route::get('sendattachmentemail', [Home::class, 'attachment_email']);
