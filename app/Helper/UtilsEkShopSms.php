<?php

namespace App\Helper;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;

class UtilsEkShopSms
{
    /**
     * @param $phone_no
     * @param $user
     * @param string $password
     * @return bool|mixed
     *
     *
     */
    public static function userAccountInfoSend($phone_no, $user, string $password)
    {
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
        // if(@$user->user_type_id == 1) {
        //     $institutionName = 'for ' . @$user->institute->name;
        //     $username = @$user->pdsid ?? @$user->caid;
        //     $html = "Dear {$teacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        // }

        elseif (@$user->user_type_id == 2) {
            $institutionName = 'for ' . @$user->institute->name;
            $username = @$user->suid ?? @$user->caid;
            $html = "Dear {$teacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        } elseif (@$user->user_type_id == 3) {
            $institutionName =  @$user->institute->name;
            $username = @$user->eiin ?? @$user->caid;
            $html = "{$institutionName}, লগইন করুন: master.noipunno.gov.bd, ধরন: প্রতিষ্ঠান, User:  {$username}, PIN: {$password}, বিদ্যাপীঠ";
        } elseif (@$user->user_type_id == 5) {
            $name = @$user->name;
            $html = "Dear {$name}, Your User ID for USEO Dashboard: {$username} and Pin: {$password}. {$loginUrl} Thank you";
        } else {
            $name = @$user->name;
            $html = "Dear {$name}, Your User ID: {$username} and Pin: {$password}. {$loginUrl} Thank you";
        }
        // $html = "Dear {$headTeacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";
        // "Dear {$headTeacherName}, Your user Id: {$username} and Pin: {$password} {$institutionName}. {$loginUrl} Thank you";

        $res =  UtilsEkShopSms::sendSms($phone_no, $html);
        return $res;
    }

    public static function otpSend(string $phone_no, string $name, string $pin)
    {
        $html = "{$pin} is your OTP. Please use within 5 mins.";
        $res =  UtilsEkShopSms::sendSms($phone_no, $html);
        return $res;
    }

    public static function passwordReset(string $phone_no, string $name, string $password)
    {
        $html = "Your new pin is {$password}. Please use this to login.";
        $res =  UtilsEkShopSms::sendSms($phone_no, $html);
        return $res;
    }

    public static function sendSms(string $phone_no, string $body)
    {
        // $smsText = html_entity_decode($body, ENT_COMPAT, 'ISO-8859-1');
        // $response = Http::get(config('app.ekshop_url'), [
        //     'passkey' =>  config('app.ekshop_passkey'),
        //     'smsText' => $smsText,
        //     'client' => config('app.ekshop_client'),
        //     'number' => $phone_no
        // ]);

        // if (!$response->ok()) {
        //     return false;
        // }
        // $result = json_decode($response->getBody(), true);
        // MyLogs::sms($result, $phone_no, $smsText);
        // return $result;
        return UtilsEkShopSms::sendSmsTest($phone_no,  $body);
    }

    public static function sendSmsTest($phone_no, $body)
    {
        $data = [
            'mobile' => $phone_no,
            'smsText' => $body
        ];
        return UtilsEkShopSms::robiAirtelSms($data);
    }

    public static function robiAirtelSms($data)
    {
        $username = '01911977037';
        $password = 'ea5afc8482';
        // $maskEkShop = 'Nodes';
        // $maskNode = 'Nodes';
            // $username = config('sms.user_name');
            // $password = config('sms.password');
            // $from_number = config('sms.from_number');
            $url = config('sms.url');

            $url = $url.'/SendTextMessage?Username=' . $username . '&Password=' . $password . '&From=' . $from_number . '&To=88' . $data['mobile'] . '&Message=' . urlencode($data['smsText']);

            $client = new Client([]);
            $promise1 = $client->getAsync($url)->then(
                function ($response) {
                    //  dd($response);
                    return $response->getBody();
                },
                function ($exception) {
                    //   dd($exception->getMessage());
                    return $exception->getMessage();
                }
            );
            $response = $promise1->wait();
           // // $xml = simplexml_load_string($response);
           // // $json = json_encode($xml, TRUE);
           // // $json2 = json_decode($json, true);
           // // MyLogs::sms($data, $data['phone_no'], $json);
          //  return ($response);
            return xmlToJson($response);

        //        return 'robi sms';
              // return UtilsEkShopSms::xmltoJson($response);
    }


public static function robiAirtelSmsWithMask($data)
    {
        $username = 'aspire';
        $password = 'ekShop@2020bd';
        $maskEkShop = 'ekShop';
        $maskNode = 'Nodes';

        $url = 'https://api.mobireach.com.bd/SendTextMessage?Username=' . $username . '&Password=' . $password . '&From=' . $maskEkShop . '&To=88' . $data['mobile'] . '&Message=' . urlencode($data['smsText']);

        $client = new Client([]);
        $promise1 = $client->getAsync($url)->then(
            function ($response) {
                return $response->getBody();
            },
            function ($exception) {
                return $exception->getMessage();
            }
        );
        $response = $promise1->wait();

        return xmlToJson($response);
    }

    public static function robiAirtelSms1($data)
    {
        $username = 'aspire';
        $password = 'noip@2022bD';
        $maskEkShop = 'Nodes';
        $maskNode = 'Nodes';

        $url = 'https://api.mobireach.com.bd/SendTextMessage?Username=' . $username . '&Password=' . $password . '&From=' . $maskEkShop . '&To=88' . $data['mobile'] . '&Message=' . urlencode($data['smsText']);

        $client = new \GuzzleHttp\Client(['verify' => false]);
        $response = $client->get($url);
        // dd($response);
        return @$response;
    }

    public static function newSms($data)
    {
        $sms_user = Http::withOptions(['verify' => false])->withHeaders([
            'Content-Type' => 'application/json',
        ])
            ->send('POST', 'https://revamp-api.mobireach.com.bd/auth/tokens', [
                'body' => '{
                "username":"test_dc_user",
                "password": "RedDot@2023"
            }',
            ])->json();

        $user_token = @$sms_user['payload'];

        $request_array = [
            "sender" => "25016",
            "msgType" => "T",
            "requestType" => "S",
            // "username" => "test_dc_user",
            // "password" => "RedDot@2023",
            "receiver" => '8801675818025',
            "contentType" => "1",
            "content" => "Test",
        ];

        $sms = Http::withOptions(['verify' => false])->withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => $user_token,
        ])
            ->send('POST', 'https://revamp-api.mobireach.com.bd/send-sms', [
                'body' => json_encode($request_array)
            ])->json();
    }
}
