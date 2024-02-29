<?php

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/
// Route::get('/', function () {
//     return redirect('admin/login');
// });

Route::get('/student/email-verification-link/{id}', 'VerificationController@index')->name('student.email.verication.link');
Route::post('/student/email-verified-link', 'VerificationController@verified')->name('student.email.verication.verified');

Route::group(['namespace' => 'Admin', 'prefix' => 'admin'], function () {
    Route::get('/', function () {
        return redirect('admin/login');
    });


    Route::middleware(['admin.guest'])->namespace('Auth')->name('admin.')->group(function () {
        //Login
        Route::get('login', 'LoginController@showLoginForm')->name('login');
        Route::post('login', 'LoginController@login');

        //Forgot Password
        Route::get('reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('admin.password.request');
        Route::post('email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('admin.password.email');

        //Reset Password
        Route::get('reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('admin.password.reset');
        Route::post('reset-password', 'Auth\ResetPasswordController@reset')->name('admin.password.reset-password');
        Route::post('reset-password', 'Auth\ResetPasswordController@reset')->name('admin.password.update');
    });
});

//Auth::routes();

Route::group(['namespace' => 'Admin', 'prefix' => 'admin', 'middleware' => ['admin.auth']], function () {
    Route::get('logout', 'Auth\LoginController@logout')->name('admin.logout');
    Route::any('/home', 'HomeController@index')->name('admin.home');

    //Profile Controller
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/profile', 'ProfileController@profile')->name('admin.profile');
        Route::post('/update-profile', 'ProfileController@update_profile')->name('admin.profile.update');
        Route::get('/password-change', 'ProfileController@password_change')->name('admin.changePassword');
        Route::post('/password-update', 'ProfileController@update_password')->name('admin.profile.updatePassword');
    });

    //Category Controller
    Route::group(['prefix' => 'category', 'middleware' => ['role']], function () {
        Route::match(['get', 'post'], '/list', 'CategoryController@index')->name('admin.category.list');
        Route::get('/add', 'CategoryController@add')->name('admin.category.add');
        Route::post('/saveUpdate', 'CategoryController@saveUpdate')->name('admin.category.saveUpdate');
        Route::get('/view/{id}', 'CategoryController@view')->name('admin.category.view');
        Route::get('/edit/{id}', 'CategoryController@edit')->name('admin.category.edit');
        Route::post('/status', 'CategoryController@status')->name('admin.category.status');
        Route::post('/delete', 'CategoryController@delete')->name('admin.category.delete');
    });

    //Batch Controller
    Route::group(['prefix' => 'batch'], function () {
        Route::match(['get', 'post'], '/list', 'BatchController@index')->name('admin.batch.list');
        Route::get('/add', 'BatchController@add')->name('admin.batch.add');
        Route::post('/saveUpdate', 'BatchController@saveUpdate')->name('admin.batch.saveUpdate');
        Route::get('/view/{id}', 'BatchController@view')->name('admin.batch.view');
        Route::get('/edit/{id}', 'BatchController@edit')->name('admin.batch.edit');
        Route::post('/status', 'BatchController@status')->name('admin.batch.status');
        Route::post('/publish', 'BatchController@publish')->name('admin.batch.publish');
        Route::post('/delete', 'BatchController@delete')->name('admin.batch.delete');
    });

    //Student Controller
    Route::group(['prefix' => 'student'], function () {
        Route::match(['get', 'post'], '/list', 'StudentController@index')->name('admin.student.list');
        Route::get('/add', 'StudentController@add')->name('admin.student.add');
        Route::post('/save', 'StudentController@save')->name('admin.student.save');
        Route::get('/view/{id?}', 'StudentController@view')->name('admin.student.veiw');
        Route::get('/edit/{id?}', 'StudentController@edit')->name('admin.student.edit');
        Route::get('/update', 'StudentController@update')->name('admin.student.update');
        Route::post('/status/{id?}', 'StudentController@status')->name('admin.student.status');
        Route::post('/delete', 'StudentController@delete')->name('admin.student.delete');

        Route::post('/getbatchcategory', 'StudentController@getBatchCategory')->name('admin.student.getbatchcategory');
        Route::post('/getdegreetype', 'StudentController@getDegreeType')->name('admin.student.getdegreetype');
        Route::post('/gettradetype', 'StudentController@getTradeType')->name('admin.student.gettradetrade');
        Route::post('/getbatchdays', 'StudentController@getBatchDays')->name('admin.student.getbatchdays');
        Route::post('/getTestdays', 'StudentController@getTestdays')->name('admin.student.getTestdays');
    });

    //Subject Controller
    Route::group(['prefix' => 'subject'], function () {
        Route::match(['get', 'post'], '/list', 'SubjectController@index')->name('admin.subject.list');
        Route::get('/add', 'SubjectController@add')->name('admin.subject.add');
        Route::post('/saveUpdate', 'SubjectController@saveUpdate')->name('admin.subject.saveUpdate');
        Route::get('/view/{id}', 'SubjectController@view')->name('admin.subject.view');
        Route::get('/edit/{id}', 'SubjectController@edit')->name('admin.subject.edit');
        Route::post('/status', 'SubjectController@status')->name('admin.subject.status');
        Route::post('/delete', 'SubjectController@delete')->name('admin.subject.delete');

        Route::group(['prefix' => 'chapter'], function () {
            Route::match(['get', 'post'], '/list/{id}', 'ChapterController@index')->name('admin.subject.chapter.list');
            Route::get('/add/{id}', 'ChapterController@add')->name('admin.subject.chapter.add');
            Route::post('/saveUpdate', 'ChapterController@saveUpdate')->name('admin.subject.chapter.saveUpdate');
            Route::get('/view/{id}', 'ChapterController@view')->name('admin.subject.chapter.view');
            Route::get('/edit/{id}', 'ChapterController@edit')->name('admin.subject.chapter.edit');
            Route::post('/delete', 'ChapterController@delete')->name('admin.subject.chapter.delete');
        });
    });

    //Class Controller
    Route::group(['prefix' => 'class'], function () {
        Route::match(['get', 'post'], '/list', 'ClassController@index')->name('admin.class.list');
        Route::get('/add', 'ClassController@add')->name('admin.class.add');
        Route::post('/saveUpdate', 'ClassController@saveUpdate')->name('admin.class.saveUpdate');
        Route::get('/view/{id}', 'ClassController@view')->name('admin.class.view');
        Route::get('/edit/{id}', 'ClassController@edit')->name('admin.class.edit');
        Route::post('/status', 'ClassController@status')->name('admin.class.status');
        Route::post('/delete', 'ClassController@delete')->name('admin.class.delete');
        
        Route::post('/get-subject-list', 'ClassController@getbatchsubject')->name('admin.class.getbatchsubject');
        Route::post('/get-chapter-list', 'ClassController@getsubjectchapter')->name('admin.class.getsubjectchapter');
        Route::post('/get-batch-duration', 'ClassController@getbatchduration')->name('admin.class.getbatchduration');
    });

    //StudyMaterialController Controller
    Route::group(['prefix' => 'studymaterial'], function () {
        Route::match(['get', 'post'], '/list', 'StudyMaterialController@index')->name('admin.studymaterial.list');
        Route::get('/add', 'StudyMaterialController@add')->name('admin.studymaterial.add');
        Route::post('/saveUpdate', 'StudyMaterialController@saveUpdate')->name('admin.studymaterial.saveUpdate');
        Route::get('/view/{id}', 'StudyMaterialController@view')->name('admin.studymaterial.view');
        Route::get('/edit/{id}', 'StudyMaterialController@edit')->name('admin.studymaterial.edit');
        Route::post('/status', 'StudyMaterialController@status')->name('admin.studymaterial.status');
        Route::post('/delete', 'StudyMaterialController@delete')->name('admin.studymaterial.delete');
       // Route::post('/delete', 'StudyMaterialController@delete')->name('admin.studymaterial.delete');
        Route::post('/get-caterogy-batch-list', 'StudyMaterialController@getCaterogyBatch')->name('admin.studymaterial.getcaterogybatch');
        Route::post('/get-studymaterial-subject-list', 'StudyMaterialController@getBatchSubject')->name('admin.studymaterial.getbatchsubject');
        Route::post('/get-studymaterial-chapter-list', 'StudyMaterialController@getSubjectchapter')->name('admin.studymaterial.getsubjectchapter');
        Route::post('/get-studymaterial-class-list', 'StudyMaterialController@getsubjectclass')->name('admin.studymaterial.getsubjectclass');        
    });

    //Test Series Controller
    Route::group(['prefix' => 'test-series'], function () {
        Route::match(['get', 'post'], '/list', 'TestSeriesController@index')->name('admin.test_series.list');
        Route::get('/add', 'TestSeriesController@add')->name('admin.test_series.add');
        Route::post('/saveUpdate', 'TestSeriesController@saveUpdate')->name('admin.test_series.saveUpdate');
        Route::get('/view/{id}', 'TestSeriesController@view')->name('admin.test_series.view');
        Route::get('/edit/{id}', 'TestSeriesController@edit')->name('admin.test_series.edit');
        Route::post('/status', 'TestSeriesController@status')->name('admin.test_series.status');
        Route::post('/delete', 'TestSeriesController@delete')->name('admin.test_series.delete');

        Route::group(['prefix' => 'test'], function () {
            Route::match(['get', 'post'], '/list/{id}', 'TestController@index')->name('admin.test_series.test.list');
            Route::get('/add/{id}', 'TestController@add')->name('admin.test_series.test.add');
            Route::post('/saveUpdate', 'TestController@saveUpdate')->name('admin.test_series.test.saveUpdate');
            Route::get('/view/{id}', 'TestController@view')->name('admin.test_series.test.view');
            Route::get('/edit/{id}', 'TestController@edit')->name('admin.test_series.test.edit');
            Route::post('/status', 'TestController@status')->name('admin.test_series.test.status');
            Route::post('/delete', 'TestController@delete')->name('admin.test_series.test.delete');
        });
        
        Route::group(['prefix' => 'test/question'], function () {
            Route::match(['get', 'post'], '/list/{id}', 'QuestionController@index')->name('admin.test_series.test.question.list');
            Route::get('/add/{id}', 'QuestionController@add')->name('admin.test_series.test.question.add');
            Route::post('/saveUpdate', 'QuestionController@saveUpdate')->name('admin.test_series.test.question.saveUpdate');
            Route::get('/view/{id}', 'QuestionController@view')->name('admin.test_series.test.question.view');
            Route::get('/edit/{id}', 'QuestionController@edit')->name('admin.test_series.test.question.edit');
            Route::post('/delete', 'QuestionController@delete')->name('admin.test_series.test.question.delete');
            Route::post('/ckimage-upload', 'QuestionController@qestionckImageUpload')->name('admin.test_series.test.question.qestionckImageUpload');
        });
    });

    //BannerController Controller
    Route::group(['prefix' => 'banners', 'middleware' => ['role']], function () {
        Route::match(['get', 'post'], '/list', 'BannerController@index')->name('admin.banners.list');
        Route::get('/add', 'BannerController@add')->name('admin.banners.add');
        Route::post('/saveUpdate', 'BannerController@saveUpdate')->name('admin.banners.saveUpdate');       
        Route::get('/edit/{id}', 'BannerController@edit')->name('admin.banners.edit');
        Route::post('/status', 'BannerController@status')->name('admin.banners.status');
        Route::post('/delete', 'BannerController@delete')->name('admin.banners.delete');
    });

    //TransactionController Controller
    Route::group(['prefix' => 'transaction'], function () {
        Route::match(['get', 'post'], '/list', 'TransactionController@index')->name('admin.transaction.list');
        Route::get('/view/{id}', 'TransactionController@view')->name('admin.transaction.view');
    });

    //NotificationController Controller
    Route::group(['prefix' => 'notification'], function () {
        Route::match(['get', 'post'], '/list', 'NotificationController@index')->name('admin.notification.list');
    });

    //ContactController Controller
    Route::group(['prefix' => 'contact'], function () {
        Route::match(['get', 'post'], '/list', 'ContactController@index')->name('admin.contact.list');
        Route::get('/view/{id}', 'ContactController@view')->name('admin.contact.view');
        Route::get('/edit/{id}', 'ContactController@edit')->name('admin.contact.edit');
        Route::post('/update', 'ContactController@update')->name('admin.contact.update');  
    });

    //ContactHelpCenterController Controller
    Route::group(['prefix' => 'help-center'], function () {
        Route::match(['get', 'post'], '/list', 'ContactHelpCenterController@index')->name('admin.help.list');  
        Route::get('/view/{id}', 'ContactHelpCenterController@view')->name('admin.help.view');
    });

   
});
