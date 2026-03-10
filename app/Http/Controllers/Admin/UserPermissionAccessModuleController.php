<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyUserPermissionAccessModuleRequest;
use App\Http\Requests\StoreUserPermissionAccessModuleRequest;
use App\Http\Requests\UpdateUserPermissionAccessModuleRequest;
use App\Models\UserPermissionAccessModule;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserPermissionAccessModuleController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('user_permission_access_module_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userPermissionAccessModules = UserPermissionAccessModule::all();

        return view('admin.userPermissionAccessModules.index', compact('userPermissionAccessModules'));
    }

    public function create()
    {
        abort_if(Gate::denies('user_permission_access_module_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.userPermissionAccessModules.create');
    }

    public function store(StoreUserPermissionAccessModuleRequest $request)
    {
        $userPermissionAccessModule = UserPermissionAccessModule::create($request->all());

        return redirect()->route('admin.user-permission-access-modules.index');
    }

    public function edit(UserPermissionAccessModule $userPermissionAccessModule)
    {
        abort_if(Gate::denies('user_permission_access_module_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.userPermissionAccessModules.edit', compact('userPermissionAccessModule'));
    }

    public function update(UpdateUserPermissionAccessModuleRequest $request, UserPermissionAccessModule $userPermissionAccessModule)
    {
        $userPermissionAccessModule->update($request->all());

        return redirect()->route('admin.user-permission-access-modules.index');
    }

    public function show(UserPermissionAccessModule $userPermissionAccessModule)
    {
        abort_if(Gate::denies('user_permission_access_module_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userPermissionAccessModule->load('permissionAccessModulesUserAccounts');

        return view('admin.userPermissionAccessModules.show', compact('userPermissionAccessModule'));
    }

    public function destroy(UserPermissionAccessModule $userPermissionAccessModule)
    {
        abort_if(Gate::denies('user_permission_access_module_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $userPermissionAccessModule->delete();

        return back();
    }

    public function massDestroy(MassDestroyUserPermissionAccessModuleRequest $request)
    {
        $userPermissionAccessModules = UserPermissionAccessModule::find(request('ids'));

        foreach ($userPermissionAccessModules as $userPermissionAccessModule) {
            $userPermissionAccessModule->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
