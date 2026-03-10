@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} Sikkha Officer Accounts
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.sikkha-officer-accounts.index') }}">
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
                            @if($userAccount->role)
                                @php
                                    $role_title = $roles->whereIn('id', $userAccount->role)->first();
                                @endphp
                                <span class="badge badge-info">
                                    {{ $role_title['title'] ?? '' }}
                                </span>
                                @endif
                            {{-- {{ App\Models\UserAccount::ROLE_TYPE_SELECT[$userAccount->role] ?? '' }} --}}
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
                <a class="btn btn-default" href="{{ route('admin.sikkha-officer-accounts.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection