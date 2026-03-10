<?php

use App\Helper\UtilsEkShopSms;
use App\Http\Controllers\Admin\UserAccountController as AdminUserAccountController;
use App\Http\Controllers\Admin\SikkhaOfficerAccountController;
use App\Http\Controllers\Auth\UserAccountController;
use App\Http\Controllers\Admin\NotificationSendController;
use App\Http\Controllers\Admin\LandingPageSliderController;
use App\Http\Controllers\Admin\BoardController;
use App\Http\Controllers\Admin\instituteCategoriesController;
use App\Http\Controllers\Admin\SmsLogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Models\UserAccount;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Route::redirect('/', '/login');

Route::get('/added_teacher_to_user', function () {

    ini_set('max_execution_time', 3600);

    $user_account_list = DB::select("select * from `teachers` where not exists ( select * from `user_accounts` where `teachers`.`caid` = `user_accounts`.`caid` and `user_accounts`.`deleted_at` is null ) and `teachers`.`deleted_at` is null");
    try {
        DB::beginTransaction();
        foreach ($user_account_list as $list) {
            DB::table('user_accounts')->insert([
                'name' => $list->name_en,
                'email' => $list->email,
                'phone_no' => $list->mobile_no,
                'caid' => $list->caid,
                'index_no' => $list->index_number,
                'eiin' => $list->eiin,
                'pdsid' => $list->pdsid,
                'suid' => null,
                'year' => substr($list->caid, 7, 4),
                'class_id' => null,
                'zila_id' => $list->district_id,
                'upazila_id' => $list->upazilla_id,
                'sequential' => substr($list->caid, -4),
                'password' => bcrypt($list->eiin),
                'pin' => null,
                'login_allowed' => 1,
                'pin_expire_at' => null,
                'email_verified_at' => null,
                'remember_token' => null,
                'is_sms_send' => null,
                'created_by' => 100000,
                'updated_by' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'deleted_at' => null,
                'user_type_id' => 1,
                'password_changed_at' => null,
                'role' => 'teacher'
            ]);
            DB::commit();
        }
        dd('success');
    } catch (Exception $exc) {
        DB::rollback();
        dd($exc);
    }
});

Route::get('testmail', function (Request $request) {
    $data['user_email'] = 'pmd.shafi28@gmail.com';
    $data['name'] = 'test';
    $data['name'] = 'description';
    Mail::send('frontend.suggestion.mail-page', $data, function ($message) use ($data) {
        $message->to($data['user_email']);
        $message->subject('Bidyapith - Subject');
    });
});

Route::get('/added_user_to_teacher', function () {

    ini_set('max_execution_time', 3600);

    // UPDATE `user_accounts` SET `pdsid`=null where `pdsid`=0;
    // UPDATE `teachers` SET `pdsid`=null where `pdsid`=0;

    // SELECT `pdsid`,COUNT(*)  FROM `user_accounts` where `user_type_id`=1 and `pdsid` is not null and `deleted_at` is null GROUP BY `pdsid` HAVING COUNT(*) > 1;

    // DELETE t1
    // FROM `user_accounts` t1
    // JOIN (
    //     SELECT `pdsid`, MAX(`caid`) as max_caid
    //     FROM `user_accounts`
    //     WHERE `user_type_id` = 1 AND `pdsid` IS NOT NULL
    //      and `deleted_at` is null
    //     GROUP BY `pdsid`
    //     HAVING COUNT(*) > 1
    // ) t2 ON t1.`pdsid` = t2.`pdsid` AND t1.`caid` <> t2.`max_caid`;



    // select `pdsid`,`caid`,`deleted_at` from `teachers` where not exists ( select * from `user_accounts` where `teachers`.`caid` = `user_accounts`.`caid` and `teachers`.`pdsid` = `user_accounts`.`pdsid` AND `user_accounts`.`deleted_at` IS NULL)
    // and `pdsid` is not null AND `deleted_at` IS NULL
    // ORDER BY `teachers`.`pdsid` ASC


    // select `pdsid`,`caid` from `teachers` where not exists ( select * from `user_accounts` where `teachers`.`caid` = `user_accounts`.`caid`  AND `user_accounts`.`deleted_at` IS NULL)
    // and `pdsid` is null and `deleted_at` IS NULL;

    $user_account_list = DB::table('user_accounts')
        ->select('user_accounts.*')
        ->where('user_accounts.user_type_id', 1)
        ->leftJoin('teachers', 'teachers.caid', '=', 'user_accounts.caid')
        ->whereColumn('user_accounts.name', '!=', 'teachers.name_en')
        // ->limit(5)
        ->cursor();
    try {
        DB::beginTransaction();
        foreach ($user_account_list as $list) {
            DB::table('teachers')->updateOrInsert(
                [
                    'caid' => $list->caid
                ],
                [
                    'eiin' => $list->eiin,
                    'caid' => $list->caid,
                    'uid' => hexdec(uniqid()),
                    'pdsid' => $list->pdsid,
                    'type' => null,
                    'incremental_no' => null,
                    'name_en' => $list->name,
                    'name_bn' => $list->name,
                    'fathers_name' => null,
                    'mothers_name' => null,
                    'email' => $list->email,
                    'mobile_no' => $list->phone_no,
                    'gender' => null,
                    'date_of_birth' => null,
                    'institute_name' => null,
                    'institute_type' => null,
                    'institute_category' => null,
                    'index_number' => $list->index_no,
                    'workstation_name' => null,
                    'branch_institute_name' => null,
                    'branch_institute_category' => null,
                    'service_break_institute' => null,
                    'designation' => null,
                    'designation_id' => null,
                    'division_id' => null,
                    'district_id' => null,
                    'upazilla_id' => null,
                    'joining_year' => null,
                    'mpo_code' => null,
                    'joining_date' => null,
                    'last_working_date' => null,
                    'nid' => null,
                    'image' => null,
                    'role' => null,
                    'ismpo' => null,
                    'isactive' => 1,
                    'data_source' => null,
                    'teacher_source' => null,
                    'created_by' => 100000,
                    'updated_by' => null,
                    'deleted_by' => null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'deleted_at' => null,
                    'teacher_type' => null,
                ]
            );
            DB::commit();
        }
        dd('success');
    } catch (Exception $exc) {
        DB::rollback();
        dd($exc);
    }
});

