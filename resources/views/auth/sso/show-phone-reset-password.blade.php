@extends('layouts.app')
@section('content')

@php
    if(config('app.auth_domain')=='.noipunno.gov.bd'){
        $support_url = 'https://support.noipunno.gov.bd/';
    }
    else{
        $support_url = 'https://support.project-ca.com/';
    }
@endphp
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
                    <div class="card loginCard max-width-490 login-card-padding" style="height:490px; overflow-y: auto;">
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

                        @if (@$request_data['user_type_id'] == 3)
                            <div class="alert alert-info text-center">
                                নিচের মোবাইল নম্বরটি সঠিক না থাকলে কাস্টমার সাপোর্টে (<a style="color: #000; text-decoration:underline;" href="tel:09638600700">০৯৬৩৮৬০০৭০০</a>) যোগাযোগ করুন অথবা সহায়তার জন্য সাপোর্ট টিকেট তৈরি করতে <a style="" href="{{ $support_url }}">এখানে</a> ক্লিক করুন।
                                {{-- অথবা <a href="https://docs.google.com/forms/d/e/1FAIpQLSeG5ZjX6SmEtziCm-0fpkQqYdNtXXzz-jnFc7v-w50tctn3PA/viewform" target="_blank" style="color: #000">এই ফরম</a> পূরন করুন। --}}
                            </div>
                        @elseif (@$request_data['user_type_id'] == 1)
                            <div class="alert alert-info">
                                নিচের মোবাইল নম্বরটি সঠিক না থাকলে প্রতিষ্ঠান এর ড্যাশবোর্ড থেকে শিক্ষকের মোবাইল নম্বরটি হালনাগাদ করুন।
                            </div>
                        @endif

                        @if (@!$userAccountFind->phone_no)
                            <div class="alert alert-danger">
                                আপনার মোবাইল নম্বরটি সঠিক নয়।
                            </div>
                        @endif

                        <!-- Form Start -->
                        <form action="{{ route('account.password-otp') }}" method="POST">
                            @csrf
                            <div class="form-group d-none">
                                <label for="user_type_id" class="login-field-title"> ইউজার টাইপ</label>
                                <div class="input-group" style="pointer-events: none;">
                                    <select class="form-control np-login-form-field_" name="user_type_id" required>
                                        {{-- <option value="1" {{@$request_data['user_type_id'] == 1 ? 'selected' : '' }}>শিক্ষক</option> --}}
                                        {{-- <option value="2">শিক্ষার্থী</option> --}}
                                        <option value="3" {{@$request_data['user_type_id'] == 3 ? 'selected' : '' }}>প্রতিষ্ঠান</option>
                                        <option value="4" {{@$request_data['user_type_id'] == 4 ? 'selected' : '' }}>অন্যান্য</option>
                                    </select>
                                </div>

                                @if($errors->has('user_type_id'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('user_type_id') }}
                                    </div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="caid" class="login-field-title"> ইউজার আইডি </label>
                                <div class="input-group"><img src="{{ asset('images/lock.svg') }}" class="np-login-field-icon" alt="logo">
                                    <input id="caid" type="text" class="form-control np-login-form-field {{ $errors->has('caid') ? ' is-invalid' : '' }}" name="caid" required autocomplete="caid" autofocus placeholder="" value="{{ @$request_data['caid'] }}" readonly>

                                    @if($errors->has('caid'))
                                        <span class="text-danger">
                                            {{ $errors->first('caid') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="phone_no" class="login-field-title"> মোবাইল নম্বর </label>
                                <div class="input-group"><img src="{{ asset('images/phone.svg') }}" class="np-login-field-icon" alt="logo">
                                    <input id="phone_no" type="text" class="form-control np-login-form-field {{ $errors->has('phone_no') ? ' is-invalid' : '' }}" name="phone_no" required autocomplete="phone_no" autofocus placeholder="" value="{{ @$masked_phone }}" readonly>

                                    @if($errors->has('phone_no'))
                                        <span class="text-danger">
                                            {{ $errors->first('phone_no') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="email" class="login-field-title"> ইমেইল </label>
                                <div class="input-group"><img src="{{ asset('images/at-the-rate.svg') }}" class="np-login-field-icon" alt="logo">
                                    <input id="email" type="text" class="form-control np-login-form-field {{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" required autocomplete="email" autofocus placeholder="" value="{{  @$masked_email }}" readonly>

                                    @if($errors->has('email'))
                                        <span class="text-danger">
                                            {{ $errors->first('email') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="pin" class="login-field-title"> কোন মাধ্যমে ওটিপি পেতে চান? </label>
                                <div class="input-group">
                                    <div class="form-check-inline">
                                        <label class="form-check-label">
                                          <input type="radio" class="form-check-input" name="otp_send_option" value="1" checked> মোবাইল
                                        </label>
                                      </div>
                                      <div class="form-check-inline">
                                        <label class="form-check-label">
                                          <input type="radio" class="form-check-input" name="otp_send_option" value="2">ইমেইল
                                        </label>
                                      </div>
                                </div>
                            </div>

                            @if (@$userAccountFind->phone_no)
                                <button type="submit" class="btn login-button text-white"> ওটিপি পাঠান</button>
                            @endif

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
