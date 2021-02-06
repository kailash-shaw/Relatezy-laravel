<?php
Route::get('/', 'PatientController@index');

Route::match(['get', 'post'], 'signin', 'PatientController@login')
    ->name('signin');

Route::match(['get', 'post'], 'signup', 'PatientController@signup')->name('signup');

Route::get('logout', 'PatientController@logout')->name('logout');

Route::post('get-date-by-month', 'PatientController@getDateByMonth')->name('getDateByMonth');



Route::group(['middleware' => 'auth:patient'], function () {
    Route::match(['get', 'post'], 'profile', 'PatientController@profile')->name('profile');

    Route::get('home', 'PatientController@home')->name('home');
    Route::match(['get', 'post'], 'meetings', 'PatientController@meetings')->name('meetings');

    Route::match(['get', 'post'], 'interested-meetings', 'PatientController@interestedMeetings')->name('interestedMeetings');

    Route::get('my-meetings', 'PatientController@myMeetings')->name('myMeetings');

    Route::get('meeting-detail/{id}', 'PatientController@details')->name('details');

    Route::get('groups', 'PatientController@groups')->name('groups');
    Route::get('topics', 'PatientController@topics')->name('topics');
    Route::get('activities', 'PatientController@activity')->name('activity');

    Route::match(['get', 'post'], 'favorites', 'PatientController@favorite')->name('favorites');
});

Route::get('help', 'PatientController@helps')->name('helps');
Route::get('term-n-condition', 'PatientController@termCondition')->name('termCondition');
Route::get('privacy-policy', 'PatientController@privacyPolicy')->name('privacyPolicy');


/***:- Admin section -:***/
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {
        Route::get('/', 'AdminMasterController@dashboardRediect');

        Route::get('dashboard', 'AdminMasterController@adminDashboard')->name('dashboard');
        Route::match(['get', 'post'], 'profile', 'AdminMasterController@adminProfile')->name('adminProfile');

        Route::resource('group-master', 'GroupMasterController');

        Route::resource('activity-master', 'ActivityMasterController');
        Route::resource('topic-master', 'TopicMasterController');

        Route::resource('patient-master', 'PatientMasterController');

        Route::resource('moderator-master', 'ModeratorMasterController');
        Route::resource('meeting-manager', 'MeetingManagerController');
        Route::resource('content-manager', 'ContentManagerController');
    });

    Route::get('/', 'AdminMasterController@loginRedirect');

    Route::match(['get', 'post'], 'admin-register', 'AdminMasterController@adminRegister');

    Route::match(['get', 'post'], 'login', 'AdminMasterController@adminLogin')
        ->name('adminLogin')
        ->middleware('guest:admin');


    Route::match(['get', 'post'], 'change-password', 'AdminMasterController@adminChangePassword')
        ->name('adminChangePassword');

    Route::match(['get', 'post'], 'password-reset-link', 'AdminMasterController@adminPasswordResetLink')->name('adminPasswordResetLink');

    Route::match(['get', 'post'], 'forget-password', 'AdminMasterController@adminForgetPassword')->name('adminForgetPassword');

    // adminForgetPasswordChanged
    Route::get('admin-logout', 'AdminMasterController@adminLogout')->name('adminLogout');
});


/***:- Moderator section -:***/
Route::group(['prefix' => 'moderator', 'as' => 'moderator.'], function () {
    Route::group(['middleware' => 'auth:moderator'], function () {
        // Route::get('/', 'ModeratorController@mod699Dashboard');
        Route::get('dashboard', 'ModeratorController@modDashboard')->name('modDashboard');
        Route::match(['get', 'post'], 'profile', 'ModeratorController@modProfile')->name('modProfile');
        Route::match(['get', 'post'], 'modDeletePic', 'ModeratorController@modDeleteProfile')->name('modDeleteProfile');
        Route::match(['get', 'post'], 'meeting-list', 'ModeratorController@meetingList')->name('meetingList');
        Route::match(['get', 'post'], 'meeting-details/{meeting_id}', 'ModeratorController@meetingDetils')->name('meetingDetils');
        Route::match(['get', 'post'], 'meeting-patient-list', 'ModeratorController@meetingPatientList')->name('meetingPatientList');

        Route::match(['get', 'post'], 'add-meeting-link/{meeting_id?}', 'ModeratorController@addMeetingLink')->name('addMeetingLink');
        Route::match(['get', 'post'], 'cancel-meeting/{meeting_id?}', 'ModeratorController@cancelMeeting')->name('cancelMeeting');
        Route::match(['get', 'post'], 'end-meeting/{meeting_id?}', 'ModeratorController@endMeeting')->name('endMeeting');
        Route::match(['get', 'post'], 'call-attendance/{meeting_id?}', 'ModeratorController@callAttendance')->name('callAttendance');

        // Route::match(['get', 'post'], 'end-meeting/{meeting_id?}', 'ModeratorController@endMeeting')->name('endMeeting');
    });

    Route::get('/', 'ModeratorController@loginRedirect');

    // Route::match(['get', 'post'], 'register', 'ModeratorController@adminRegister');

    Route::match(['get', 'post'], 'login', 'ModeratorController@modLogin')
        ->name('modLogin')->middleware('guest:moderator');

    Route::match(['get', 'post'], 'change-password', 'ModeratorController@modChangePassword')
        ->name('modChangePassword');

    Route::match(['get', 'post'], 'password-reset-link', 'ModeratorController@modPasswordResetLink')
        ->name('modPasswordResetLink');

    Route::match(['get', 'post'], 'forget-password', 'ModeratorController@modForgetPassword')->name('modForgetPassword');

    Route::get('moderator-logout', 'ModeratorController@modLogout')->name('modLogout');
});


/*****:ring central:********/

// Route::get('/meeting', 'RingCentralMeetingController@index');
Route::get('/authringcentral', 'RingCentralMeetingController@callback');

// Route::get('/instantmeeting', 'RingCentralMeetingController@instantMeeting')->name('instantmeeting');

// Route::post('/createinstantmeeting', 'RingCentralMeetingController@createInstantMeeting')->name('createInstantMeeting');

// Route::get('/scheduledmeeting', 'RingCentralMeetingController@scheduledMeeting')->name('scheduledmeeting');
// Route::post('/scheduledmeeting', 'RingCentralMeetingController@scheduledMeeting')->name('scheduledmeeting');



/*
Route::get('time', function () {
    dd(date('Y-m-d H:i:s'));
});
Route::get('mail_testing', function () {
    $msg = "First line of text\nSecond line of text";
    $msg = wordwrap($msg, 70);
    //mail("testing55@yopmail.com", "My subject", $msg);
    $mail_testing = \Illuminate\Support\Facades\Mail::raw('This is mail testing', function ($m) {
        $m->from('karmickphp61@gmail.com', 'testing_to');
        $m->to('karmickphp61@gmail.com', 'testing_from');
    });

    pr(111);
});
*/
