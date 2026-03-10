<style>
    .body-bg {
        background: linear-gradient(180deg, #BEFDFF 0%, #51B9BD 100%);
        background-image: url('{{ asset('images/login-bg.png') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        padding: 1% 3%;
        font-family: 'Inter', sans-serif
            /* min-height: 100vh; */
    }

    .login-form-card {
        padding: 5% 8% 5% 8%;
        border: none;
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    }

    .login-container {
        padding-top: 1%;
        padding-bottom: 1%;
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
        background-color: #e3f3ff !important;
        padding: 0.775rem 2.75rem;
        border: none;
    }

    .np-otp-form-field {
        border-radius: 5px !important;
        background-color: #e3f3ff !important;
        padding: 0.775rem 2.75rem;
        border: none;
        width: 60px !important;
    }

    .np-otp-form {
        width: 70px;
    }

    .form-control::placeholder {
        color: rgba(112, 111, 111, 0.849) !important;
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
        left: 65%;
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

    .np-login-checkbox:checked {
        background-color: rgba(66, 143, 146, 1);
    }

    .loginCard {
        border-radius: 6px;
        padding: 30px 20px;
        box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;
    }

    .max-width-540 {
        max-width: 450px;
        border: none;
        min-height: 400px;
    }

    .max-width-490 {
        max-width: 450px;
        border: none;
        min-height: 490px;
    }

    .login-card-padding {
        padding: 25px !important;
    }

    #no_sms:hover {
        color: rgba(66, 143, 146, 1) !important;
        text-decoration: underline;
    }

    .login-container {
        margin-top: 0px !important;
    }

    .transparent-card {
        border: none;
        background-color: #f6f6f883;
        margin-right: 20px;
        /* height: 400px; */
    }

    .card-body-custom {
        padding: 10px;
        color: black;
        background-color: #ffffff56;
        width: 80%;
        margin: auto;
        border-radius: 10px;
        margin-bottom: 10px;
        font-family: 'SolaimanLipi, sans-serif ';
    }

    .carousel-inner-custom {
        height: 150px;
    }

    .card-footer-image {
        width: 60px;
        height: 60px;
    }

    .according-custom:hover {
        background-color: #198754;
        color: white !important;
    }

    .btn-custom {
        border: none !important;
    }

    .btn-custom:hover {
        background-color: #198754;
        color: white !important;
        border: none !important;
    }

    #caid::-webkit-input-placeholder,
    #password::-webkit-input-placeholder {
        color: #d6d4d4;
    }

    .noipunno-app {
        width: 80%;
    }

    /** new style add  */
    .btn.login-button {
        --rotate: 180deg;
        background: linear-gradient(var(--rotate), #92278f 0%, #662d91 100%);
        border: 0px solid rgba(0, 0, 0, 0);
        line-height: 15px;
        transform: translatey(0px);
        transition: all .75s cubic-bezier(0.72, 0.11, 0.22, 0.92);
        position: relative;
        z-index: 10;
        --hover-radius: 60px;
        overflow: hidden
    }

    .btn.login-button::after {
        content: "";
        display: block;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, .3);
        position: absolute;
        inset: 0;
        z-index: -10;
        opacity: 1;
        transition: all .75s cubic-bezier(0.72, 0.11, 0.22, 0.92);
        clip-path: circle(0% at 0% 0%)
    }

    .btn.login-button:is(:hover) {
        transform: translatey(-1px)
    }

    .btn.login-button:is(:hover)::after {
        clip-path: circle(150% at 0 0)
    }

    /* mobile media query */
    @media (min-width: 769px) and (max-width: 1024px) {
        .order-mobile-first {
            order: -1;
        }

        .help-desk-faq {
            text-align: right;
        }

        .switch-rail {
            left: 90%;
        }

        .login-language {
            font-size: 11px;
        }

        .help-desk-content {
            text-align: center;
        }

        .transparent-card {
            border: none;
            background-color: #f6f6f883;
            margin-right: 20px;
            height: 550px;
            width: 100%;
        }

        .carousel-inner-custom {
            height: 250px;
        }

        .app-download {
            margin: left;
            text-align: left;
        }
    }

    @media screen and (min-width: 376px) and (max-width: 600px) {
        .order-mobile-first {
            order: -1;
        }

        .login-container {
            margin-top: 20px !important;
        }

        .transparent-card {
            border: none;
            background-color: #f6f6f883;
            margin-right: 20px;
            height: 520px;
            width: 100%;
        }

        .card-body-custom {
            padding: 10px;
            color: black;
            background-color: #ffffff56;
            width: 90%;
            margin: auto;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .carousel-inner-custom {
            height: 200px;
        }

        .app-download {
            margin: auto;
            text-align: center;
        }
    }

    @media screen and (min-width: 0px) and (max-width: 375px) {
        .order-mobile-first {
            order: -1;
        }

        .transparent-card {
            border: none;
            background-color: #f6f6f883;
            margin-right: 20px;
            height: 620px;
            width: 100%;
        }

        .card-body-custom {
            padding: 10px;
            color: black;
            background-color: #ffffff56;
            width: 90%;
            margin: auto;
            border-radius: 10px;
            margin-bottom: 10px !important;
            font-family: 'SolaimanLipi, sans-serif ';
        }

        .carousel-inner-custom {
            height: 250px;
        }

        .app-download {
            margin: auto;
            text-align: center;
        }
    }
</style>
@php
    $sliders = \App\Models\LandingPageSlider::where('rec_status', 1)->orderBy('sort_order', 'asc')->get();
    // dd($sliders->toArray());
@endphp
<!-- <div class="card transparent-card"> -->
    <!-- <div class="logo text-center">
        <h4 class="fw-bold pt-5 pb-3" style="color: #B5248E"><b>বিদ্যাপীঠ আপডেট</b></h4>
    </div> -->

    <!-- <div class="card-body-custom">
        @if (count($sliders) > 1)
            <div id="carouselExampleIndicators" class="carousel slide mb-0" data-ride="carousel">
                <ol class="carousel-indicators mb-0">
                    @foreach ($sliders as $slider)
                        <li style="width: 15px; height: 15px; background-color: #92278f; border-radius: 50%; margin-bottom: 0px;"
                            data-target="#carouselExampleIndicators" data-slide-to="{{ $loop->iteration - 1 }}"
                            class="{{ $loop->iteration == 1 ? 'active' : '' }}"></li>
                    @endforeach
                    {{-- <li style="width: 15px; height: 15px; background-color: #92278f; border-radius: 50%; "
                    data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li style="width: 15px; height: 15px; background-color: #92278f; border-radius: 50%; "
                    data-target="#carouselExampleIndicators" data-slide-to="2"></li>
                <li style="width: 15px; height: 15px; background-color: #92278f; border-radius: 50%; "
                    data-target="#carouselExampleIndicators" data-slide-to="3"></li> --}}
                </ol>

                <div class="carousel-inner carousel-inner-custom">

                    @foreach ($sliders as $slider)
                        <div class="carousel-item {{ $loop->iteration == 1 ? 'active' : '' }}">
                            <p class="mb-3" style="letter-spacing: 0.5px; text-align: justify;">
                                {{ $slider->description }}
                            </p>
                            <br />
                        </div>
                    @endforeach

                </div>
            </div>
        @else
            <div id="carouselExampleIndicators" class="carousel slide mb-0" data-ride="carousel">

            </div>
        @endif
    </div> -->

    <!-- <div class="container noipunno-app mb-2"> -->
        <!-- <div class="row">
            <div class="col-sm-12 text-center">
                <p class="mt-2">অ্যাপ ডাউনলোড করতে ক্লিক করুন</p>
            </div>
            <div class="col-sm-4 mb-2 app-download"><a href="{{ asset('app/noipunno.apk') }}" download><img
                        height="40px" data-toggle="tooltip" data-placement="top" title="ডাউনলোড করুন"
                        src="{{ asset('images/play-store-logo.png') }}"></a></div>
            <div class="col-sm-4 mb-2 app-download"><a
                    href="https://play.google.com/store/apps/details?id=bd.gov.noipunno" target="_blank"><img
                        height="40px" data-toggle="tooltip" data-placement="top" title="ডাউনলোড করুন"
                        src="{{ asset('images/play-store-logo2.png') }}"></a></div>
            <div class="col-sm-4 mb-2 app-download"><a href="https://apps.apple.com/sg/app/noipunno/id6503043370"
                    target="_blank"><img height="40px" data-toggle="tooltip" data-placement="top" title="ডাউনলোড করুন"
                        src="{{ asset('images/ios-logo.png') }}"></a></div>
        </div> -->
    <!-- </div> -->

<!-- </div> -->

<div class="footer-card-custom d-flex justify-content-center">
    <!-- <div class="d-flex align-items-center">
        <div>
            <p class="text-center mt-3" style="font-size: 17px; color: #B7248E;"><b>হেল্প ডেস্ক:</b> &nbsp;</p>
        </div>
        <div class="d-flex justify-content-center" data-toggle="tooltip" data-placement="top" title="শিক্ষক সহায়িকা">
            <a href="https://play.google.com/store/apps/details?id=com.a2i.teachersguide" target="_blank">
                <img src={{ asset('images/sikkhok-sohayika.png') }} class="" alt="Logo 1"
                    style="cursor: pointer; border-radius: 100px; width: 60px; " />
            </a>
        </div>
        <div class="d-flex justify-content-center" data-toggle="tooltip" data-placement="top" title="যোগাযোগ">
            <img src={{ asset('images/support.svg') }} style="cursor: pointer" data-toggle="modal"
                data-target="#exampleModal1" class="card-footer-image" alt="Logo 1" />
        </div>
        <div class="d-flex justify-content-center" data-toggle="tooltip" data-placement="top"
            title="আপনার সমস্যা লিখুন">
            <a href="https://support.noipunno.gov.bd" target="_blank">
                <img src={{ asset('images/about-us.svg') }} class="" alt="Logo 1"
                    style="cursor: pointer; border-radius: 100px; width: 55px; " />
            </a>
        </div>
        <div class="d-flex justify-content-center" data-toggle="tooltip" data-placement="top" title="ব্যবহার সহায়িকা">
            <img src={{ asset('images/list.svg') }} style="cursor: pointer" data-toggle="modal"
                data-target="#exampleModal2" class="card-footer-image" alt="Logo 2" />
        </div>
        <div class="d-flex justify-content-center" data-toggle="tooltip" data-placement="top" title="আপনার জিজ্ঞাসা">
            <img src={{ asset('images/chat.svg') }} style="cursor: pointer" data-toggle="modal"
                data-target="#exampleModal3" class="card-footer-image" alt="Logo 3" />
        </div>
        <div>
            <p class="text-center mt-3">
                &nbsp; <a href="#" class=""
                    style="font-size: 17px; text-decoration: underline; color: #B7248E;"><b>গোপনীয়তার নীতিমালা</b></a>
            </p>
        </div>
    </div> -->
</div>
