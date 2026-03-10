<?php

Route::get('send-teacher-sms/{id}', 'Api\UserAccountController@sendSmsTeacher');

Route::get('app-notice', 'Api\NoticeController@noticeList');
Route::get('landing-page-slider', 'Api\NoticeController@LandingPageSlider');

Route::group(['prefix' => 'v1'],  function () {
  Route::post('auth/login', 'Auth\ApiAuthController@login');
  Route::post('auth/verify_token', 'Auth\ApiAuthController@verify_token');
  Route::post('auth/account-otp', 'Api\UserAccountController@otp');
  Route::post('auth/account-otp-verify', 'Api\UserAccountController@otpVerify');
  Route::post('auth/otp-verify-change-pin', 'Api\UserAccountController@otpVerifyChangePin');
  Route::post('auth/account-change-pin', 'Api\UserAccountController@changePin');
  Route::get('auth/account-info', 'Api\UserAccountController@authAccountInfo');


  Route::group(['middleware' => ['json.response', 'auth:api']], function () {
    // User Account
    Route::post('auth/refresh-token', 'Auth\ApiAuthController@refresh');
    Route::post('auth/logout', 'Auth\ApiAuthController@logout');
    Route::post('user/account-create', 'Api\UserAccountController@create');
    Route::put('user/account-update/{id}', 'Api\UserAccountController@update');
    Route::get('user/account-info', 'Api\UserAccountController@index');
    Route::post('user/account-change-password', 'Api\UserAccountController@changePassword');
    
    Route::post('sms-log-store', 'Api\UserAccountController@smsLogStore');
    Route::post('eiin-wise-sms-log-report', 'Api\SmsLogController@eiinWiseSmsLogReport');
  });

  Route::group(['namespace' => 'Admin', 'middleware' => ['json.response', 'auth:api']], function () {
    Route::post('eiin-wise-sms-log-report', 'SmsLogController@eiinWiseSmsLogReport');
  });
});
