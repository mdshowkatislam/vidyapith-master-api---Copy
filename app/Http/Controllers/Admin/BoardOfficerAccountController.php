<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserAccountRequest;
use App\Http\Requests\StoreUserAccountRequest;
use App\Http\Requests\UpdateUserAccountRequest;
use App\Models\UserAccount;
use App\Models\UserPermissionAccessModule;
use App\Models\UserType;
use App\Services\UserAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use App\Helper\UtilsEkShopSms;
use App\Models\Role;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;

class BoardOfficerAccountController extends Controller
{
    private $userAccountService;
    private $master_base_url;

    public function __construct(UserAccountService $userAccountService)
    {
        $this->userAccountService = $userAccountService;
        $this->master_base_url = config('app.master_base_url') . '/boards';
    }
    public function index(Request $request)
    {
        abort_if(Gate::denies('user_account_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $search = $request->search;
        $route_user_accounts = 'admin.board-officer-accounts.index';
        $userAccounts = UserAccount::with(['permission_access_modules', 'user_type'])
            ->where('user_type_id', 6)
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('caid', 'like', '%' . $search . '%')
                        ->orWhere('phone_no', 'like', '%' . $search . '%')
                        ->orWhere('name', 'like', '%' . $search . '%')
                        ->orWhere('pdsid', 'like', '%' . $search . '%');
                }
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

            $roles = Role::whereIn('id', [10])->orderBy('id', 'desc')->get();
        return view('admin.board_officer.index', compact('userAccounts', 'search', 'route_user_accounts', 'roles'));
    }

    public function create()
    {
        abort_if(Gate::denies('user_account_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data['permission_access_modules'] = UserPermissionAccessModule::where('status', 1)->where('id', 2)->pluck('name', 'id');
        $data['user_type'] = UserType::findOrFail(5);
        $data['roles'] = Role::whereIn('id', [10])->orderBy('id', 'desc')->get();
        $data['boards'] = DB::connection('mysql2')->table('boards')->where('rec_status', 1)->get();
        // $response = Http::withHeaders([
        //     'Content-Type' => 'application/json',
        //     'accept' => 'application/json',
        // ])
        //     ->withOptions([
        //         'verify' => false
        //     ])
        //     ->get($this->master_base_url);
        // $result = (object) json_decode($response->getBody(), true);
        // dd($result);
        return view('admin.board_officer.create', $data);
    }
    public function show($userAccountId)
    {
        abort_if(Gate::denies('user_account_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $userAccount = UserAccount::find($userAccountId);
        $userAccount->load('permission_access_modules', 'user_type');
        $roles = Role::whereIn('id', [10])->orderBy('id', 'desc')->get();

        return view('admin.board_officer.show', compact('userAccount', 'roles'));
    }

    public function store(StoreUserAccountRequest $request)
    {
        // $user_type_id = @$request->user_type_id;
        $this->validate(request(), [
            'name' => 'required',
            'phone_no' => 'required|numeric|bdPhone',
            'board_id' => 'required',
            'password' => 'required',
            // 'user_type_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $this->userAccountService->create($request->all());
            DB::commit();
            return redirect()->route('admin.board-officer-accounts.index');
        } catch (Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());;
        }
    }

    public function edit($userAccountId)
    {
        abort_if(Gate::denies('user_account_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $data['permission_access_modules'] = UserPermissionAccessModule::where('status', 1)->where('id', 2)->pluck('name', 'id');
        $data['user_type'] = UserType::findOrFail(6);
        $data['userAccount'] = UserAccount::find($userAccountId);
        $data['userAccount']->load('permission_access_modules', 'user_type');
        $data['roles'] = Role::whereIn('id', [10])->orderBy('id', 'desc')->get();
        $data['boards'] = DB::connection('mysql2')->table('boards')->where('rec_status', 1)->get();
        return view('admin.board_officer.edit', $data);
    }

    public function update(Request $request, $userAccountId)
    {
        $this->validate(request(), [
            'name' => 'required',
            'phone_no' => 'required|numeric|bdPhone',
            'board_id' => 'required',
        ]);
        DB::beginTransaction();
        $userAccount = UserAccount::find($userAccountId);
        $this->userAccountService->update($userAccount->caid, $request->all());
        DB::commit();
        return redirect()->route('admin.board-officer-accounts.index');
    }
}
