<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

header('Access-Control-Allow-Origin: *');
header('Accept: application/json');
header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


$version = request()->segment(2);
if (in_array($version, ['v1'])) {
    Route::group(['namespace' => 'API\\'.$version.'\\Auth','prefix' => $version], function () {
        Route::group(['middleware' => ['guest:api']], function () {
            // Without Auth
            Route::any('Unauthorised', 'AuthController@Unauthorised')->name('Unauthorised');
            Route::post('registration', 'AuthController@signup');
            Route::any('login', 'AuthController@signin');
            Route::get('category', 'CategoryController@categoryList');
            Route::get('type-list', 'CategoryController@typeList');
            Route::post('forgetpassword', 'ForgetPasswordController@resetPassword');
            Route::get('reset-password/{email}', 'ForgetPasswordController@forgetPassword');
            Route::get('email-varify/{id}', 'ForgetPasswordController@verifyEmail')->name('student.verifyemail');
            Route::post('resend-verifyemail', 'ForgetPasswordController@resendverifyEmail');
            Route::post('number-verifyemail', 'ForgetPasswordController@numberVerifyOtp');
            Route::get('delete/{email}', 'AuthController@deleteStudent');
            Route::post('number-verify', 'ForgetPasswordController@numberVerifyOtp');
            Route::post('verify-otp', 'ForgetPasswordController@otpVerify');
        });

        Route::group(['middleware' => 'auth:api'], function () {
            //With Auth
            Route::get('dashboad', 'DashboadController@dashboad');
            Route::post('logout', 'AuthController@logout');
            Route::prefix('profile')->group(function () {
                Route::get('view', 'ProfileupdateController@getProfile');
                Route::post('update', 'ProfileupdateController@profileUpdate');
                Route::post('imgupload', 'ProfileupdateController@imageUpload');
                Route::post('categoryadd', 'ProfileupdateController@categoryAdd');
                Route::post('changepassword', 'ProfileupdateController@changePassword');            
            });
            Route::prefix('batch')->group(function () {
                Route::get('list', 'BatchController@list');
                Route::post('details/{id}', 'BatchController@details'); 
                //batch reminder
                Route::post('reminder', 'BatchReminderController@reminder'); 
                //subcribe batches
                Route::post('subscribe-batch', 'BatchController@subcribeBatch'); 
            });
            Route::prefix('subjectclass')->group(function () {
                Route::post('list', 'SubjectClassController@list');  
                Route::post('details', 'SubjectClassController@classDetailsLinkPdfVideo');  
            });
            Route::prefix('subscription')->group(function () {
                Route::post('list', 'SubscriptionController@list');  
            });
            Route::prefix('transaction')->group(function () {
                Route::post('order-details' ,'TransactionController@orderDetails');
                Route::get('razorpay-key-value' ,'TransactionController@razorpayKeyValue');
                Route::post('paid', 'TransactionController@paymentPaid');
                Route::post('free', 'TransactionController@paymentFree');  
            });
            Route::prefix('verify')->group(function () {
                Route::get('token', 'AuthController@verifyUser');  
            }); 
            Route::prefix('testseries')->group(function () {
                Route::get('list', 'TestSeriesController@list');
                Route::post('details/{id}', 'TestSeriesController@details'); 
                //batch reminder
                Route::post('search', 'TestSeriesController@searchTestSeries'); 
                //subcribe testseries
                Route::post('subscribe-test-series', 'TestSeriesController@subcribeTestSeries');
            }); 
            Route::prefix('subjecttestseries')->group(function () {
                Route::post('list', 'SubjectTestController@list');
                Route::post('take-test', 'SubjectTestController@testStart'); 
                Route::post('test-question', 'SubjectTestController@testQuestion');   
                Route::post('test-question-submit', 'SubjectTestController@testQuestionAnswerSubmit'); 
                Route::post('test-result', 'SubjectTestController@testQuestionAnswerResult');  
                Route::post('test-result-review', 'SubjectTestController@testQuestionAnswerResultReview');
            }); 
            Route::prefix('notification')->group(function () {
                Route::get('list', 'NotificationController@allNofication');
                Route::post('read', 'NotificationController@readNofication'); 
                Route::post('delete', 'NotificationController@deleteNofication'); 
            });
            Route::prefix('contact')->group(function () {
                Route::get('list', 'ContactController@list');
            }); 
            Route::prefix('helpcenter')->group(function () {
                Route::post('submit', 'ContactController@helpCenterSubmit');
            });
        });
    });
}