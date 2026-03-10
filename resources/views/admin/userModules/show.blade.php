@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.userModule.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-modules.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.userModule.fields.id') }}
                        </th>
                        <td>
                            {{ $userModule->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userModule.fields.name') }}
                        </th>
                        <td>
                            {{ $userModule->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userModule.fields.uid') }}
                        </th>
                        <td>
                            {{ $userModule->uid }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userModule.fields.domain') }}
                        </th>
                        <td>
                            {{ $userModule->domain }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userModule.fields.status') }}
                        </th>
                        <td>
                            {{ App\Models\UserModule::STATUS_RADIO[$userModule->status] ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-modules.index') }}">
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
            <a class="nav-link" href="#permission_user_accounts" role="tab" data-toggle="tab">
                {{ trans('cruds.userAccount.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="permission_user_accounts">
            @includeIf('admin.userModules.relationships.permissionUserAccounts', ['userAccounts' => $userModule->permissionUserAccounts])
        </div>
    </div>
</div>

@endsection