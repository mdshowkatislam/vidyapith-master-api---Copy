@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.userType.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.user-types.update", [$userType->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="name">{{ trans('cruds.userType.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $userType->name) }}" required>
                @if($errors->has('name'))
                    <span class="text-danger">{{ $errors->first('name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userType.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="code">{{ trans('cruds.userType.fields.code') }}</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $userType->code) }}" required>
                @if($errors->has('code'))
                    <span class="text-danger">{{ $errors->first('code') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userType.fields.code_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.userType.fields.is_enabled') }}</label>
                @foreach(App\Models\UserType::IS_ENABLED_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('is_enabled') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="is_enabled_{{ $key }}" name="is_enabled" value="{{ $key }}" {{ old('is_enabled', $userType->is_enabled) === (string) $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_enabled_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('is_enabled'))
                    <span class="text-danger">{{ $errors->first('is_enabled') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userType.fields.is_enabled_helper') }}</span>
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