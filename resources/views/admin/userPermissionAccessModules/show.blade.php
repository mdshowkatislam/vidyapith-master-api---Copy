@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.userPermissionAccessModule.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-permission-access-modules.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.userPermissionAccessModule.fields.id') }}
                        </th>
                        <td>
                            {{ $userPermissionAccessModule->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userPermissionAccessModule.fields.name') }}
                        </th>
                        <td>
                            {{ $userPermissionAccessModule->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userPermissionAccessModule.fields.domain') }}
                        </th>
                        <td>
                            {{ $userPermissionAccessModule->domain }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userPermissionAccessModule.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\UserPermissionAccessModule::STATUS_RADIO[$userPermissionAccessModule->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-permission-access-modules.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        {{ trans('global.relatedData') }}
    </div>
    <ul class="nav nav-tabs" role="tablist" id="relationship-tabs">
        <li class="nav-item">
            <a class="nav-link" href="#permission_access_modules_user_accounts" role="tab" data-toggle="tab">
                {{ trans('cruds.userAccount.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="permission_access_modules_user_accounts">
            @includeIf('admin.userPermissionAccessModules.relationships.permissionAccessModulesUserAccounts', ['userAccounts' => $userPermissionAccessModule->permissionAccessModulesUserAccounts])
        </div>
    </div>
</div>

@endsection