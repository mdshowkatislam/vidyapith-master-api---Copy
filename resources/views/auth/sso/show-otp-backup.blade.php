@extends('layouts.app')
@section('content')
<div class="login-box">
    <div class="login-logo">
        <div class="login-logo">
            <a href="{{ route('admin.home') }}">
                {{ trans('panel.site_title') }}
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">
                {{ trans('global.reset_pin') }}
            </p>

            @if(session()->has('message'))
                <p class="alert alert-info">
                    {{ session()->get('message') }}
                </p>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('account.password-otp-verify') }}">
                @csrf

                <div>
                    <div class="form-group">
                        <input id="pin" type="number" class="form-control{{ $errors->has('pin') ? ' is-invalid' : '' }}" name="pin" required autocomplete="pin" autofocus placeholder="{{ trans('global.pin') }}" value="{{ old('pin') }}">

                        @if($errors->has('pin'))
                            <span class="text-danger">
                                {{ $errors->first('pin') }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-right">
                        <button type="submit" class="btn btn-primary btn-flat btn-block">
                            {{ trans('global.two_factor.verify') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection