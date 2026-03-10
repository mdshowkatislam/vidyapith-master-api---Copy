@extends('layouts.app')
@section('content')
<style>
    .body-bg {
    background: linear-gradient(180deg, #BEFDFF 0%, #51B9BD 100%);
    background-image: url('{{ asset('images/login-bg.png') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    padding: 3%;
    font-family: 'Inter', sans-serif
    /* min-height: 100vh; */
}

.login-form-card {
    padding: 8% 8% 25% 8%;
    border: none;
    box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
}

.login-container {
    padding-top: 6%;
    padding-bottom: 4%;
}

.teacher-login-title {
    color: #181C32;
    font-size: 30px;
    font-style: normal;
    font-weight: 700;
    line-height: 39px;
}

.np-login-subtitle {
    color: var(--text-secondary-color);
}

.np-login-checbox-text {
    color: var(--text-secondary-color);
}

.login-button {
    display: flex;
    padding: 14px 112px 14px 111px;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    background: rgba(66, 143, 146, 1);
    margin: 0 auto;
    width: 100%;
}

.login-button:hover {
    background: #428F92;
}

.password-toggle {
    position: absolute;
    right: 3%;
    top: 20%;
    z-index: 100;
}

.np-login-field-icon {
    position: absolute;
    left: 4%;
    z-index: 100;
    top: 30%;
    width: 20px;
}

.np-login-form-field {
    border-radius: 5px !important;
    background-color: #F5F8FA;
    padding: 0.775rem 2.75rem;
    border: none;
}

.login-field-title {
    color: #428F92;
    margin: 10px 0;

}

.login-next-page {
    color: white;
    text-decoration: none;
}

.login-forget-pass {
    float: right;
    text-decoration: none;
    color: black;
}
.login-language {
    font-weight: 400;
    color: #222;
}

/***********
Language Switch
 ************/
.language-switch {
    visibility: hidden;
}

.switch-label {
    position: relative;
    cursor: pointer;
    display: flex;
    align-items: center;
}

.switch-rail {
    transition: all 0.2s ease-in-out;
    position: absolute;
    width: 45px;
    height: 30px;
    background: #DDDDDD;
    border-radius: 50px;
    overflow: hidden;
    left: 34%;
}

.switch-slider {
    transition: all 0.2s ease-in-out;
    position: absolute;
    top: 4px;
    left: 4px;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: #428F92;
}

.language-switch:checked+.switch-label .switch-rail {
    transition: all 0.2s ease-in-out;
    background: #DDDDDD;
}

.language-switch:checked+.switch-label .switch-rail .switch-slider {
    transition: all 0.2s ease-in-out;
    transform: translateX(15px);
}

.switch-label-right {
    padding-left: 55px;
}

/* mobile media query */

@media (max-width: 768px) {
    .switch-rail {
        left: 90%;
    }
    .login-language {
        font-size: 11px;
    }
}
.np-login-checkbox:checked {
    background-color: rgba(66, 143, 146, 1);
}

.login-button {
    display: flex;
    padding: 14px 112px 14px 111px;
    justify-content: center;
    align-items: center;
    border-radius: 6px;
    background: rgba(66, 143, 146, 1);
    margin: 0 auto;
    width: 100%;
}

.login-button:hover {
    background: #428F92;
}
</style>

<div class="login-bg">
    <div class="container">
        {{-- <p class="login-box-msg">
            {{ trans('global.reset_pin') }}
        </p> --}}

        <div class="">
            <div class="row d-flex justify-content-center align-items-center login-container">
                <div class="col-md-7 cols-sm-12">
                    <img src="{{ asset('images/noipunno-new-logo.svg') }}" alt="logo">
                    <p class="teacher-login-title">বিষয়ভিত্তিক মূল্যায়ন অ্যাপ্লিকেশন</p>
                    <p class="np-login-subtitle">অনুগ্রহ করে আপনার অ্যাকাউন্টে সাইন ইন করুন এবং অ্যাডভেঞ্চার শুরু করুন</p>
                </div>
                <div class="col-md-5 cols-sm-12">
                    <div class="card login-form-card">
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
                        <form action="{{ route('account.password-otp') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label for="user_type_id" class="login-field-title"> ইউজার টাইপ</label>
                                <div class="input-group">
                                    <select class="form-control np-login-form-field_" name="user_type_id" required>
                                        <option value="1" selected>শিক্ষক</option>
                                        <!-- <option value="2">শিক্ষার্থী</option> -->
                                        <option value="3">প্রতিষ্ঠান</option>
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
                                    <input id="caid" type="text" class="form-control np-login-form-field {{ $errors->has('caid') ? ' is-invalid' : '' }}" name="caid" required autocomplete="caid" autofocus placeholder="৯১৩১৫০৩০৩০৪০১" value="{{ old('caid') }}">

                                    @if($errors->has('caid'))
                                        <span class="text-danger">
                                            {{ $errors->first('caid') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <button type="submit" class="btn login-button text-white"> পিন পাঠান</button>
                            <p class="mt-2">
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
        <div class="switch-container">
            <input type="checkbox" id="switch" class="language-switch">
            <label for="switch" class="switch-label">
                <small class="login-language">আপনি কি বাংলাকে আপনার ডিফল্ট ভাষা হিসেবে রাখতে চান ?</small>
                <div class="switch-rail">
                    <div class="switch-slider"></div>
                </div>

            </label>
        </div>
    </div>

</div>
@endsection
