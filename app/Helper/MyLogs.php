<?php

namespace App\Helper;

use Exception;
use Illuminate\Http\Request;
use File;

class MyLogs {

    public static function sms($request, $phone_no, $smsText) {
        try {
            date_default_timezone_set('Asia/Dhaka');
         
            $dr = storage_path() . '/logs/sms/';
            if (!file_exists($dr)) {
                File::makeDirectory($dr, 0775, true, true);
            }
            $log_file = $dr . 'log-' . date("Y-m-d") . '.txt';

            $request['smsText'] = $smsText;
            $dataToLog = array(
                ' - *******************   sms GET '.$phone_no.' **************' . PHP_EOL,
                ' - *******************   sms GET  **************' . PHP_EOL,
                date("Y-m-d H:i:s") . PHP_EOL, //Custom text
                json_encode($request, true) . PHP_EOL,
                '*******************   end  **************' . PHP_EOL,
            );
            $data = implode(" - ", $dataToLog);
            $data .= PHP_EOL;

            file_put_contents($log_file, $data, FILE_APPEND); 
        } catch (Exception $ex) {
            print_r($ex);
        }
    }

    public static function login(Request $request, $table = NULL, $method = NULL) {
        try {
            date_default_timezone_set('Asia/Dhaka');
            if (in_array($request->method(), ['PATCH', 'POST', 'PUT', 'DELETE'])) {
                $method = isset($method) ? $method : $request->method();
                $dr = storage_path() . '/logs/login/';
                if (!file_exists($dr)) {
                    File::makeDirectory($dr, 0775, true, true);
                }
                $log_file = $dr . 'log-login-' . date("Y-m-d") . '.txt';
                $dataToLog = array(
                    ' - *******************   ' . $table . '  ' . $method . '  **************' . PHP_EOL,
                    date("Y-m-d H:i:s") . PHP_EOL, //Custom text
                    json_encode(array_merge(
                                    [
                        'username' => @$request->username,
                                    ], [
                        'host' => $request->header('host'),
                        'ip' => $request->ip(),
                        'origin' => $request->header('origin'),
                        'referer' => $request->header('referer'),
                        'user-agent' => $request->header('user-agent')
                                    ]
                            ), true) . PHP_EOL,
                    '*******************   end  **************' . PHP_EOL,
                );
                $data = implode(" - ", $dataToLog);
                $data .= PHP_EOL;
                file_put_contents($log_file, $data, FILE_APPEND);
            }
        } catch (Exception $ex) {
            print_r($ex);
        }
    }

}