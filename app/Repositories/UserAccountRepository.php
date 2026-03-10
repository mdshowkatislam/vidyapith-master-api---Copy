<?php

namespace App\Repositories;

use App\Helper\UtilsEkShopSms;
use App\Helper\SmsService;
use App\Helper\UtilsMail;
use App\Helper\UtilsRedis;
use App\Models\SmsLog;
use App\Models\UserAccount;
use App\Models\UserPermissionAccessModule;
use App\Repositories\Interfaces\UserAccountRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserAccountRepository implements UserAccountRepositoryInterface
{
    private $remember_time;

    public function __construct()
    {
        $this->remember_time = now()->addHour(1);
    }
    public function create($data)
    {
        // Check for existing user to prevent duplicates
        $existingUser = $this->findExistingUser($data);
        if ($existingUser) {
            return $existingUser;
        }
        
        $password = $data['password'];
        $data['password'] = Hash::make($password);
        $data['login_allowed'] = 1;
        $userAccount = UserAccount::create($data);

        
        if (!$userAccount->eiin && $userAccount->user_type_id == 3) {
            $userAccount->eiin = $userAccount->caid;
            $userAccount->save();
        }
        
        if (@$data['caid']) {
            $userAccount->caid = @$data['caid'];
            $userAccount->save();
        }
        
        $userAccount->roles()->sync(@$data['roles'] ?? []);

        $userAccount->permission_access_modules()->sync(@$data['permission_access_modules'] ?? []);
        $account = $this->find($userAccount->caid, $userAccount->user_type_id);
        
        if (isset($data['is_foreign'])) {
            if (empty(@request()->is_disabled) && $data['is_foreign'] == 0) {
                // if(empty(@request()->is_disabled)) {
                if ($account->phone_no && !empty($password)) {
                    $loginUrl = 'http://self.bidyapith.com/';
                    $name = $account->name;
                    $id = $account->email ?? $account->phone_no;

                    $html = "Dear {$name}, Your User ID: {$id} and Pin: {$password}. {$loginUrl} Thank you";

                    $account->phone_no = $this->phoneNumberFormat($account->phone_no);
                    // $textSend=  UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                    $textSend=  SmsService::sendSMS($html, $account->phone_no);
                    $userAccount->update(['phone_no' => $account->phone_no ?? $userAccount->phone_no, 'is_sms_send' => 1]);
                    $sms_log = $this->smsLog($userAccount->eiin, $account->phone_no ?? $userAccount->phone_no, $html, $textSend, $account->caid ?? $account->pdsid ?? null);
                }
            } elseif ($data['is_foreign'] == 1) {
                if ($account->email && !empty($password)) {
                    // UtilsMail::userAccountInfoSendEmail($account->email, $account, $password);
                    $userAccount->update(['email' => $account->email ?? $userAccount->email, 'is_sms_send' => 1]);
                }
            }
        } else {
            if ($account->phone_no && !empty($password)) {
                $loginUrl = 'http://self.bidyapith.com/';
                $name = $account->name;
                $id = $account->email ?? $account->phone_no;
                
                $html = "Dear {$name}, Your User ID: {$id} and Pin: {$password}. {$loginUrl} Thank you";
                
                $account->phone_no = $this->phoneNumberFormat($account->phone_no);
                // $textSend=  UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                $textSend=  SmsService::sendSMS($html, $account->phone_no);
                $userAccount->update(['phone_no' => $account->phone_no ?? $userAccount->phone_no, 'is_sms_send' => 1]);
                $sms_log = $this->smsLog($userAccount->eiin, $account->phone_no ?? $userAccount->phone_no, $html, $textSend, $account->caid ?? $account->pdsid ?? null);
            }
        }
        $this->removeCache($userAccount);
        return $account;
    }

    public function getById($caid)
    {
        // return Cache::remember(UtilsRedis::user_accounts($caid), $this->remember_time, function () use ($caid) {
        return UserAccount::select("id", "name", "email", "phone_no", "caid", "eiin", "pdsid", 'index_no', 'user_type_id', 'division_id', 'zila_id', 'upazila_id', 'country_id', 'is_foreign', "login_allowed", "password_changed_at", "role")
            ->with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                },
                'user_type' => function ($query) {
                    $query->select("id", "name", "code");
                    return $query;
                }
            ])
            ->where('caid', $caid)
            ->first();
        // });
    }

    public function getByEmail($email)
    {
        // return Cache::remember(UtilsRedis::user_accounts($caid), $this->remember_time, function () use ($caid) {
        return UserAccount::select("id", "name", "email", "phone_no", "caid", "eiin", "pdsid", 'index_no', 'user_type_id', 'division_id', 'zila_id', 'upazila_id', 'country_id', 'is_foreign', "login_allowed", "password_changed_at", "role")
            ->with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                },
                'user_type' => function ($query) {
                    $query->select("id", "name", "code");
                    return $query;
                }
            ])
            ->where('email', $email)
            ->orwhere('phone_no', $email)
            ->first();
        // });
    }

    public function find($caid, $user_type_id = null)
    {
        /**
         * user_type_id 1 means teacher
         * user_type_id 2 means student
         * user_type_id 3 means institute
         * user_type_id 4 means admin
         */
        if ($user_type_id == 1) {
            // return Cache::remember(UtilsRedis::user_account_find($caid . $user_type_id), $this->remember_time, function () use ($caid, $user_type_id) {
            return UserAccount::with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                },
                'institute' => function ($query) {
                    $query->where('user_type_id', 3);
                    return $query;
                }
            ])
                ->where('caid', $caid)
                ->where('user_type_id', $user_type_id)
                ->orwhere('index_no', $caid)
                ->orwhere('pdsid', $caid)
                ->first();
            // });
        } else if ($user_type_id == 2) {
            // return Cache::remember(UtilsRedis::user_account_find($caid . $user_type_id), $this->remember_time, function () use ($caid, $user_type_id) {
            return UserAccount::with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                },
                'institute' => function ($query) {
                    $query->where('user_type_id', 3);
                    return $query;
                }
            ])
                ->where('caid', $caid)
                ->where('user_type_id', $user_type_id)
                ->orwhere('suid', $caid)
                ->first();
            // });
        } else if ($user_type_id == 3) {
            // return Cache::remember(UtilsRedis::user_account_find($caid . $user_type_id), $this->remember_time, function () use ($caid, $user_type_id) {
            return UserAccount::with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                }
            ])
                ->where('caid', $caid)
                ->where('user_type_id', $user_type_id)
                ->orwhere('eiin', $caid)
                ->first();
            // });
        } else {
            // return Cache::remember(UtilsRedis::user_account_find($caid . $user_type_id), $this->remember_time, function () use ($caid, $user_type_id) {
            return UserAccount::with([
                'permission_access_modules' => function ($query) {
                    $query->select("id", "name", "description", "domain");
                    return $query;
                }
            ])
                ->where('caid', $caid)
                ->orwhere('pdsid', $caid)
                ->where(function ($query) use ($user_type_id) {
                    if (!empty($user_type_id)) {
                        $query->where('user_type_id', $user_type_id);
                    }
                })
                ->first();
            // });
        }
    }

    public function findByEmail($email)
    {

        // return Cache::remember(UtilsRedis::user_account_find($caid . $user_type_id), $this->remember_time, function () use ($caid, $user_type_id) {
        return UserAccount::with([
            'permission_access_modules' => function ($query) {
                $query->select("id", "name", "description", "domain");
                return $query;
            },
            'institute' => function ($query) {
                $query->where('user_type_id', 3);
                return $query;
            }
        ])
            ->where('email', $email)
            ->orwhere('phone_no', $email)
            ->first();
        // });

    }

    public function findUser($caid, $user_type_id = null)
    {
        return UserAccount::with([
            'permission_access_modules' => function ($query) {
                $query->select("id", "name", "description", "domain");
                return $query;
            }
        ])
            ->where(function ($query) use ($user_type_id, $caid) {
                $query->where('eiin', $caid);
                if (!empty($user_type_id)) {
                    $query->where('user_type_id', $user_type_id);
                }
            })
            ->orwhere('pdsid', $caid)
            ->orWhere('caid', $caid)
            ->orwhere('index_no', $caid)
            ->where(function ($query) use ($user_type_id) {
                if (!empty($user_type_id)) {
                    $query->where('user_type_id', $user_type_id);
                }
            })
            ->first();
    }

    public function findEiin($eiin)
    {
        // return Cache::remember(UtilsRedis::user_find_eiin($eiin), $this->remember_time, function () use ($eiin) {
        return UserAccount::where('caid', $eiin)
            ->where('user_type_id', 3)
            ->orwhere('eiin', $eiin)
            ->first();
        // });
    }

    public function findPdsid($pdsid)
    {
        // return Cache::remember(UtilsRedis::user_find_pdsid($pdsid), $this->remember_time, function () use ($pdsid) {
        return UserAccount::with(['institute' => function ($query) {
            $query->where('user_type_id', 3);
            return $query;
        }])
            ->where('caid', $pdsid)
            ->where('user_type_id', 1)
            ->orwhere('pdsid', $pdsid)
            ->first();
        // });
    }

    public function findSuid($suid)
    {
        // return Cache::remember(UtilsRedis::user_find_suid($suid), $this->remember_time, function () use ($suid) {
        return UserAccount::with(['institute' => function ($query) {
            $query->where('user_type_id', 3);
            return $query;
        }])
            ->where('caid', $suid)
            ->where('user_type_id', 2)
            ->orwhere('suid', $suid)
            ->first();
        // });
    }

    public function findIndexNo($index_no)
    {
        return Cache::remember(UtilsRedis::user_find_index_no($index_no), $this->remember_time, function () use ($index_no) {
            return UserAccount::where('index_no', $index_no)->first();
        });
    }

    public function update($caid, $data)
    {
        $userAccount = UserAccount::where('caid', $caid)->first();

        if($data['roles'] ){
            $userAccount->roles()->sync($data['roles'] ?? []);
        }

        if (!empty($data['name'])) {
            $userAccount->update(['name' => $data['name']]);
        }
        if (!empty($data['pdsid'])) {
            $userAccount->update(['pdsid' => $data['pdsid']]);
        }

        if (!empty($data['email'])) {
            $userAccount->update(['email' => $data['email']]);
        }

        if (!empty($data['phone_no'])) {
            $userAccount->update(['phone_no' => $data['phone_no']]);
        }

        if (!empty($data['eiin'])) {
            $userAccount->update(['eiin' => $data['eiin']]);
        }

        if (!empty($data['role'])) {
            $userAccount->update(['role' => $data['role']]);
        }

        if (!empty($data['login_allowed'])) {
            $userAccount->update(['login_allowed' => $data['login_allowed']]);
        }

        if (!empty($data['division_id'])) {
            $userAccount->update(['division_id' => $data['division_id']]);
        }
        if (!empty($data['zila_id'])) {
            $userAccount->update(['zila_id' => $data['zila_id']]);
        }
        if (!empty($data['upazila_id'])) {
            $userAccount->update(['upazila_id' => $data['upazila_id']]);
        }
        if (!empty($data['is_sms_send'])) {
            $userAccount->update(['is_sms_send' => $data['is_sms_send']]);
        }
        if (!empty($data['board_id'])) {
            $userAccount->update(['board_id' => $data['board_id']]);
        }
        if (!empty($data['country_id'])) {
            $userAccount->update(['country_id' => $data['country_id']]);
        }
        if (!empty($data['is_foreign'])) {
            $userAccount->update(['is_foreign' => $data['is_foreign']]);
        }

        if (!empty($data['permission_access_modules'])) {
            $userAccount->permission_access_modules()->sync($data['permission_access_modules'] ?? []);
        }

        if (!empty($data['password'])) {
            $password = $data['password'];
            $account = $this->find($userAccount->caid, $userAccount->user_type_id);

            if (isset($data['is_foreign'])) {
                if (empty(@request()->is_disabled) && $data['is_foreign'] == 0) {
                    if ($account->phone_no && !empty($password)) {
                        $account->phone_no = $this->phoneNumberFormat($account->phone_no);
                        // UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                        $loginUrl = 'http://self.bidyapith.com/';
                        $name = $account->name;
                        $id = $account->email ?? $account->phone_no;
    
                        $html = "Dear {$name}, Your User ID: {$id} and Pin: {$password}. {$loginUrl} Thank you";
                        $textSend=  SmsService::sendSMS($html, $account->phone_no);
                        $sms_log = $this->smsLog($userAccount->eiin, $account->phone_no ?? $userAccount->phone_no, $html, $textSend, $account->caid ?? $account->pdsid ?? null);
                    }
                } elseif ($data['is_foreign'] == 1) {
                    if ($account->email && !empty($password)) {
                        // UtilsMail::userAccountInfoSendEmail($account->email, $account, $password);
                    }
                }
            } else {
                if ($account->phone_no && !empty($password)) {
                    $account->phone_no = $this->phoneNumberFormat($account->phone_no);
                    // UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                    // UtilsMail::userAccountInfoSendEmail($account->email, $account, $password);
                    $loginUrl = 'http://self.bidyapith.com/';
                    $name = $account->name;
                    $id = $account->email ?? $account->phone_no;

                    $html = "Dear {$name}, Your User ID: {$id} and Pin: {$password}. {$loginUrl} Thank you";
                    $textSend=  SmsService::sendSMS($html, $account->phone_no);
                    $sms_log = $this->smsLog($userAccount->eiin, $account->phone_no ?? $userAccount->phone_no, $html, $textSend, $account->caid ?? $account->pdsid ?? null);
                }
            }
            $userAccount->update([
                'phone_no' => $account->phone_no ?? $userAccount->phone_no,
                'password' => Hash::make($password),
                'password_changed_at' => null,
                'is_sms_send' => 1
            ]);
        }
        
        $this->removeCache($userAccount);

        return $userAccount;
    }

    public function changePassword($caid, $password)
    {
        $userAccount = UserAccount::where('caid', $caid)->first();
        if ($userAccount->phone_no && !empty($password)) {
            $loginUrl = 'http://self.bidyapith.com/';
            $name = $userAccount->name;
            $id = $userAccount->email ?? $userAccount->phone_no;

            $html = "Dear {$name}, Your User ID: {$id} and Pin: {$password}. {$loginUrl} Thank you";

            $userAccount->phone_no = $this->phoneNumberFormat($userAccount->phone_no);
            // $textSend=  UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
            $textSend=  SmsService::sendSMS($html, $userAccount->phone_no);
            $sms_log = $this->smsLog($userAccount->eiin, $account->phone_no ?? $userAccount->phone_no, $html, $textSend, $account->caid ?? $account->pdsid ?? null);
        }
        $userAccount->update([
            'password' => Hash::make($password),
            'password_changed_at' => Carbon::now(),
        ]);
        return $userAccount;
    }

    public function otp($caid, $type)
    {
        $userAccount = UserAccount::where('caid', $caid)->first();

        $pin = rand(1000, 9999);
        if ($type == 2) {
            if (@$userAccount->email && !empty($pin)) {
                UtilsMail::otpSend($userAccount->email, $userAccount->name, $pin);
            }
        } else {
            if (@$userAccount->phone_no && !empty($pin)) {
                $userAccount->phone_no = $this->phoneNumberFormat(@$userAccount->phone_no);
            $retunvalue=    UtilsEkShopSms::otpSend(@$userAccount->phone_no, $userAccount->name, $pin);
          //  $xmlObject = simplexml_load_string($retunvalue);
              //  $sms_log = $this->smsLog($userAccount->caid, $userAccount->user_type_id, 1, 'OTP sent');
                 $sms_log = $this->smsLog($userAccount->caid, $userAccount->user_type_id, 1, $retunvalue);
            }
        }
        $userAccount->update(['phone_no' => $userAccount->phone_no, 'pin' => $pin, 'pin_expire_at' => Carbon::now()->addMinutes(5)->format('Y-m-d H:i:s')]);
        $this->removeCache($userAccount);
        return $userAccount;
    }

    public function otpVerify($caid)
    {
        $userAccount = UserAccount::where('caid', $caid)->first();

        $password = rand(100000, 999999);
        $passwordHash = Hash::make($password);

        if ($userAccount->phone_no && !empty($password)) {
            $account = $this->find($userAccount->caid, $userAccount->user_type_id);
            $account->phone_no = $this->phoneNumberFormat($account->phone_no);
            UtilsEkShopSms::passwordReset($account->phone_no, $account->name, $password);
            // UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
            $sms_log = $this->smsLog($userAccount->caid, $userAccount->user_type_id, 3, 'Pin sent');
        }

        $userAccount->update([
            'phone_no' => $account->phone_no ?? $userAccount->phone_no,
            'password' => $passwordHash,
            'password_changed_at' => null
        ]);
        $this->removeCache($userAccount);
        return $userAccount;
    }

    private function removeCache(UserAccount $userAccount)
    {
        Cache::forget(UtilsRedis::user_accounts($userAccount->caid));
        Cache::forget(UtilsRedis::user_account_find($userAccount->caid . $userAccount->user_type_id));
        if (!@empty($userAccount->eiin)) {
            Cache::forget(UtilsRedis::user_find_eiin($userAccount->eiin));
        }
        if (!@empty($userAccount->pdsid)) {
            Cache::forget(UtilsRedis::user_account_find($userAccount->pdsid . $userAccount->user_type_id));
        }
        if (!@empty($userAccount->suid)) {
            Cache::forget(UtilsRedis::user_find_suid($userAccount->suid));
        }
        if (!@empty($userAccount->index_no)) {
            Cache::forget(UtilsRedis::user_account_find($userAccount->index_no . $userAccount->user_type_id));
            Cache::forget(UtilsRedis::user_find_index_no($userAccount->index_no));
        }
    }

    public function phoneNumberFormat($phone)
    {
        if (strpos($phone, '88') === 0) {
            $phone = substr($phone, 2); // Remove the first 3 characters
        } elseif (strpos($phone, '88') === 1) {
            $phone = substr($phone, 3);
        }
        $phone = preg_replace('/\D/', '', $phone);
        if ($phone && $phone[0] !== '0') {
            $phone = '0' . $phone;
        }
        $phone = substr($phone, -11);
        return $phone;
    }

    public function getUserById($caid)
    {
        return UserAccount::select("id", "name", "email", "phone_no", "caid", "eiin", "pdsid", 'index_no', 'user_type_id', "login_allowed", "password_changed_at", "role")
            ->where('caid', $caid)
            ->orWhere('eiin', $caid)
            ->orWhere('pdsid', $caid)
            ->orWhere('index_no', $caid)
            ->first();
    }

    public function smsLog($eiin, $mobile, $sms_content, $response, $send_user_id=null)
    {
        $data = json_decode($response, true);

        $statusCode = $data['response_code'] ?? 'unknown';
        $successMessage = $data['success_message'] ?? null;
        $errorMessage = $data['error_message'] ?? null;
        
        $sms_log                = new SmsLog();
        $sms_log->eiin          = $eiin;
        $sms_log->created_by    = auth()->user()->caid ?? auth()->user()->pdsid ?? null;
        $sms_log->send_user_id  = $send_user_id;
        $sms_log->status        = $statusCode == 202 ? 'success' : 'failed';
        $sms_log->count         = 1;
        $sms_log->length        = strlen($sms_content);
        $sms_log->type          = 'text';
        $sms_log->mobile        = $mobile;
        $sms_log->sms_content   = $sms_content;
        $sms_log->error_message = $statusCode == 202 ? $successMessage : $errorMessage;
        $sms_log->save();

        return $sms_log;
    }

    // public function smsLog($caid, $user_type_id, $type, $description,$sendsmsstatus=1)
    // {
    //     $sms_log = new SmsLog();
    //     $sms_log->caid = $caid;
    //     $sms_log->user_type_id = $user_type_id;
    //     $sms_log->type = $type;
    //     $sms_log->description = $description;
    //     $sms_log->send_status = $sendsmsstatus;
    //     $sms_log->save();

    //     return $sms_log;
    // }


    public function otpCountCheck($caid, $otp_count, $date)
    {
        $otp_flag = DB::connection('mysql2')->table('app_configs')->where('ac_item', 'daily_otp_limit')->first();

        $userAccount = UserAccount::where('caid', $caid)->first();
        if ($otp_count < $otp_flag->ac_value) {
            $userAccount->update([
                'otp_count' => $otp_count + 1,
                'otp_date' => date('Y-m-d'),
            ]);
            return true;
        } elseif ($otp_count >= $otp_flag->ac_value) {
            if ($date < date('Y-m-d') && $date != null) {
                $userAccount->update([
                    'otp_count' => 1,
                    'otp_date' => date('Y-m-d'),
                ]);
                return true;
            }
            else{
                return false;
            }
        }
    }

    /**
     * Find existing user by email or phone number to prevent duplicates
     * 
     * @param array $data
     * @return UserAccount|null
     */
    private function findExistingUser($data)
    {
        $query = UserAccount::query();
        
        // Check for existing user by email or phone number
        if (!empty($data['email']) || !empty($data['phone_no'])) {
            $query->where(function ($q) use ($data) {
                if (!empty($data['email'])) {
                    $q->where('email', $data['email']);
                }
                if (!empty($data['phone_no'])) {
                    $q->orWhere('phone_no', $data['phone_no']);
                }
            });
            
            // Also check by user_type_id if provided to be more specific
            if (!empty($data['user_type_id'])) {
                $query->where('user_type_id', $data['user_type_id']);
            }
            
            return $query->first();
        }
        
        return null;
    }
}
