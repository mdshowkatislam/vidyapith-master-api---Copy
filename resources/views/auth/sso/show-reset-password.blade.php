@extends('layouts.app')
@section('content')

<div class="login-bg">
    <div class="">
        {{-- <p class="login-box-msg">
            {{ trans('global.reset_pin') }}
        </p> --}}

        <div class="container login-container">
            <div class="logo">
                <img src={{ asset('images/noipunno-new-logo.svg') }} style="width: 120px; height: 120px;"
                    alt="" />
            </div>
            
            <div class="row">
                <div class="col-md-7 col-sm-12 col-xl-8">
                    @include('auth.sso.account-login-common-left')
                </div>

                <div class="col-md-5 col-sm-12 col-xl-4 order-mobile-first">
                    <div class="card loginCard max-width-540 login-card-padding">
                        <p class="teacher-login-title text-center">রিসেট পিন</p>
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
                        <!-- Form Start -->
                        <form action="{{ route('account.phone.password-reset') }}" method="POST">
                        {{-- <form action="{{ route('account.password-otp') }}" method="POST"> --}}
                            @csrf

                            <div class="form-group d-none">
                                <label for="user_type_id" class="login-field-title"> ইউজার টাইপ</label>
                                <div class="input-group">
                                    <select class="form-control np-login-form-field_" name="user_type_id" required>
                                        {{-- <option value="1" selected>শিক্ষক</option> --}}
                                        <!-- <option value="2">শিক্ষার্থী</option> -->
                                        <option value="3" selected>প্রতিষ্ঠান</option>
                                        <option value="4">অন্যান্য</option>
                                    </select>
                                </div>

                                @if($errors->has('user_type_id'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('user_type_id') }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="pin" class="login-field-title"> ইউজার আইডি প্রদান করুন </label>
                                <div class="input-group"><img src="{{ asset('images/lock.svg') }}" class="np-login-field-icon" alt="logo">
                                    <input id="caid" type="text" class="form-control np-login-form-field {{ $errors->has('caid') ? ' is-invalid' : '' }}" name="caid" required autocomplete="caid" autofocus placeholder="ইউজার আইডি" value="{{ old('caid') }}" data-toggle="tooltip" data-placement="top" title="প্রতিষ্ঠান এর পিন রিসেট করার জন্য EIIN/SGN প্রদান করুন">

                                    @if($errors->has('caid'))
                                        <span class="text-danger">
                                            {{ $errors->first('caid') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <button type="submit" class="btn login-button text-white"> তথ্য যাচাই করুন</button>
                            <p class="mt-3 text-center">
                                <a href="{{ route('account.login') }}" class="link-success" style="color: #428F92">
                                    লগইন পেজ এ ফিরে যেতে ক্লিক করুন
                                </a>
                            </p>

                        </form>
                        <!-- Form End -->
                    </div>
                </div>
            </div>

        </div>
        {{-- <div class="switch-container">
            <input type="checkbox" id="switch" class="language-switch">
            <label for="switch" class="switch-label">
                <small class="login-language">আপনি কি বাংলাকে আপনার ডিফল্ট ভাষা হিসেবে রাখতে চান ?</small>
                <div class="switch-rail">
                    <div class="switch-slider"></div>
                </div>

            </label>
        </div> --}}
    </div>

    @include('auth.sso.account-login-modal-common')

</div>
@endsection
