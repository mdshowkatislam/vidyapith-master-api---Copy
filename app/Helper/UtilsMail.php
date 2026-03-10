<?php

namespace App\Helper;

use Illuminate\Support\Facades\Mail;

use App\Mail\CreateUserAccountEmail;
use App\Mail\OtpSendEmail;
use App\Mail\PasswordResetEmail;


class UtilsMail {

    public static function createUserAccountEmail(string $email, string $name, string $password) {
        Mail::to($email)->send(new CreateUserAccountEmail($name, $password));
    }

    public static function otpSendEmail(string $email, string $name, string $password) {
        Mail::to($email)->send(new OtpSendEmail($name, $password));
    }

    public static function passwordReset(string $email, string $name, string $password) {
        Mail::to($email)->send(new PasswordResetEmail($name, $password));
    }
    
    public static function otpSend($email, $name, $pin) {
        $data['user_email'] = $email;
        $data['name'] = $name;
        $data['subject'] = 'বিদ্যাপীঠ পিন রিসেট ওটিপি';
        $data['body'] = 'আপনার পিন রিসেট করার ওটিপি হচ্ছে '.$pin.'। এটির মেয়াদ ৫ মিনিট। অনুগ্রহ করে এই সময়ের মধ্যেই ওটিপি প্রদান সম্পন্ন করুন। ধন্যবাদ।';
        $data['pin'] = $pin;
        $data['footer']='বিদ্যাপীঠ টিম।';
        // Mail::send('mail.otp-mail-page', $data, function ($message) use ($data) {
        Mail::send('mail.otp-send-email', $data, function ($message) use ($data) {
            $message->to(@$data['user_email']);
            $message->subject(@$data['subject']);
        });
    }

    public static function userAccountInfoSendEmail($email, $user, $password) {
        $institutionName = '';
        $loginUrl = '';
        $teacherName = @$user->name;
        $username = @$user->pdsid ?? @$user->caid;

        if (count(@$user->permission_access_modules) > 0) {
            $loginUrl = 'Login: ';
        }

        foreach (@$user->permission_access_modules as $permission_access) {
            $loginUrl .= $permission_access->domain . ' . ';
        }

        if (@$user->user_type_id == 1) {
            $institutionName =  @$user->institute->name;
            // $html = "Dear {$teacherName}, Please download NOIPUNNO teacher app: https://eklink.click/noipunno-android-app . For web visit: https://eklink.click/noipunno-teacher-web . Login ID: {$username}, PIN: {$password}. Thank you";
            $html = "শ্রদ্ধেয় {$teacherName}, {$institutionName} এ শিক্ষক হিসাবে আপনাকে যুক্ত করা হয়েছে। শিক্ষক হিসাবে যাবতীয় কার্যাবলী সম্পাদন করতে বিদ্যাপীঠ মোবাইল অ্যাপ". "<a href='https://eklink.click/noipunno-android-app'>ডাউনলোড</a>" ."করে লগইন করুন অথবা নিচের লিংকে প্রবেশ করুন।";
            $loginUrl = 'https://evaluation.noipunno.gov.bd' ;
        }
        elseif (@$user->user_type_id == 2) {
            $institutionName = 'for ' . @$user->institute->name;
            $username = @$user->suid ?? @$user->caid;
            $html = "Dear {$teacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        }
        elseif (@$user->user_type_id == 3) {
            $institutionName =  @$user->institute->name;
            $username = @$user->eiin ?? @$user->caid;
            // $html = "{$institutionName}, লগইন করুন: master.noipunno.gov.bd, ধরন: প্রতিষ্ঠান, User:  {$username}, PIN: {$password}, বিদ্যাপীঠ";
            $html = "আপনার প্রতিষ্ঠান {$institutionName} বিদ্যাপীঠ অ্যাপে সফলভাবে নিবন্ধিত হয়েছে। প্রতিষ্ঠান হিসেবে লগইন করতে নিচের লিংকে প্রবেশ করুন।";
            $loginUrl = 'https://master.noipunno.gov.bd';
        }
        else {
            $name = @$user->name;
            $username = @$user->caid;
            $html = "Dear {$name}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        }
        $data['user_email'] = $email;
        $data['username'] = $username;
        $data['password'] = $password;
        $data['loginUrl'] = $loginUrl;
        $data['subject'] = 'বিদ্যাপীঠ ইউজার আইডি';
        $data['body'] = $html;
        // $data['footer']='বিদ্যাপীঠ টিম।';
        Mail::send('mail.create-user-account-email', $data, function ($message) use ($data) {
            $message->to(@$data['user_email']);
            $message->subject(@$data['subject']);
        });
    }

    public static function userAccountInfoSendEmailOld($email, $user, $password) {
        $institutionName = '';
        $loginUrl = '';
        $teacherName = @$user->name;
        $username = @$user->pdsid ?? @$user->caid;

        if (count(@$user->permission_access_modules) > 0) {
            $loginUrl = 'Login: ';
        }

        foreach (@$user->permission_access_modules as $permission_access) {
            $loginUrl .= $permission_access->domain . ' . ';
        }

        if (@$user->user_type_id == 1) {
            $html = "Dear {$teacherName}, Please download NOIPUNNO teacher app: https://eklink.click/noipunno-android-app . For web visit: https://eklink.click/noipunno-teacher-web . Login ID: {$username}, PIN: {$password}. Thank you";
        }
        elseif (@$user->user_type_id == 2) {
            $institutionName = 'for ' . @$user->institute->name;
            $username = @$user->suid ?? @$user->caid;
            $html = "Dear {$teacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        }
        elseif (@$user->user_type_id == 3) {
            $institutionName =  @$user->institute->name;
            $username = @$user->eiin ?? @$user->caid;
            $html = "{$institutionName}, লগইন করুন: master.noipunno.gov.bd, ধরন: প্রতিষ্ঠান, User:  {$username}, PIN: {$password}, বিদ্যাপীঠ";
        }
        else {
            $name = @$user->name;
            $username = @$user->caid;
            $html = "Dear {$name}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        }
        $data['user_email'] = $email;
        $data['subject'] = 'বিদ্যাপীঠ ইউজার আইডি';
        $data['body'] = $html;
        $data['footer']='বিদ্যাপীঠ টিম।';
        Mail::send('mail.password-reset-email', $data, function ($message) use ($data) {
            $message->to(@$data['user_email']);
            $message->subject(@$data['subject']);
        });
    }
}