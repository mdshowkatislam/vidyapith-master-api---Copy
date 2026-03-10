<style>
    .chat_box {
        position: fixed;
        right: 20px;
        bottom: 20px;
        z-index: 999;
    }

    .popup {
        position: absolute;
        width: 320px;
        border-radius: 6px;
        left: auto;
        right: 0;
        bottom: 100%;
        display: none;
        background-color: #ffffff;
        margin-bottom: -45px;
        margin-right: 70px;
        transition: transform 0.5s ease;
        transform: translateX(8%);
    }

    .popup.active {
        transform: translateX(0%);
    }

    .popup:after {
        content: "";
        width: 0;
        height: 0;
        border-right: 10px solid transparent;
        position: absolute;
        right: -18px;
        bottom: 12px;
        border-top: 15px solid transparent;
        border-bottom: 15px solid transparent;
        border-left: 15px solid #428f92;
        z-index: 99;
    }

    .popup-app-info-top {
        /* height: 200px;  */
        padding: 0px 18px;
        border: 1px solid #93f0f3;
        border-radius: 6px 6px 0px 0px;
    }

    .popup-card-institutions {
        font-family: kalpurush;
        font-size: 11px;
        font-weight: 400;
        /* height: 60px; */
        letter-spacing: 0px;
        color: var(--text_dark);
        padding-top: 5px;
    }

    .popup-card-institutions ul> :first-child {
        font-weight: 700;
    }

    .chat_btn {
        border: none;
        border-radius: 6px 6px 0px 0px;
    }

    .popup-app-info-reserved {
        height: 22px;
    }

    .reserved-app-info {
        font-family: kalpurush;
        font-size: 14px;
        font-weight: 400;
        height: 19px;
        letter-spacing: 0px;
    }

    .popup-card-body {
        padding: 0px 0px 5px 0px;
        /* height: 80px; */
    }

    .popup-card-icons {
        /* gap: 5px; */
        /* height: 40px; */
        margin-bottom: 5px;
    }

    .popup-app-info-bottom {
        /* height: 140px; */
    }

    .popup-version-bottom {
        height: 50px;
        background-color: #428f92;
        border-radius: 0px 0px 6px 6px;
    }

    .popup-version {
        padding: 15px 13px 15px 13px;
        font-family: kalpurush;
        font-size: 14px;
        font-weight: 400;
        line-height: 22px;
        letter-spacing: 0px;
        text-align: center;
    }

    .popup-version-info {
        font-family: kalpurush;
        font-size: 12px;
        font-weight: 400;
        line-height: 22px;
        letter-spacing: 0px;
        text-align: center;
        margin-left: 15px;
        color: var(--text_white);
    }

    /* app info start */
    .app-info-btn {
        background-color: #428f92;
        box-shadow: 0px 2px 3px 0px #0000001a;
        padding: 10px;
        cursor: pointer;
        border-radius: 50%;
        gap: 10px;
        height: 44px;
        width: 44px;
        border: none;
    }
</style>

<div class="chat_box d-flex justify-content-end">
    <div id="popup" class="popup">
        <div class="popup-app-info-top d-flex justify-content-between">
            <div class="border-end border-1 pe-2">
                <div class="popup-app-info-reserved">
                    <h2 class="reserved-app-info p-0 mt-3">সর্বস্বত্ব সংরক্ষিত
                        @php
                            function englishToBanglaNumber($englishNumber)
                            {
                                $englishNumbers = range(0, 9);
                                $banglaNumbers = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

                                return str_replace($englishNumbers, $banglaNumbers, $englishNumber);
                            }

                            $englishNumber = date('Y');

                            $banglaNumber = englishToBanglaNumber($englishNumber);
                            echo $banglaNumber;
                        @endphp
                    </h2>
                </div>
                <div class="popup-card-body">
                    <div class="popup-card-institutions">
                        পরিকল্পনা ও বাস্তবায়নে:

                    </div>
                    <div class="d-flex popup-card-icons">
                        <div class="p-1"><img src="{{ asset('images/bd-map.svg') }}" class="img-fluid"
                                alt="" />
                        </div>
                        <div class="p-1"><img src="{{ asset('images/NCTB_logo-2.svg') }}" class="img-fluid"
                                alt="" /></div>
                    </div>

                </div>
            </div>
            <div class="popup-app-info-bottom ps-1" style="margin-top: 39px;">
                <div class="popup-card-institutions">
                    কারিগরী সহায়তায়:
                </div>
                <div class="d-flex popup-card-icons align-items-end">
                    <div class="mr-2"><img src="{{ asset('images/Aspire_to_Innovate_Seal_2.svg') }}" class="img-fluid"
                            alt="" /></div>
                    <div class=""><img src="{{ asset('images/unicef_logo.svg') }}" class="img-fluid"
                            alt="" />
                    </div>
                </div>
            </div>
        </div>

        <div class="">
            <div class="popup-version-bottom">
                <div class="d-flex align-items-center popup-version">
                    {{-- <p class="popup-version-info text-light">ভার্সন {{ config('app.latest_version') }}
                        & সর্বশেষ প্রকাশ {{ config('app.last_release_date') }}</p> --}}
                    <p class="popup-version-info text-light">ভার্সন {{ en2bn(config('app.latest_version')) }}
                        & সর্বশেষ প্রকাশ {{ en2bn(config('app.last_release_date')) }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="chat_btn">
        <img class="app-info-btn" onclick="togglePopup()" src="{{ asset('images/app-info.svg') }}" alt="app-info" />
    </div>
</div>

<script>
    function togglePopup() {
        var popup = document.getElementById("popup");
        if (!popup.classList.contains("active")) {
            popup.style.display = "block";
            setTimeout(function() {
                popup.classList.add("active");
            }, 10);
        } else {
            popup.classList.remove("active");
            setTimeout(function() {
                popup.style.display = "none";
            }, 500);
        }
    }
</script>
