@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-md-6">
                Update Sikkha Officer
            </div>
            <div class="col-md-6">
                <div class="text-right">
                    <a class="btn btn-success " href="{{ route('admin.sikkha-officer-accounts.index') }}">
                        Sikkha Officer List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.sikkha-officer-accounts.update", [$userAccount->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <div class="row">
                <div class="col-md">
                    <div class="form-group">
                        <label for="name">{{ trans('cruds.userAccount.fields.name') }}</label>
                        <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $userAccount->name) }}">
                        @if($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.name_helper') }}</span>
                    </div>
                </div>

                <div class="col-md">
                    <div class="form-group">
                        <label for="phone_no">Mobile No</label>
                        <input class="form-control {{ $errors->has('phone_no') ? 'is-invalid' : '' }}" type="text" name="phone_no" id="phone_no" value="{{ old('phone_no', $userAccount->phone_no) }}">
                        @if($errors->has('phone_no'))
                            <span class="text-danger">{{ $errors->first('phone_no') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.phone_no_helper') }}</span>
                    </div>
                </div>

                <div class="col-md">
                    <div class="form-group">
                        <label for="email">{{ trans('cruds.userAccount.fields.email') }}</label>
                        <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email" name="email" id="email" value="{{ old('email', $userAccount->email) }}">
                        @if($errors->has('email'))
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.email_helper') }}</span>
                    </div>
                </div>
            </div>

            <div class="row">
                <input type="hidden" name="user_type_id" id="user_type_id" value="5">
                {{-- <div class="col-md-3">
                    <div class="form-group">
                        <label class="required" for="user_type_id">{{ trans('cruds.userAccount.fields.user_type') }}</label>
                        <select class="form-control {{ $errors->has('user_type_id') ? 'is-invalid' : '' }}" name="user_type_id" id="user_type_id" required disabled>
                                <option value="{{ $user_type->id }}" {{ old('user_type_id') == $user_type->id ? 'selected' : '' }}>{{ $user_type->name }}</option>
                        </select>
                        @if($errors->has('user_type'))
                            <span class="text-danger">{{ $errors->first('user_type') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.user_type_helper') }}</span>
                    </div>
                </div> --}}

                <div class="col-md-3">
                    <div class="form-group">
                        <label class="required" for="caid">{{ trans('cruds.userAccount.fields.caid') }}</label>
                        <input class="form-control" type="number" value="{{ old('caid', $userAccount->caid) }}" readonly disabled>
                        @if($errors->has('caid'))
                            <span class="text-danger">{{ $errors->first('caid') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.caid_helper') }}</span>
                    </div>
                </div>
                <div class="col-md-3 form_pdsid">
                    <div class="form-group">
                        <label for="pdsid">{{ trans('cruds.userAccount.fields.pdsid') }}</label>
                        <input class="form-control {{ $errors->has('pdsid') ? 'is-invalid' : '' }}" type="number" name="pdsid" id="pdsid" value="{{ old('pdsid', $userAccount->pdsid) }}">
                        @if($errors->has('pdsid'))
                            <span class="text-danger">{{ $errors->first('pdsid') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.pdsid_helper') }}</span>
                    </div>
                </div>
                {{-- <div class="col-md-3 form_division_id">
                    <div class="form-group">
                        <label for="division_id" class="required">Division</label>
                        <input class="form-control {{ $errors->has('division_id') ? 'is-invalid' : '' }}" type="number" name="division_id" id="division_id" value="{{ old('division_id', $userAccount->division_id) }}">
                        @if($errors->has('division_id'))
                            <span class="text-danger">{{ $errors->first('division_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 form_zila_id">
                    <div class="form-group">
                        <label for="zila_id" class="required">District</label>
                        <input class="form-control {{ $errors->has('zila_id') ? 'is-invalid' : '' }}" type="number" name="zila_id" id="zila_id" value="{{ old('zila_id', $userAccount->zila_id) }}">
                        @if($errors->has('zila_id'))
                            <span class="text-danger">{{ $errors->first('zila_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 form_upazila_id">
                    <div class="form-group">
                        <label for="zila_id">Upazila</label>
                        <input class="form-control {{ $errors->has('upazila_id') ? 'is-invalid' : '' }}" type="number" name="upazila_id" id="upazila_id" value="{{ old('upazila_id', $userAccount->upazila_id) }}">
                        @if($errors->has('upazila_id'))
                        <span class="text-danger">{{ $errors->first('upazila_id') }}</span>
                        @endif
                    </div>
                </div> --}}
                <div class="col-md-3 form_country_id">
                    <div class="form-group">
                        <label for="country_id">Country <small class="text-danger">(For Foreign Institute User only)</small></label>
                            <select class="form-control select2" name="country_id" id="country_id">
                                <option value="">দেশ নির্বাচন করুন</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country->uid }}"
                                        @if ($userAccount->country_id == $country->uid) selected @endif>
                                        {{ $country->countryname }}
                                    </option>
                                @endforeach
                            </select>
                        @if ($errors->has('country_id'))
                            <span class="text-danger">{{ $errors->first('country_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 form_division_id">
                    <div class="form-group">
                        <label for="division_id" class="required">Division</label>
                            <select class="form-control" name="division_id" id="division_id">
                                <option value="">বিভাগ নির্বাচন করুন</option>
                                @foreach ($divisions as $division)
                                    <option value="{{ $division->uid }}"
                                        @if ($userAccount->division_id == $division->uid) selected @endif>
                                        {{ $division->division_name_bn ?? $division->division_name_en }}
                                    </option>
                                @endforeach
                            </select>
                        @if ($errors->has('division_id'))
                            <span class="text-danger">{{ $errors->first('division_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 form_zila_id">
                    <div class="form-group">
                        <label for="zila_id" class="required">District</label>
                        <select class="form-control" name="zila_id" id="zila_id">
                                            <option value="">জেলা নির্বাচন করুন</option>
                                        </select>
                        @if ($errors->has('zila_id'))
                            <span class="text-danger">{{ $errors->first('zila_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3 form_upazila_id">
                    <div class="form-group">
                        <label for="zila_id">Upazila</label>
                        <select class="form-control"
                                            aria-label="Default select example" name="upazila_id" id="upazila_id">
                                            <option value="">উপজেলা নির্বাচন করুন</option>
                                        </select>
                        @if ($errors->has('upazila_id'))
                            <span class="text-danger">{{ $errors->first('upazila_id') }}</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="password">{{ trans('cruds.userAccount.fields.password') }}</label>
                        <input class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" type="password" name="password" id="password">
                        @if($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.password_helper') }}</span>
                    </div>
                </div>
                <div class="col-md-3 form_role">
                    <div class="form-group">
                        <label class="required" for="role">Role</label>
                        <select class="form-control" name="role" id="role">
                            @foreach ($roles as $key => $role)
                                <option value="{{ $role->id }}" {{ $userAccount->role == $role->id ? 'selected' : '' }}>
                                    {{ $role->title }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('role'))
                            <span class="text-danger">{{ $errors->first('role') }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="permission_access_modules">{{ trans('cruds.userAccount.fields.permission_access_modules') }}</label>

                        <select class="form-control select2 {{ $errors->has('permission_access_modules') ? 'is-invalid' : '' }}" name="permission_access_modules[]" id="permission_access_modules" multiple>
                            @foreach($permission_access_modules as $id => $permission_access_module)
                                <option value="{{ $id }}" {{ (in_array($id, old('permission_access_modules', [])) || $userAccount->permission_access_modules->contains($id)) ? 'selected' : '' }}>{{ $permission_access_module }}</option>
                            @endforeach
                        </select>
                        @if($errors->has('permission_access_modules'))
                            <span class="text-danger">{{ $errors->first('permission_access_modules') }}</span>
                        @endif
                        <span class="help-block">{{ trans('cruds.userAccount.fields.permission_access_modules_helper') }}</span>
                    </div>
                </div>
            </div>

            {{-- <div class="row"> --}}
            {{-- </div> --}}

            <div class="form-group">
                <label>{{ trans('cruds.userAccount.fields.login_allowed') }}</label>
                @foreach(App\Models\UserAccount::LOGIN_ALLOWED_RADIO as $key => $label)
                    <div class="form-check {{ $errors->has('login_allowed') ? 'is-invalid' : '' }}">
                        <input class="form-check-input" type="radio" id="login_allowed_{{ $key }}" name="login_allowed" value="{{ $key }}" {{ old('login_allowed', $userAccount->login_allowed) === $key ? 'checked' : '' }}>
                        <label class="form-check-label" for="login_allowed_{{ $key }}">{{ $label }}</label>
                    </div>
                @endforeach
                @if($errors->has('login_allowed'))
                    <span class="text-danger">{{ $errors->first('login_allowed') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.userAccount.fields.login_allowed_helper') }}</span>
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
@section('scripts')
<script>
    $(document).on('change', '#division_id', function() {
        var division_id = $('#division_id').val();
        $.ajax({
            url: "{{ route('division_wise_district') }}",
            type: "GET",
            data: {
                division_id: division_id,
            },
            success: function(data) {
                $('#zila_id').html('');
                $('#zila_id').html('<option value ="">জেলা নির্বাচন করুন</option>');

                var selected = "{{ @$userAccount->zila_id }}";

                if (data.districts) {
                    $.each(data.districts, function(index, category) {
                        $('#zila_id').append('<option value ="' + category.uid + '"' + (
                                (category.uid == selected) ? ('selected') : '') + '>' + category.district_name_bn +
                            '</option>');
                    });
                    $('#zila_id').trigger('change');
                }
            }
        });
    });

    $(document).on('change', '#zila_id', function() {
        var zila_id = $('#zila_id').val();
        $.ajax({
            url: "{{ route('district_wise_upazila') }}",
            type: "GET",
            data: {
                district_id: zila_id,
            },
            success: function(data) {
                $('#upazila_id').html('');
                $('#upazila_id').html('<option value ="">উপজেলা নির্বাচন করুন</option>');

                var selected = "{{ @$userAccount->upazila_id }}";

                if (data.upazilas) {
                    $.each(data.upazilas, function(index, category) {
                        $('#upazila_id').append('<option value ="' + category.uid + '"' + ((category.uid == selected) ? ('selected') : '') + '>' + category.upazila_name_bn +
                            '</option>');
                    });
                }
            }
        });
    });
    $(function() {
        $('#division_id').trigger('change');
    });
</script>
@endsection