Route::get('/admin/home', function () {
    if (session('status')) {
        return redirect()->route('admin.home')->with('status', session('status'));
    }

    return redirect()->route('admin.home');
});

Route::get('/email-page', function () {
    $institutionName =  'Shafi Institute';
    $username = '3181819';
    // $html = "আপনার প্রতিষ্ঠান {$institutionName} বিদ্যাপীঠ অ্যাপে সফলভাবে নিবন্ধিত হয়েছে। প্রতিষ্ঠান হিসেবে লগইন করতে নিচের লিংকে প্রবেশ করুন।";
    $html = "শ্রদ্ধেয় shafi, {$institutionName} এ শিক্ষক হিসাবে আপনাকে যুক্ত করা হয়েছে। শিক্ষক হিসাবে যাবতীয় কার্যাবলী সম্পাদন করতে বিদ্যাপীঠ মোবাইল অ্যাপ <a href='https://eklink.click/noipunno-android-app'>ডাউনলোড</a> করে লগইন করুন অথবা নিচের লিংকে প্রবেশ করুন।";
    // $loginUrl = 'https://evaluation.noipunno.gov.bd';
    $loginUrl = 'https://master.noipunno.gov.bd';
    $data['user_email'] = 'pmd.shafi28@gmail.com';
    $data['username'] = $username;
    $data['password'] = '123456';
    $data['loginUrl'] = $loginUrl;
    $data['subject'] = 'বিদ্যাপীঠ ইউজার আইডি';
    $data['body'] = $html;
    $data['pin'] = '1234';
    Mail::send('mail.create-user-account-email', $data, function ($message) use ($data) {
        $message->to(@$data['user_email']);
        $message->subject(@$data['subject']);
    });
    return view('mail.create-user-account-email', $data);
});

// Route::get('/aaa', function () {
//     ini_set('max_execution_time', 3600 * 3);
//     set_time_limit(3600 * 3);

// $user_list = UserAccount::where('password','')->get();
// foreach($user_list as $key => $list){
//     $rand_password  = rand(111111,999999);
//     $username = @$list->pdsid ?? @$list->caid;
//     $loginUrl = 'Login: https://master.noipunno.gov.bd .';
//     $html = "Dear {$list->name}, Your user Id: {$username} and Pin: {$rand_password}. {$loginUrl} Thank you";
//     UtilsEkShopSms::robiAirtelSms1(['mobile'=>$list->phone_no,'smsText'=>$html]);

//     $update = UserAccount::find($list->id);
//     $password = bcrypt($rand_password);
//     $update->password = $password;
//     $update->password_changed_at = date('Y-m-d H:i:s');
//     $update->save();

//     if($key % 500 == 0){
//         UtilsEkShopSms::robiAirtelSms1(['mobile'=>'01675818025','smsText'=>'total send '.$key]);
//     }
// }
//     dd('ss');
// });

Route::get('send-teacher-sms/{id}', [AdminUserAccountController::class, 'sendSmsTeacher2'])->name('teacher_accounts_send_sms2');
Route::get('login', [UserAccountController::class, 'login'])->name('account.login');
Route::post('login', [UserAccountController::class, 'verify'])->name('account.verify');
Route::get('login/callback', [UserAccountController::class, 'handleProjectCaCallback'])->name('account.login.callback');
Route::get('pin/reset/get', [UserAccountController::class, 'showResetPassword'])->name('account.password-reset.get');
Route::post('pin/reset', [UserAccountController::class, 'showResetPassword'])->name('account.password-reset');
Route::post('pin/phone-number', [App\Http\Controllers\Auth\UserAccountController::class, 'showPhoneResetPassword'])->name('account.phone.password-reset');
Route::post('pin/otp', [App\Http\Controllers\Auth\UserAccountController::class, 'otp'])->name('account.password-otp');
Route::get('pin/show-otp', [UserAccountController::class, 'showOtp'])->name('account.password-show-otp');
Route::post('pin/show-verify', [UserAccountController::class, 'otpVerify'])->name('account.password-otp-verify');
Route::post('pin/otp-verify-change-pin', [UserAccountController::class, 'otpVerifyChangePin'])->name('account.password-otp-verify-change-pin');

// Route::get('user/account-change-pin', [UserAccountController::class, 'showChangePassword'])->name('account.show-change-password');
Route::post('pin/account-change-pin', [UserAccountController::class, 'changePin'])->name('account.pin-update');

Route::get('institute-not-eiin', [HomeController::class, 'instituteNotEiin'])->name('account.instituteNotEiin');
Route::get('institute-technical', [HomeController::class, 'instituteTechnical'])->name('account.instituteTechnical');

Route::get('/division_wise_district', [HomeController::class, 'divisionWiseDistrict'])->name('division_wise_district');
Route::get('/district_wise_upazila', [HomeController::class, 'districtWiseUpazila'])->name('district_wise_upazila');

Route::middleware(['middleware' => 'auth:sso', 'share.sso'])->group(function () {
    Route::get('institute', [HomeController::class, 'institute'])->name('account.institute');

    Route::get('/', [HomeController::class, 'index'])->name('home.index');

    Route::get('user/account-change-pin', [UserAccountController::class, 'showChangePassword'])->name('account.show-change-password');
    Route::post('user/account-change-pin', [UserAccountController::class, 'changePassword'])->name('account.password-update');
});

Route::middleware(['middleware' => 'auth:sso'])->group(function () {
    Route::get('logout', [UserAccountController::class, 'logout'])->name('account.logout');
});

Route::prefix('admin')->group(function () {
    Auth::routes(['register' => false, 'login' => false]);
    Route::get('login', [LoginController::class, 'showlogin'])->name('admin.account.login.page');
    Route::post('login', [LoginController::class, 'login'])->name('admin.account.login');
});


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth']], function () {
    Route::get('/', 'HomeController@index')->name('home');
    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::resource('users', 'UsersController');

    // Log
    Route::resource('logs', 'LogController', ['except' => ['edit', 'update', 'destroy']]);
    
    // Log
    Route::resource('sms-logs', 'SmsLogController', ['except' => ['edit', 'update', 'destroy', 'show']]);
    Route::get('sms-logs/export', 'SmsLogController@export')->name('sms-logs.export');
    Route::get('sms-logs/pdf', 'SmsLogController@exportPdf')->name('sms-logs.pdf');
    

    // User Account
    Route::delete('user-accounts/destroy', 'UserAccountController@massDestroy')->name('user-accounts.massDestroy');
    Route::resource('user-accounts', 'UserAccountController');
    Route::get('institute-accounts', 'UserAccountController@userInstitute')->name('user_institute');
    Route::get('native-accounts', 'UserAccountController@userNative')->name('user_native');
    Route::get('sms-user-accounts', 'UserAccountController@userSendSms')->name('user_send_sms_page');
    Route::post('sms-user-accounts', 'UserAccountController@sendSms')->name('user_send_sms');

    Route::resource('sikkha-officer-accounts', 'SikkhaOfficerAccountController');
    Route::resource('board-officer-accounts', 'BoardOfficerAccountController');

    Route::get('sms-teacher', 'UserAccountController@smsTeacher')->name('teacher_send_sms');
    Route::get('sms-teacher-list', 'UserAccountController@smsTeacherList')->name('teacher_send_sms_list');
    Route::post('sms-teacher-accounts/{zila_id}', 'UserAccountController@sendSmsTeacher')->name('teacher_accounts_send_sms');


    // User Permission Access Module
    Route::delete('user-permission-access-modules/destroy', 'UserPermissionAccessModuleController@massDestroy')->name('user-permission-access-modules.massDestroy');
    Route::resource('user-permission-access-modules', 'UserPermissionAccessModuleController');

    // User Type
    Route::delete('user-types/destroy', 'UserTypeController@massDestroy')->name('user-types.massDestroy');
    Route::resource('user-types', 'UserTypeController');


   
    Route::get('/send-notice-app', [NotificationSendController::class, 'sendNotice'])->name('send_notice_app');
    Route::post('/store-token', [NotificationSendController::class, 'updateDeviceToken'])->name('store.token');
    Route::post('/send-web-notification', [NotificationSendController::class, 'sendNotification'])->name('send.web-notification');

    Route::resource('landing-page-slider', LandingPageSliderController::class);
    Route::resource('institutes-categories', InstituteCategoryController::class);
    Route::resource('boards', BoardController::class);

});
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});

Route::get('logs/{folder}/{filename}', function ($folder, $filename) {
    $path = storage_path('logs/' . $folder . '/' . $filename);
    if (!File::exists($path)) {
        abort(404);
    }
    $file = File::get($path);
    $type = File::mimeType($path);
    $response = Response::make($file, 200);
    $response->header("Content-Type", $type);
    return $response;
});
