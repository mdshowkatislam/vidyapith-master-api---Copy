<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Gate;

use Exception;

use App\Helper\UtilsCookie;
use App\Helper\UtilsPassportToken;

class AuthSSOGates
{
    public function handle($request, Closure $next)
    {
        try {
            $hostUrl = $request->getHttpHost();
            if (!str_contains($hostUrl, 'localhost:8000')) {
                $decoded_token = UtilsPassportToken::dirtyDecode(UtilsCookie::getCookie());
                if ($decoded_token['valid']) {
                    $timeDifference = strtotime(date($decoded_token['expires_at'])) - strtotime(now());
                    if ($timeDifference < 0) {
                        return redirect()->route('account.logout');
                    } 
                } else {
                    return redirect()->route('account.logout');
                }
            }
        } catch (Exception $exc) {
            return redirect()->route('account.logout');
        }
        
        return $next($request);
    }
}
