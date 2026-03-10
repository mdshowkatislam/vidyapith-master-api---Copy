@extends('layouts.app')
@section('content')
    <div class="login-bg">
        <div class="">
            {{--
                <p class="login-box-msg">
                    {{ trans('global.reset_pin') }}
                </p>
            --}}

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
                            <p class="teacher-login-title text-center">ওটিপি প্রদান করুন</p>
                            @if (session()->has('message'))
                                <p class="alert alert-info">
                                    {{ session()->get('message') }}
                                </p>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <!-- Form Start -->
                            <form action="{{ route('account.password-otp-verify-change-pin') }}" method="POST">
                                @csrf

                                {{-- <div class="form-group">
                                    <label for="pin" class="login-field-title"> ওটিপি প্রদান করুন </label>
                                    <div class="input-group"><img src="{{ asset('images/lock.svg') }}" class="np-login-field-icon" alt="logo">
                                        <input id="pin" type="number" name="pin" class="form-control np-login-form-field {{ $errors->has('pin') ? ' is-invalid' : '' }}" required autocomplete="pin" autofocus placeholder="OTP" value="{{ old('pin') }}" max="9999" data-toggle="tooltip" data-placement="top" title="মোবাইলে প্রেরণকৃত ৪ (চার) ডিজিটের ওটিপি প্রদান করুন" >

                                        @if ($errors->has('pin'))
                                            <span class="text-danger">
                                                {{ $errors->first('pin') }}
                                            </span>
                                        @endif
                                    </div>
                                </div> --}}

                                <label for="pin" class="login-field-title"> ওটিপি প্রদান করুন </label>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <input type="text" id="otpInput1" name="code1" class="np-otp-form form-control"
                                            required maxlength="1" onchange="updateOTP()"
                                            oninput="this.value = this.value.replace(/\D/g, '')" pattern="[0-9]{1}">
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="text" id="otpInput2" name="code2" class="np-otp-form form-control"
                                            required maxlength="1" onchange="updateOTP()"
                                            oninput="this.value = this.value.replace(/\D/g, '')" pattern="[0-9]{1}">
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="text" id="otpInput3" name="code3" class="np-otp-form form-control"
                                            required maxlength="1" onchange="updateOTP()"
                                            oninput="this.value = this.value.replace(/\D/g, '')" pattern="[0-9]{1}">
                                    </div>
                                    <div class="col-sm-3">
                                        <input type="text" id="otpInput4" name="code4" class="np-otp-form form-control"
                                            required maxlength="1" onchange="updateOTP()"
                                            oninput="this.value = this.value.replace(/\D/g, '')" pattern="[0-9]{1}">
                                    </div>
                                </div>

                                <button type="submit" class="btn login-button text-white mt-3"> নিশ্চিত </button>

                                @if ($errors->has('pin'))
                                    <span class="text-danger">
                                        {{ $errors->first('pin') }}
                                    </span>
                                @endif
                                <div class="mt-3 d-flex justify-content-between align-items-center">
                                    <div class="row d-flex align-items-center">
                                        <i style="margin-top: 6px;" class="bi bi-stopwatch fs-4 fw-bold text-danger"></i>
                                        <span class="text-center text-danger ps-2" id="timer"
                                            style="margin-top: 12px; margin-left:5px;">0:00 min</span>
                                    </div>

                                    <button style="cursor: pointer" class="fs-5 border-0 bg-white" id="resendBtn"
                                        onclick="startResendTimer()" type="submit" class="" style="color:#92278f">
                                        পুনরায় পাঠান
                                    </button>

                                </div>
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

    <script>
        // otp input box next next
        const otpInputs = document.querySelectorAll('input[type="text"]');
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (event) => {
                const inputValue = event.target.value;

                if (inputValue.length === 1) {
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                }
            });
            // otp input box back
            input.addEventListener('keydown', (event) => {
                if (event.key === 'Backspace') {
                    if (index > 0 && !input.value) {
                        otpInputs[index - 1].focus();
                    }
                }
            });
        });
    </script>

    <script>
        let timer;
        let countdown = 120; // Set the countdown duration in seconds (10 seconds)

        function startResendTimer() {
            // Disable the button during the countdown
            document.getElementById('resendBtn').disabled = true;
            // Start the countdown
            timer = setInterval(updateTimer, 1000);
        }

        function updateTimer() {
            const timerElement = document.getElementById('timer');
            const resendButton = document.getElementById('resendBtn');
            if (countdown > 0) {
                const minutes = Math.floor(countdown / 60);
                const seconds = countdown % 60;
                const display = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                timerElement.textContent = `${display} min`;
                countdown--;
                resendButton.style.cursor = 'default';
                resendButton.style.textDecoration = 'none';
            } else {
                // Enable the button when the countdown reaches zero
                document.getElementById('resendBtn').disabled = false;
                timerElement.textContent = '0:00 min';
                countdown = 120;
                clearInterval(timer);
                resendButton.style.cursor = 'pointer';
                resendButton.style.textDecoration = 'underline';
                resendButton.style.backgroundColor = '#92278f';
                sendOTPAgain();
            }
        }


        function sendOTPAgain() {
            const resetUrl = "{{ route('account.password-otp') }}";
            document.getElementById("resendBtn").addEventListener("click", function(event) {
                var caid = '{{ Session::get('caid') }}';
                var user_type_id = '{{ Session::get('user_type_id') }}';
                var csrfToken = '{{ csrf_token() }}';

                fetch(resetUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': csrfToken,
                        },
                        body: JSON.stringify({
                            _token: csrfToken,
                            caid: parseInt(caid),
                            user_type_id: parseInt(user_type_id)
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        //console.log(response);
                    })
                    .catch(error => {
                        // Handle error here
                        console.error('Error:', error);
                    });
            });

        }


        document.addEventListener('DOMContentLoaded', function() {
            startResendTimer();
        });
    </script>
@endsection
