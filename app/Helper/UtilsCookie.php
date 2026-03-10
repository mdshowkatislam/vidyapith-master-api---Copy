<?php

namespace App\Helper;

use Illuminate\Support\Facades\Cookie;


class UtilsCookie {

    public static $name = 'ca-token';
    public static $expire = 60 * 24 * 100; // last is day;

    public static function setCookie($uuid) {
        Cookie::queue(Cookie::make(UtilsCookie::$name, $uuid, UtilsCookie::$expire, '/', config('app.auth_domain')));
    }

    public static function getCookie() {
        return Cookie::get(UtilsCookie::$name);
    }

    public static function deleteCookie() {
        return Cookie::queue(Cookie::forget(UtilsCookie::$name, null, config('app.auth_domain')));
    }
}