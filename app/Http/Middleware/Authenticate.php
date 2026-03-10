<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;
use App\Helper\UtilsCookie;
use App\Helper\UtilsPassportToken;
use App\Models\UserAccount;
use Auth;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        $decoded_token = UtilsPassportToken::dirtyDecode(UtilsCookie::getCookie());
     
        if ($decoded_token['valid']) {
            $timeDifference = strtotime(date($decoded_token['expires_at'])) - strtotime(now());
            $user = UserAccount::where('caid', @$decoded_token['user_caid'])->first();
            if ($timeDifference > 0 && !empty($user->caid)) {
                Auth::guard('sso')->login($user);
                return route('home.index');
            } else {
                return $request->expectsJson() ? null : route('account.login');
            }
        } else {
            if($request->route()->getPrefix() == '/admin'){
                return route('admin.account.login.page');
            } else {
                return $request->expectsJson() ? null : route('account.login');
            }
        }
    }
}
