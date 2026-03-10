<?php

namespace App\Http\Controllers\Admin;

use App\Helper\UtilsMail;
use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserAccountRequest;
use App\Http\Requests\StoreUserAccountRequest;
use App\Http\Requests\UpdateUserAccountRequest;
use App\Models\UserAccount;
use App\Models\UserPermissionAccessModule;
use App\Models\UserType;
use App\Services\UserAccountService;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use App\Helper\UtilsEkShopSms;
use App\Models\Role;

class UserAccountController extends Controller
{
    private $userAccountService;

    public function __construct(UserAccountService $userAccountService)
    {
        $this->userAccountService = $userAccountService;
    }

    public function index(Request $request)
    {
        abort_if(Gate::denies('user_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $search = $request->search;
        $route_user_accounts = 'admin.user-accounts.index';
        $userAccounts = UserAccount::with([
            'permission_access_modules', 'user_type',
            'institute' => function ($query) {
                $query->where('user_type_id', 3);
                return $query;
            },
            'roles'
        ])
            ->where('user_type_id', 1)
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('caid', 'like', '%' . $search . '%')
                        ->orWhere('pdsid', 'like', '%' . $search . '%')
                        ->orWhere('index_no', 'like', '%' . $search . '%')
                        ->orWhere('eiin', 'like', '%' . $search . '%')
                        ->orWhere('phone_no', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.userAccounts.index', compact('userAccounts', 'search', 'route_user_accounts'));
    }
    public function userInstitute(Request $request)
    {
        abort_if(Gate::denies('institute_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $search = $request->search;
        $route_user_accounts = 'admin.user_institute';
        $userAccounts = UserAccount::with(['permission_access_modules', 'user_type'])
            ->where('user_type_id', 3)
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('eiin', 'like', '%' . $search . '%')
                        ->orWhere('caid', 'like', '%' . $search . '%')
                        // ->orWhere('phone_no', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.userAccounts.index', compact('userAccounts', 'search', 'route_user_accounts'));
    }

    public function userNative(Request $request)
    {
        abort_if(Gate::denies('native_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $search = $request->search;
        $route_user_accounts = 'admin.user_native';
        $userAccounts = UserAccount::with(['permission_access_modules', 'user_type'])
            ->where('user_type_id', 4)
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('caid', 'like', '%' . $search . '%')
                        ->orWhere('phone_no', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.userAccounts.index', compact('userAccounts', 'search', 'route_user_accounts'));
    }

    public function userSendSms(Request $request)
    {
        abort_if(Gate::denies('sms_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $search = $request->search;
        $route_user_accounts = 'admin.user_send_sms_page';
        $userAccounts = UserAccount::select('user_accounts.*', 'acm.user_permission_access_module_id as access_modules')
            ->with([
                'permission_access_modules', 'user_type',
                'institute' => function ($query) {
                    $query->where('user_type_id', 1);
                    return $query;
                }
            ])
            ->join('user_account_user_permission_access_module as acm', 'acm.user_account_id', '=', 'user_accounts.id')
            ->where('user_type_id', 1)
            // ->where('user_type_id', 3)
            ->where('is_sms_send', 3)
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('caid', 'like', '%' . $search . '%')
                        ->orWhere('pdsid', 'like', '%' . $search . '%')
                        // ->orWhere('index_no','like', '%' . $search . '%')
                        ->orWhere('eiin', 'like', '%' . $search . '%')
                        // ->orWhere('phone_no', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%');
                }
            })
            ->having('access_modules', 3)
            ->orderBy('created_at', 'desc')
            ->paginate(20);


        //     $userAccounts = UserAccount::select('user_accounts.*','acm.user_permission_access_module_id as access_modules')
        //     ->with(['permission_access_modules', 'user_type',
        //     'institute' => function ($query) {
        //         $query->where('user_type_id', 3);
        //         return $query;
        //     }])
        //     ->join('user_account_user_permission_access_module as acm', 'acm.user_account_id', '=', 'user_accounts.id')
        //   //  ->where('user_type_id', 1)
        //     ->where('user_type_id', 3)
        //  //   ->whereNull('is_sms_send')
        //     ->where('is_sms_send',3)
        //     ->where(function ($query) use ($search) {
        //         if($search) {
        //             $query->where('caid', 'like', '%' . $search . '%')
        //             ->orWhere('pdsid','like', '%' . $search . '%')
        //             ->orWhere('index_no','like', '%' . $search . '%')
        //             ->orWhere('eiin','like', '%' . $search . '%')
        //             ->orWhere('phone_no', 'like', '%' . $search . '%')
        //             ->orWhere('name', 'like', '%' . $search . '%');
        //         }
        //     })
        //     ->having('access_modules', 3)
        //     ->orderBy('created_at', 'desc')
        //     ->paginate(20);
        //  dd($userAccounts);
        return view('admin.userAccounts.sms-index', compact('userAccounts', 'search', 'route_user_accounts'));
    }

    /**
     * acutal sms send
     */
    public function sendSms()
    {
        abort_if(Gate::denies('user_account_send_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $userAccounts = UserAccount::select('user_accounts.*', 'acm.user_permission_access_module_id as access_modules')
            ->with(['permission_access_modules', 'user_type'])
            ->join('user_account_user_permission_access_module as acm', 'acm.user_account_id', '=', 'user_accounts.id')
            ->where('user_type_id', 1)
            ->having('access_modules', 3)
            ->orderBy('created_at', 'desc')
            ->whereNull('is_sms_send')
            ->limit(1)
            ->get();

        foreach ($userAccounts as  $account) {
            $password = rand(100000, 999999);
            if ($account->phone_no && !empty($password)) {
                UtilsEkShopSms::userAccountInfoSend('01675818025', $account, $password);
                $account->update([
                    'password' => Hash::make($password),
                    'password_changed_at' => null,
                    'is_sms_send' => 1
                ]);
            }
        }
        return redirect()->route('admin.user_send_sms_page');
    }
    /**
     * new sms send
     */
    public function sendSmsNew()
    {
        abort_if(Gate::denies('user_account_send_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $userAccounts = UserAccount::select('user_accounts.*', 'acm.user_permission_access_module_id as access_modules')
            ->with(['permission_access_modules', 'user_type'])
            ->join('user_account_user_permission_access_module as acm', 'acm.user_account_id', '=', 'user_accounts.id')

            ->where('user_type_id', 3)
            ->having('access_modules', 3)
            ->orderBy('created_at', 'desc')
            ->where('is_sms_send', 3)
            ->limit(500)
            ->get();

        foreach ($userAccounts as  $account) {
            $password = rand(100000, 999999); // $account->eiin;

            if ($account->phone_no && !empty($password)) {
                //need to check
                UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                $account->update([
                    'password' => Hash::make($password),
                    'password_changed_at' => null,
                    'is_sms_send' => 1
                ]);
            }
        }
        return redirect()->route('admin.user_send_sms_page');
    }
    public function create()
    {
        abort_if(Gate::denies('user_account_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permission_access_modules = UserPermissionAccessModule::where('status', 1)->pluck('name', 'id');
        $user_types = UserType::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
        $roles = Role::pluck('title', 'id');
        return view('admin.userAccounts.create', compact('permission_access_modules', 'user_types', 'roles'));
    }

    public function store(StoreUserAccountRequest $request)
    {
        $user_type_id = @$request->user_type_id;
        if ($user_type_id == 1) {
            $this->validate(request(), [
                'eiin' => 'required',
                'year' => 'required|digits:4',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
            ]);
        } else if ($user_type_id == 2) {
            $this->validate(request(), [
                'eiin' => 'required',
                'year' => 'required|digits:4',
                'class_id' => 'required',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
            ]);
        } else if ($user_type_id == 3) {
            $this->validate(request(), [
                'zila_id' => 'required',
                // 'upazila_id' => 'required',
                'year' => 'required|digits:4',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
            ]);
        } else if ($user_type_id == 4) {
            $this->validate(request(), [
                'name' => 'required',
                'phone_no' => 'required|numeric|bdPhone',
                'zila_id' => 'required',
                'password' => 'required',
                'user_type_id' => 'required',
            ]);
        }

        if (!empty(@$request->eiin) && $user_type_id == 3) {
            $userAccount = $this->userAccountService->findEiin($request->eiin);
            if (@$userAccount->caid) {
                return back()->with('error', 'already exists eiin');
            }
        } else {
            if (!empty($request->eiin)) {
                $userAccount = $this->userAccountService->findEiin($request->eiin);
                if (empty(@$userAccount)) {
                    return back()->with('error', 'Eiin not found');
                }
            }
        }

        if (!empty(@$request->pdsid) && empty(@$request->suid) && $user_type_id == 1) {
            $userAccount = $this->userAccountService->findPdsid($request->pdsid);
            if (@$userAccount->caid) {
                return back()->with('error', 'already exists pdsid');
            }
        }

        if (!empty(@$request->suid) && $user_type_id == 2) {
            $userAccount = $this->userAccountService->findSuid($request->suid);
            if (@$userAccount->caid) {
                return back()->with('error', 'already exists suid');
            }
        }

        try {
            DB::beginTransaction();
            $this->userAccountService->create($request->all());
            DB::commit();
            return redirect()->route('admin.user-accounts.index');
        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());;
        }
    }

    public function edit(UserAccount $userAccount)
    {
        abort_if(Gate::denies('user_account_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $permission_access_modules = UserPermissionAccessModule::where('status', 1)->pluck('name', 'id');

        $user_types = UserType::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');
        $roles = Role::pluck('title', 'id');

        $userAccount->load('permission_access_modules', 'user_type','roles');

        return view('admin.userAccounts.edit', compact('permission_access_modules', 'userAccount', 'user_types', 'roles'));
    }

    public function update(UpdateUserAccountRequest $request, UserAccount $userAccount)
    {
        $this->validate(request(), [
            'name' => 'required',
        ]);
        DB::beginTransaction();
        $this->userAccountService->update($userAccount->caid, $request->all());
        DB::commit();
        return redirect()->route('admin.user-accounts.index');
    }

    public function show(UserAccount $userAccount)
    {
        abort_if(Gate::denies('user_account_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userAccount->load('permission_access_modules', 'user_type');

        return view('admin.userAccounts.show', compact('userAccount'));
    }

    public function destroy(UserAccount $userAccount)
    {
        abort_if(Gate::denies('user_account_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userAccount->delete();

        return back();
    }

    public function massDestroy(MassDestroyUserAccountRequest $request)
    {
        $userAccounts = UserAccount::find(request('ids'));

        foreach ($userAccounts as $userAccount) {
            $userAccount->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function smsTeacher(Request $request)
    {
        $districts = DB::table('districts')->get();

        return view('admin.userAccounts.teacher-index', compact('districts'));
    }
    public function smsTeacherList(Request $request)
    {
        ini_set('max_execution_time', 3600);
        abort_if(Gate::denies('sms_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $district_id = $request->district_id;
        $userAccounts = UserAccount::select('caid', 'eiin', 'name', 'pdsid', 'phone_no', 'role', 'zila_id', 'is_sms_send', 'user_type_id')
            ->where('user_type_id', 1)
            ->where('zila_id', $district_id)
            ->where('is_sms_send', 3)
            ->where('role', 'teacher')
            ->whereNotNull('phone_no')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('admin.userAccounts.teacher-sms-index', compact('userAccounts', 'district_id'));
    }
    /**
     * new sms send
     */
    public function sendSmsTeacher($district_id)
    {
        ini_set('max_execution_time', 3600);
        abort_if(Gate::denies('user_account_send_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $userAccounts = UserAccount::where('user_type_id', 1)
            ->where('zila_id', $district_id)
            ->where('is_sms_send', 3)
            ->where('role', 'teacher')
            ->whereNotNull('phone_no')
            ->orderBy('created_at', 'desc')
            ->limit(500)
            ->get();
        foreach ($userAccounts as  $account) {
            $password = rand(100000, 999999); // $account->eiin;

            if ($account->phone_no && !empty($password)) {
                //need to check
                UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                $account->update([
                    'password' => Hash::make($password),
                    'password_changed_at' => null,
                    'is_sms_send' => 1
                ]);
            }
        }
        return redirect()->route('admin.teacher_send_sms_list', compact('district_id'));
    }

    public function sendSmsTeacher2($id)
    {
        // ini_set('max_execution_time', 3600);
        // abort_if(Gate::denies('user_account_send_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // $end_id = $id+10;
        for($i=$id; $i < $id+5; $i++){
            $userAccounts = UserAccount::where('user_type_id', 1)
            ->where('zila_id', $i)
            ->where('is_sms_send', 3)
            ->where('role', 'teacher')
            ->whereNotNull('phone_no')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            foreach ($userAccounts as  $account) {
                $password = rand(100000, 999999);

                if ($account->phone_no && !empty($password)) {
                    $abc = UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                    $account->update([
                        'password' => Hash::make($password),
                        'password_changed_at' => null,
                        'is_sms_send' => 1
                    ]);
                }
            }
        }
        return 'ok';
    }

    
}
