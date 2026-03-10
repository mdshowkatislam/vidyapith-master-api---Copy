<?php

namespace App\Helper;

use SoapClient;
use Exception;
use Illuminate\Support\Facades\Http;

class SmsService
{
    // protected static $soapClient;
    // protected static $username;
    // protected static $password;

    protected static $apiUrl = 'https://bulksmsbd.net/api/smsapi';
    protected static $apiKey;
    protected static $senderId;

    public static function init()
    {
        // self::$soapClient = new SoapClient("https://api2.onnorokomSMS.com/sendSMS.asmx?wsdl");
        // self::$username = env('ONNOROKOM_SMS_USER', 'your_username');
        // self::$password = env('ONNOROKOM_SMS_PASSWORD', 'your_password');

        self::$apiKey = config('app.BULKSMSBD_API_KEY');
        self::$senderId = config('app.BULKSMSBD_SENDER_ID');
    }

    public static function sendSMS($message, $number)
    {
        try {
            if (!self::$apiKey || !self::$senderId) {
                self::init();
            }

            $response = Http::get(self::$apiUrl, [
                'api_key'  => self::$apiKey,
                'senderid' => self::$senderId,
                'number'   => $number,
                'message'  => $message,
            ]);

            return $response->body();
        } catch (Exception $e) {
            return "Error: " . $e->getMessage();
        }
    }

    // public static function sendSMS($message, $number)
    // {
    //     try {
    //         if (!self::$soapClient) {
    //             self::init(); // Initialize if not already done
    //         }

    //         $params = [
    //             'userName'     => self::$username,
    //             'userPassword' => self::$password,
    //             'messageText'  => $message,
    //             'numberList'   => $number, 
    //             'smsType'      => "TEXT",
    //             'maskName'     => '',
    //             'campaignName' => '',
    //         ];

    //         $response = self::$soapClient->__call("OneToMany", [$params]);

    //         return $response->OneToManyResult; // API response
    //     } catch (Exception $e) {
    //         return "Error: " . $e->getMessage();
    //     }
    // }

}
