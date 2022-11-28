<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Cron\SubscriptionReminderCronController;
use App\Http\Controllers\Cron\CronController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Cron Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::get('/renewnotification', [SubscriptionReminderCronController::class, 'subscriptionReminder'])->name('fire.push');
Route::get('/push', [SubscriptionReminderCronController::class, 'pRsh']);
Route::get('/subscription-end', [CronController::class, 'subscriptionEnd']);