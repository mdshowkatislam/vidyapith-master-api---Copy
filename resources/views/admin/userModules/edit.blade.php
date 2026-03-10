@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.userModule.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.user-modules.update", [$userModule->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="name">{{ trans('cruds.userModule.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $userModule->name) }}">
                @if($errors->has('name'))
                    <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userModule.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="uid">{{ trans('cruds.userModule.fields.uid') }}</label>
                <input class="form-control {{ $errors->has('uid') ? 'is-invalid' : '' }}" type="text" name="uid" id="uid" value="{{ old('uid', $userModule->uid) }}">
                @if($errors->has('uid'))
                    <span class="text-danger">{{ $errors->first('uid') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userModule.fields.uid_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="domain">{{ trans('cruds.userModule.fields.domain') }}</label>
                <input class="form-control {{ $errors->has('domain') ? 'is-invalid' : '' }}" type="text" name="domain" id="domain" value="{{ old('domain', $userModule->domain) }}">
                @if($errors->has('domain'))
                    <span class="text-danger">{{ $errors->first('domain') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userModule.fields.domain_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.userModule.fields.status') }}</label>
                @foreach(App\Models\UserModule::STATUS_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('status') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="status_{{ $key }}" name="status" value="{{ $key }}" {{ old('status', $userModule->status) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="status_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('status'))
                    <span class="text-danger">{{ $errors->first('status') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userModule.fields.status_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection