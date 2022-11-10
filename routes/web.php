<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/terms-condition', 'Front\PageController@TermsIndex')->name('front.terms');
Route::get('/privacy-policy', 'Front\PageController@privacyIndex')->name('front.privacy');
Route::get('/send-email-check', 'Front\PageController@emailCheck')->name('front.emailCheck');
Route::any('/video-player', 'Front\PageController@videoPlayer')->name('front.videoPlayer');
