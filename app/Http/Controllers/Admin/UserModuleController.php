<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserModuleRequest;
use App\Http\Requests\StoreUserModuleRequest;
use App\Http\Requests\UpdateUserModuleRequest;
use App\Models\UserModule;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserModuleController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('user_module_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userModules = UserModule::all();

        return view('admin.userModules.index', compact('userModules'));
    }

    public function create()
    {
        abort_if(Gate::denies('user_module_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.userModules.create');
    }

    public function store(StoreUserModuleRequest $request)
    {
        $userModule = UserModule::create($request->all());

        return redirect()->route('admin.user-modules.index');
    }

    public function edit(UserModule $userModule)
    {
        abort_if(Gate::denies('user_module_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.userModules.edit', compact('userModule'));
    }

    public function update(UpdateUserModuleRequest $request, UserModule $userModule)
    {
        $userModule->update($request->all());

        return redirect()->route('admin.user-modules.index');
    }

    public function show(UserModule $userModule)
    {
        abort_if(Gate::denies('user_module_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userModule->load('permissionUserAccounts');

        return view('admin.userModules.show', compact('userModule'));
    }

    public function destroy(UserModule $userModule)
    {
        abort_if(Gate::denies('user_module_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userModule->delete();

        return back();
    }

    public function massDestroy(MassDestroyUserModuleRequest $request)
    {
        $userModules = UserModule::find(request('ids'));

        foreach ($userModules as $userModule) {
            $userModule->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
