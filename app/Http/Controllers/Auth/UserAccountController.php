<?php

namespace App\Http\Controllers\Auth;

use Auth;
use Session;
use Exception;
use App\Helper\UtilsToken;
use App\Helper\UtilsCookie;

use App\Models\UserAccount;
use App\Models\LandingPageSlider;
use App\Services\LogService;
use Illuminate\Http\Request;
use App\Helper\UtilsPassportToken;

use App\Http\Controllers\Controller;
use App\Services\UserAccountService;
use Faker\Provider\UserAgent;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class UserAccountController extends Controller
{
    private $userAccountService;
    private $logService;

    public function __construct(UserAccountService $userAccountService, LogService $logService)
    {
        $this->userAccountService = $userAccountService;
        $this->logService = $logService;
    }

    public function login(Request $request)
    {
        if (mobileBrowserTurnOff($request->userAgent())) {
            return view(view: 'layouts.mobile_browser_message');
        }
        $title = "লগইন";
        try {
            $redirect_uri = @$request->redirect_uri;
            $user = auth('sso')->user();

            // $sliders = LandingPageSlider::where('rec_status', 1)->orderBy('sort_order', 'asc')->get();

            if ($user) {
                return redirect()->route('home.index');
                // return view('auth/sso/index_maintenance');
            }
            return view('auth/sso/account-login')->with(compact('title', 'redirect_uri'));
            // return view('auth/sso/index_maintenance');
        } catch (Exception $e) {
            return view('errors/404');
        }
    }

    public function verify(Request $request)
    {
        $this->validate(request(), [
            // 'user_type_id' => 'required',
            'caid' => 'required|max:30',
            'password' => 'required|min:5',
        ]);
        // $exist_user = UserAccount::where('caid', $request->caid)->orwhere('pdsid', $request->caid)->first();
        // dd($exist_user);
        // if($request->caid[0] == 4){
        //     $request['user_type_id'] = 4;
        // }

        try {
            $redirect_uri = @$request->redirect_uri;
            if ($request->user_type_id) {
                $user = $this->userAccountService->findUser($request->caid, $request->user_type_id);
            } else {
                $user = $this->userAccountService->findUser($request->caid);
            }
            // $user = $this->userAccountService->find($request->caid, $request->user_type_id);

            if (empty($user)) {
                return back()->with('error', 'আপনার ইউজার আইডিটি ভুল হয়েছে। অনুগ্রহ করে সঠিক ইউজার দিন।');
            }

            $permissions = $user->permission_access_modules->toArray();
            $permission = array_column($permissions, 'id');
            if (in_array(4, $permission) === true && $user->user_type_id == 1) {
                return back()->with('error', 'বিষয় শিক্ষক ড্যাসবোর্ডের জন্য <a href="https://evaluation.noipunno.gov.bd">https://evaluation.noipunno.gov.bd</a> লিংকে প্রবেশ করুন।');
            }
            if (@$user->login_allowed != 1) {
                return back()->with('error', 'আপনার আইডিটি এই মুহূর্তে সাময়িকভাবে ব্লক রয়েছে।');
            }

            if (Auth::guard('sso')->attempt(['caid' => $user->caid, 'password' => $request->password], $request->remember)) {
                $getToken =  UtilsToken::getToken($user);
                $token =  $getToken['access_token'];
                UtilsCookie::setCookie($token);
                $this->logService->create();

                if ($redirect_uri) {
                    return Redirect::to("${redirect_uri}?token=${token}");
                } else {
                    return redirect()->route('home.index')->with('success', 'Success Login');
                }
            } else {
                return back()->with('error', 'আপনার পিনটি ভুল হয়েছে। অনুগ্রহ করে সঠিক পিনটি দিন।');
            }
        } catch (Exception $e) {
            // log file add korte hobe
            return back()->with('error', 'দুঃখিত। অনুগ্রহপূর্বক আবার চেষ্টা করুন।');
        }
    }

    // after remove this function
    public function handleProjectCaCallback(Request $request)
    {
        $decoded_token = UtilsPassportToken::dirtyDecode(UtilsCookie::getCookie());
        if ($decoded_token['valid']) {
            $token_exists = UtilsPassportToken::existsValidToken(
                @$decoded_token['token_id'],
                @$decoded_token['user_id']
            );

            if (@$token_exists) {
                Auth::guard('sso')->login(UserAccount::find($decoded_token['user_id']));
                return redirect()->route('home.index');
            } else {
                return redirect()->route('account.login');
            }
        } else {
            return redirect()->route('account.login');
        }
    }

    public function showChangePassword()
    {
        $title = 'রিসেট পিন';
        try {
            return view('auth/sso/show-change-password')->with(compact('title'));
        } catch (Exception $e) {
            return view('errors/404');
        }
    }

    public function changePassword(Request $request)
    {
        $this->validate(request(), [
            'password' => 'required|confirmed|min:6'
        ]);

        try {
            $this->userAccountService->changePassword(auth()->user()->caid, $request->password);
            return redirect()->route('home.index')->with('success', 'Success Login');
        } catch (Exception $exc) {
            // log file add korte hobe
            return back()->with('error', 'দুঃখিত। অনুগ্রহপূর্বক আবার চেষ্টা করুন।');
        }
    }
    public function changePin(Request $request)
    {
        $this->validate(request(), [
            'password' => 'required|confirmed|min:6'
        ]);

        try {
            $caid = Session::get('caid');
            // $this->userAccountService->changePassword($caid, $request->password);
            $user = UserAccount::where('caid', $caid)->orWhere('pdsid', $caid)->orWhere('eiin', $caid)->orWhere('index_no', $caid)->first();
            $this->userAccountService->changePassword($user->caid, $request->password);
            return redirect()->route('home.index')->with('success', 'Success Login');
        } catch (Exception $exc) {
            // log file add korte hobe
            return back()->with('error', 'দুঃখিত। অনুগ্রহপূর্বক আবার চেষ্টা করুন।');
        }
    }

    public function showResetPassword(Request $request)
    {
        if (mobileBrowserTurnOff($request->userAgent())) {
            return view('layouts.mobile_browser_message');
        }
        if ($request->caid) {
            $request_data = $request->all();
            $request_data['user_type_id'] = 3;
            Session::put('user_type_id', @$request_data['user_type_id']);
            Session::put('caid', @$request->caid);
            $userAccountFind = $this->userAccountService->find(@$request->caid, 3);
            // dd($userAccountFind);
            if (empty($userAccountFind)) {
                return back()->with('error', 'ইউজার খুঁজে পাওয়া যায় নি।');
            }
            $title = 'রিসেট পিন';

            if ($userAccountFind->phone_no) {
                $userAccountFind->phone_no = $this->userAccountService->phoneNumberFormat(@$userAccountFind->phone_no);
                $masked_phone = substr(@$userAccountFind->phone_no, 0, 5) . str_repeat("*", 4) . substr(@$userAccountFind->phone_no, -2);
            } else {
                $masked_phone = '';
            }
            if ($userAccountFind->email) {
                $masked_email = substr(@$userAccountFind->email, 0, 4) . str_repeat("*", 8) . substr(@$userAccountFind->email, -5);
            } else {
                $masked_email = '';
            }
            return view('auth/sso/show-phone-reset-password')->with(compact('title', 'userAccountFind', 'request_data', 'masked_phone', 'masked_email'));
        }
        $title = 'রিসেট পিন';
        try {
            return view('auth/sso/show-reset-password')->with(compact('title'));
        } catch (Exception $e) {
            return view('errors/404');
        }
    }

    public function showPhoneResetPassword(Request $request)
    {
        if (mobileBrowserTurnOff($request->userAgent())) {
            return view('layouts.mobile_browser_message');
        }
        $this->validate(request(), [
            'user_type_id' => 'required',
            'caid' => 'required'
        ]);
        try {
            $request_data = $request->all();
            Session::put('user_type_id', @$request->user_type_id);
            Session::put('caid', @$request->caid);
            $userAccountFind = $this->userAccountService->find(@$request->caid, @$request->user_type_id);
            if (empty($userAccountFind)) {
                return redirect()->route('account.password-reset.get')->with('error', 'ইউজার খুঁজে পাওয়া যায় নি।');
            }
            $title = 'রিসেট পিন';

            // if (strpos($userAccountFind->phone_no, '88') === 0) {
            //     $userAccountFind->phone_no = substr($userAccountFind->phone_no, 2); // Remove the first 3 characters
            // }
            // elseif(strpos($userAccountFind->phone_no, '88') === 1){
            //     $userAccountFind->phone_no = substr($userAccountFind->phone_no, 3);
            // }
            // $userAccountFind->phone_no = preg_replace('/\D/', '', $userAccountFind->phone_no);

            if ($userAccountFind->phone_no) {
                $userAccountFind->phone_no = $this->userAccountService->phoneNumberFormat(@$userAccountFind->phone_no);
                $masked_phone = substr(@$userAccountFind->phone_no, 0, 5) . str_repeat("*", 4) . substr(@$userAccountFind->phone_no, -2);
            } else {
                $masked_phone = '';
            }
            // $masked_phone = $userAccountFind->phone_no;

            return view('auth/sso/show-phone-reset-password')->with(compact('title', 'userAccountFind', 'request_data', 'masked_phone'));
        } catch (Exception $e) {
            return view('errors/404');
        }
    }

    public function otp(Request $request)
    {
        if (mobileBrowserTurnOff($request->userAgent())) {
            return view('layouts.mobile_browser_message');
        }
        $this->validate(request(), [
            'user_type_id' => 'required',
            'caid' => 'required'
        ]);
        try {
            Session::put('user_type_id', @$request->user_type_id);
            Session::put('caid', @$request->caid);
            $userAccountFind = $this->userAccountService->find(@$request->caid, @$request->user_type_id);

            if (empty($userAccountFind)) {
                return back()->with('error', 'ইউজার খুঁজে পাওয়া যায় নি।');
            }
            // if($userAccountFind->role != 'institute'){
            //     return back()->with('error', 'বিষয় শিক্ষকের রিসেট পিন বর্তমানে বন্ধ রয়েছে।');
            // }

            $otp_count_check = $this->userAccountService->otpCountCheck(@$userAccountFind->caid, @$userAccountFind->otp_count, $userAccountFind->otp_date);

            if (!$otp_count_check) {
                return redirect()->route('account.login')->with('error', 'আপনি ওটিপি প্রাপ্তির সর্বোচ্চ সীমা অতিক্রম করেছেন। আগামীকাল পুনরায় চেষ্টা করুন অথবা কাস্টমার সাপোর্টে যোগাযোগ করুন।');
            }

            $this->userAccountService->otp(@$userAccountFind->caid, $request->otp_send_option);
            if ($request->otp_send_option == 2) {
                return redirect()->route('account.password-show-otp')->with('message', 'আপনার ইমেইল এ ওটিপি প্রেরন করা হয়েছে।');
            } else {
                return redirect()->route('account.password-show-otp')->with('message', 'আপনার মোবাইলে ওটিপি প্রেরন করা হয়েছে।');
            }
        } catch (Exception $exc) {
            // log file add korte hobe
            return back()->with('error', 'দুঃখিত। অনুগ্রহপূর্বক আবার চেষ্টা করুন।');
        }
    }

    public function showOtp()
    {
        $title = 'ওটিপি পাঠান';
        try {
            return view('auth/sso/show-otp')->with(compact('title'));
        } catch (Exception $e) {
            return view('errors/404');
        }
    }

    public function otpVerify(Request $request)
    {
        $this->validate(request(), [
            'pin' => 'required|min:4'
        ]);
        try {
            $caid = Session::get('caid');
            $user_type_id = Session::get('user_type_id');
            $userAccountFind = $this->userAccountService->find(@$caid, $user_type_id);

            if (empty(@$userAccountFind->id)) {
                return back()->with('error', 'আপনার আইডি সঠিক নয়।');
            }

            // OTP Time expired off. Need to on it in future

            // $timeDifference = strtotime(date($userAccountFind->pin_expire_at)) - strtotime(now());
            // if ($timeDifference < 0) {
            //     return back()->with('error', 'Pin expired');
            // }

            if ($userAccountFind->pin != $request->pin) {
                return back()->with('error', 'আপনার ওটিপি সঠিক নয়।');
            }

            $this->userAccountService->otpVerify(@$userAccountFind->caid);
            return redirect(route('account.login'))->with('success', 'আপনার মোবাইলে পিনটি প্রেরন করা হয়েছে।');
        } catch (Exception $exc) {
            return back()->with('error', 'আপনার আইডি সঠিক নয়।');
        }
    }

    public function otpVerifyChangePin(Request $request)
    {
        $code1 = $request->code1;
        $code2 = $request->code2;
        $code3 = $request->code3;
        $code4 = $request->code4;

        $pin = $code1 . $code2 . $code3 . $code4;

        // $this->validate(request(), [
        //     'pin' => 'required|min:4'
        // ]);

        try {
            $caid = Session::get('caid');
            $user_type_id = Session::get('user_type_id');

            $userAccountFind = $this->userAccountService->find(@$caid, @$user_type_id);

            if (empty($userAccountFind)) {
                return back()->with('error', 'আপনার আইডি সঠিক নয়।');
            }
            if ($userAccountFind->pin != $pin) {
                return back()->with('error', 'আপনার ওটিপি সঠিক নয়।');
            }
            $title = 'রিসেট পিন';

            return view('auth/sso/show-change-pin')->with(compact('title'));
        } catch (Exception $exc) {
            return back()->with('error', 'আপনার আইডি সঠিক নয়।');
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('sso')->logout();
        Session::flush();
        UtilsCookie::deleteCookie();
        return redirect(route('account.login'));
    }
}
