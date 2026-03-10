<?php

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cookie;

if (!function_exists('toRawSql')) {
    function toRawSql($query) {
        $format = $query->toSql();
        $replacements = $query->getBindings();
        $to_raw_sql = preg_replace_callback('/\?/', function($matches) use (&$replacements) {
            return array_shift($replacements);
        }, $format);
        dd($to_raw_sql);
    }
}
function xmlToJson($xmlString) {
    // Load the XML string into a SimpleXMLElement object
    $xmlObject = simplexml_load_string($xmlString);

    // Convert the SimpleXMLElement object to a PHP array
 //   $array = json_decode(json_encode($xmlObject), true);

    // Encode the PHP array to JSON
    $json = json_encode($xmlObject);

    return $json;
}
if (!function_exists('dddd')) {
    function dddd($query)
    {
        dd($query->toArray());
    }
}

if (!function_exists('isApi')) {
    function isApi()
    {
        return Str::startsWith(request()->path(), 'api');
    }
}

if (!function_exists('getGuard')) {
    function getGuard()
    {
        // dd(Cookie::get());
        return 'teacher';
        if(session()->get('user_type_id')){
            if(session()->get('user_type_id') == 1){
                return 'teacher';
            }elseif(session()->get('user_type_id') == 2){
                return 'student';
            }elseif(session()->get('user_type_id') == 3){
                return 'institute';
            }elseif(session()->get('user_type_id') == 4){
                return 'native';
            }
        }else{
            if(request()->user_type_id == 1){
                return 'teacher';
            }elseif(request()->user_type_id == 2){
                return 'student';
            }elseif(request()->user_type_id == 3){
                return 'institute';
            }elseif(request()->user_type_id == 4){
                return 'native';
            }
        }
        // if (isAdmin()) {
        //     return 'admin';
        // } else {
        //     return 'member';
        // }
    }
}

if(!function_exists('trimNumeric')){
	function trimNumeric($number){
		$en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0","AM","PM","am","pm","Jan","Feb","Mar","Apr","May","Jun",'Jul',"Aug","Sep","Oct","Nov","Dec");
		$bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০","এ.এম","পি.এম","এ.এম","পি.এম","জানুয়ারী","ফেব্রুয়ারী","মার্চ","এপ্রিল","মে","জুন","জুলাই","অগাস্ট","সেপ্টেম্বর","অক্টোবর","নভেম্বর","ডিসেম্বর","খাল","রেগুলেটর", "এলএলপি");

		return preg_replace("/[^0-9]+/", "", str_replace($bn, $en, $number));
	}
}

if(!function_exists('bn2en')){
	function bn2en($number){
		$en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0","AM","PM","am","pm","Jan","Feb","Mar","Apr","May","Jun",'Jul',"Aug","Sep","Oct","Nov","Dec");
		$bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০","এ.এম","পি.এম","এ.এম","পি.এম","জানুয়ারী","ফেব্রুয়ারী","মার্চ","এপ্রিল","মে","জুন","জুলাই","অগাস্ট","সেপ্টেম্বর","অক্টোবর","নভেম্বর","ডিসেম্বর");
		return str_replace($bn, $en, $number);
	}
}

if(!function_exists('en2bn')){
	function en2bn($number) {
		$en = array("1", "2", "3", "4", "5", "6", "7", "8", "9", "0","AM","PM","am","pm","Jan","Feb","Mar","Apr","May","Jun",'Jul',"Aug","Sep","Oct","Nov","Dec","Saturday","Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Weekend");
		$bn = array("১", "২", "৩", "৪", "৫", "৬", "৭", "৮", "৯", "০","এ.এম","পি.এম","এ.এম","পি.এম","জানুয়ারী","ফেব্রুয়ারী","মার্চ","এপ্রিল","মে","জুন","জুলাই","অগাস্ট","সেপ্টেম্বর","অক্টোবর","নভেম্বর","ডিসেম্বর","শনিবার","রবিবার","সোমবার","মঙ্গলবার","বুধবার","বৃহস্পতিবার","শুক্রবার","সাপ্তাহিক ছুটি");
		return str_replace($en, $bn, $number);
	}
}

if(!function_exists('mobileBrowserTurnOff')){
	function mobileBrowserTurnOff($userAgent) {
        if (strpos($userAgent, 'Android') !== false || strpos($userAgent, 'iPhone') !== false || strpos($userAgent, 'iPad') !== false) {
            return true;
            // abort_if(true, Response::HTTP_FORBIDDEN, 'You are not able to access Mobile , Please do it Desktop or Laptop');
            // $aa= response()->json(['device' => 'mobile']);
        } else {
            return false;
            // $bb= response()->json(['device' => 'web']);
        }
	}
}