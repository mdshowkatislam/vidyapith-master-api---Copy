@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.userAccount.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-accounts.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.id') }}
                        </th>
                        <td>
                            {{ $userAccount->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.caid') }}
                        </th>
                        <td>
                            {{ $userAccount->caid }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.name') }}
                        </th>
                        <td>
                            {{ $userAccount->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.email') }}
                        </th>
                        <td>
                            {{ $userAccount->email }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.password') }}
                        </th>
                        <td>
                            ********
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.pdsid') }}
                        </th>
                        <td>
                            {{ $userAccount->pdsid }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.suid') }}
                        </th>
                        <td>
                            {{ $userAccount->suid }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.user_type') }}
                        </th>
                        <td>
                            {{ $userAccount->user_type->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.login_allowed') }}
                        </th>
                        <td>
                            {{ App\Models\UserAccount::LOGIN_ALLOWED_RADIO[$userAccount->login_allowed] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            Role
                        </th>
                        <td>
                            {{ App\Models\UserAccount::ROLE_TYPE_SELECT[$userAccount->role] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.userAccount.fields.permission_access_modules') }}
                        </th>
                        <td>
                            @foreach($userAccount->permission_access_modules as $key => $permission_access_modules)
                                <span class="label label-info">{{ $permission_access_modules->name }}</span>
                            @endforeach
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.user-accounts.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection