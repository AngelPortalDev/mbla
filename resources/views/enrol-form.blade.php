@extends('layouts.app')

@section('content')
  <!-- Paste ONLY the page body content here -->

 <!-- backtotop - start -->
<div class="xb-backtotop">
    <a href="#" class="scroll">
        <i class="far fa-arrow-up"></i>
    </a>
</div>
<!-- backtotop - end -->

 <!-- Preloader - Start -->
 <div id="preloader">
    <div id="loader" class="loader">
        <div class="loader-container">
            <div class="loader-icon"><img src="{{ asset('assets/img/logo/preloader.png') }}" alt="preloader"></div>
        </div>
    </div>
</div>
<!-- Preloader - End -->

<div class="body_wrap">

    <!-- header search start -->
    <div class="header-search-form-wrapper">
        <div class="xb-search-close xb-close"></div>
        <div class="header-search-container">
            <form role="search" class="search-form" action="#">
                <input type="search" class="search-field" placeholder="Search …" value="" name="s">
                <button type="submit" class="search-submit"><i class="far fa-search"></i></button>
            </form>
        </div>
    </div>
    <div class="body-overlay"></div>
    <!-- header search end -->

    <!-- main area start  -->
 <main>

        <!-- breadcrumb start -->
        <section class="breadcrumb bg_img ul_li" data-background="assets/img/bg/breadcrumb_bg.webp">
            <div class="container">
                <div class="breadcrumb__content text-center">
                    <h1 class="breadcrumb__title">Apply Now</h1>
                    <!-- <p class="breadcrumb__desc">Get in Touch with Our edubost</p> -->
                </div>
            </div>
        </section>
        <!-- breadcrumb end -->
                @php
                    $countries = [
                        "Afghanistan","Akrotiri","Albania","Algeria","American Samoa","Andorra","Angola","Anguilla","Antarctica",
                        "Antigua and Barbuda","Argentina","Armenia","Aruba","Ashmore and Cartier Islands","Australia","Austria",
                        "Azerbaijan","Bahrain","Bangladesh","Barbados","Bassas Da India","Belarus","Belgium","Belize","Benin",
                        "Bermuda","Bhutan","Bolivia","Bosnia and Herzegovina","Botswana","Bouvet Island","Brazil",
                        "British Indian Ocean Territory","British Virgin Islands","Brunei","Bulgaria","Burkina Faso","Burma",
                        "Burundi","Cambodia","Cameroon","Canada","Cape Verde","Caribbean Netherlands","Cayman Islands",
                        "Central African Republic","Chad","Chile","China","Christmas Island","Clipperton Island",
                        "Cocos (Keeling) Islands","Colombia","Comoros","Cook Islands","Coral Sea Islands","Costa Rica",
                        "Cote D'Ivoire","Croatia","Cuba","Curaçao","Cyprus","Czech Republic","Democratic Republic of the Congo",
                        "Denmark","Dhekelia","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador",
                        "Equatorial Guinea","Eritrea","Estonia","Ethiopia","Europa Island","Falkland Islands (Islas Malvinas)",
                        "Faroe Islands","Federated States of Micronesia","Fiji","Finland","France","French Guiana",
                        "French Polynesia","French Southern and Antarctic Lands","Gabon","Gaza Strip","Georgia","Germany",
                        "Ghana","Gibraltar","Glorioso Islands","Greece","Greenland","Grenada","Guadeloupe","Guam","Guatemala",
                        "Guernsey","Guinea","Guinea-bissau","Guyana","Haiti","Heard Island and Mcdonald Islands",
                        "Holy See (Vatican City)","Honduras","Hong Kong","Hungary","Iceland","India","Indonesia","Iran","Iraq",
                        "Ireland","Isle of Man","Israel","Italy","Jamaica","Jan Mayen","Japan","Jersey","Jordan",
                        "Juan De Nova Island","Kazakhstan","Kenya","Kiribati","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia",
                        "Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Macau","Macedonia",
                        "Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Marshall Islands","Martinique","Mauritania",
                        "Mauritius","Mayotte","Mexico","Moldova","Monaco","Mongolia","Montenegro","Montserrat","Morocco",
                        "Mozambique","Myanmar","Namibia","Nauru","Navassa Island","Nepal","Netherlands Antilles","Netherlands",
                        "New Caledonia","New Zealand","Nicaragua","Niger","Nigeria","Niue","Norfolk Island","North Korea",
                        "Northern Mariana Islands","Norway","Oman","Pakistan","Palau","Palestine","Panama","Papua New Guinea",
                        "Paracel Islands","Paraguay","Peru","Philippines","Pitcairn Islands","Poland","Portugal","Puerto Rico",
                        "Qatar","Republic of the Congo","Reunion","Romania","Russia","Rwanda","Saint Barthélemy","Saint Helena",
                        "Saint Kitts and Nevis","Saint Lucia","Saint Martin","Saint Pierre and Miquelon",
                        "Saint Vincent and the Grenadines","Samoa","San Marino","Sao Tome and Principe","Saudi Arabia","Senegal",
                        "Serbia","Seychelles","Sierra Leone","Singapore","Sint Maarten","Slovakia","Slovenia","Solomon Islands",
                        "Somalia","South Africa","South Georgia and the South Sandwich Islands","South Korea","South Sudan",
                        "Spain","Spratly Islands","Sri Lanka","Sudan","Suriname","Svalbard","Swaziland","Sweden","Switzerland",
                        "Syria","Taiwan","Tajikistan","Tanzania","Thailand","The Bahamas","The Gambia","Timor-leste","Togo",
                        "Tokelau","Tonga","Trinidad and Tobago","Tromelin Island","Tunisia","Turkey","Turkmenistan",
                        "Turks and Caicos Islands","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom",
                        "United States","Uruguay","Uzbekistan","Vanuatu","Venezuela","Vietnam","Virgin Islands","Wake Island",
                        "Wallis and Futuna","West Bank","Western Sahara","Yemen","Zambia","Zimbabwe","Åland Islands",
                    ];

                    $disabilities = [
                        "A No disability","B Autistic disorder","C Blind/partial sight","D Deaf/partial hearing",
                        "E Long standing illness","F Mental health","G Learning difficulty","H Wheelchair/mobility",
                        "I Other disability","J Multiple disabilities",
                    ];

                    $heardFrom = [
                        "Event","Social Media","Search Engine (e.g Google)","Student Referral","Agent","Email",
                        "Website Courses","Advertisement","Other",
                    ];
                @endphp

                <!-- enrol form start -->
                <section class="contact_section section_space" data-bg-color="#F1F1E9">
                <div class="container">

                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
                    <link rel="stylesheet" href="{{ asset('assets/css/enrol-select.css') }}">

                    @verbatim
                    <style>
                    .enrol-zf { --zf-accent:#c00000; --zf-error:#263475; --zf-border:#cfcfcf; --zf-text:#000; --zf-hint:#595959;
                        font-family:'Montserrat',sans-serif; color:var(--zf-text); max-width:760px; margin:0 auto;
                        background:#fff; padding:30px 50px 40px; border-radius:6px; box-shadow:0 2px 14px rgba(0,0,0,.06); position:relative; }
                    .enrol-zf *, .enrol-zf *::before, .enrol-zf *::after { box-sizing:border-box; }
                    .enrol-zf .zf-title { font-size:26px; font-weight:500; margin:0 0 18px; text-align:center; color:var(--zf-text); }
                    .enrol-zf hr { margin-left: -50px; margin-right: -50px; }
                    .enrol-zf .zf-section { font-size:20px; font-weight:600; margin:28px 0 4px; padding-top:6px; color:var(--zf-text); }
                    .enrol-zf .zf-section-desc { font-size:13px; line-height:1.6; margin:0 0 6px; color:var(--zf-hint); }
                    .enrol-zf .zf-field { margin:10px 0; }
                    .enrol-zf .zf-label { display:block; font-size:14px; font-weight:500; margin-bottom:6px; color:#000; line-height:1.5; }
                    .enrol-zf .zf-label em { color:var(--zf-error); font-style:normal; margin-left:3px; }
                    .enrol-zf .zf-row { display:flex; gap:16px; }
                    .enrol-zf .zf-row > .zf-cell { flex:1 1 0; min-width:0; }
                    .enrol-zf .zf-row + .zf-row, .enrol-zf .zf-cell + .zf-row, .enrol-zf .zf-row + .zf-cell { margin-top:10px; }
                    .enrol-zf .zf-cell { margin-bottom:0; }
                    .enrol-zf .zf-w50 { max-width:50%; }
                    .enrol-zf input[type=text], .enrol-zf input[type=tel], .enrol-zf select, .enrol-zf textarea {
                        width:100%; font-family:inherit; font-size:14px; color:#000; background-color:#fff;
                        border:1px solid var(--zf-border) !important; border-radius:4px; outline:none; transition:border-color .15s, box-shadow .15s;
                        height:38px !important; min-height:0 !important; padding-top:0 !important; padding-bottom:0 !important; padding-right:12px !important; padding-left:12px; margin:0 !important; line-height:36px !important; box-shadow:none; }
                    .enrol-zf textarea { height:auto !important; min-height:90px !important; padding-top:8px !important; padding-bottom:8px !important; line-height:1.5 !important; resize:vertical; }
                    .enrol-zf input[type=text]:focus, .enrol-zf input[type=tel]:focus, .enrol-zf select:focus, .enrol-zf textarea:focus {
                        border-color:var(--zf-accent) !important; box-shadow:0 0 0 1px var(--zf-accent); }
                    .enrol-zf .zf-cell.has-error input[type=text], .enrol-zf .zf-cell.has-error input[type=tel], .enrol-zf .zf-cell.has-error select, .enrol-zf .zf-cell.has-error textarea { border-color:var(--zf-error) !important; }
                    .enrol-zf select { appearance:none; -webkit-appearance:none; padding-right:34px !important; cursor:pointer;
                        background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path d='M1 1l5 5 5-5' fill='none' stroke='%23555' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'/></svg>");
                        background-repeat:no-repeat; background-position:right 12px center; }
                    .enrol-zf .zf-sub { display:block; font-size:12px; color:var(--zf-hint); margin-top:5px; font-style:italic; }
                    .enrol-zf .zf-err { display:none; color:var(--zf-error); font-size:12px; margin:5px 0 0; line-height:1.4; }
                    .enrol-zf .zf-cell.has-error input[type=text], .enrol-zf .zf-cell.has-error select, .enrol-zf .zf-cell.has-error textarea,
                    .enrol-zf .zf-cell.has-error .zf-upload, .enrol-zf .zf-cell.has-error .zf-terms-box { border-color:var(--zf-error); }
                    .enrol-zf .iti { width:100%; display:block; }
                    .enrol-zf .iti input[type=text], .enrol-zf .iti input[type=tel] { width:100%; }
                    .enrol-zf .zf-check { display:flex; align-items:flex-start; gap:10px; font-size:14px; line-height:1.5; margin:8px 0; cursor:pointer; }
                    .enrol-zf .zf-check input { margin-top:3px; width:17px; height:17px; accent-color:var(--zf-accent); flex:0 0 auto; cursor:pointer; }
                    .enrol-zf .zf-terms-box { max-height:180px; overflow:auto; border:1px solid var(--zf-border); border-radius:4px; padding:12px 14px; font-size:14px; line-height:1.6; margin-bottom:10px; }
                    .enrol-zf .zf-terms-box p { margin:0 0 10px; }
                    .enrol-zf .zf-terms-box a { color:#3333ff; text-decoration:underline; }
                    .enrol-zf .zf-upload { display:inline-flex; align-items:center; gap:10px; background:#fff; border:1px dashed #9a9a9a; border-radius:4px;
                        padding:12px 18px; font-family:inherit; font-size:14px; cursor:pointer; color:#000; transition:border-color .15s, background .15s; }
                    .enrol-zf .zf-upload:hover, .enrol-zf .zf-upload:focus { border-color:var(--zf-accent); outline:none; background:#fafafa; }
                    .enrol-zf .zf-upload svg { width:20px; height:20px; stroke:var(--zf-accent); fill:none; stroke-width:2; }
                    .enrol-zf .zf-filelist { display:flex; align-items:center; gap:10px; margin-top:10px; padding:8px 12px; border:1px solid var(--zf-border); border-radius:4px; font-size:13px; }
                    .enrol-zf .zf-filelist[hidden] { display:none; }
                    .enrol-zf .zf-filelist .zf-fname { flex:1; min-width:0; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
                    .enrol-zf .zf-filelist .zf-fsize { color:var(--zf-hint); white-space:nowrap; }
                    .enrol-zf .zf-remove { border:0; background:transparent; font-size:20px; line-height:1; cursor:pointer; color:#555; padding:0 4px; }
                    .enrol-zf .zf-remove:hover { color:var(--zf-error); }
                    .enrol-zf .zf-footer { text-align:center; margin-top:26px; }
                    .enrol-zf .zf-submit { background:var(--zf-accent); color:#fff; border:1px solid transparent; border-radius:4px; font-family:inherit;
                        font-size:15px; font-weight:600; padding:12px 44px; cursor:pointer; transition:opacity .15s; }
                    .enrol-zf .zf-submit:hover { opacity:.9; }
                    .enrol-zf .zf-submit[disabled] { opacity:.6; cursor:not-allowed; }
                    .swal-modal.ascencia-passport-popup .swal-footer { text-align:center; }
                    .swal-modal.ascencia-passport-popup .swal-button { background:#cd0732; color:#fff; }
                    .swal-modal.ascencia-passport-popup .swal-button:not([disabled]):hover,
                    .swal-modal.ascencia-passport-popup .swal-button:active { background:#a3021b; }
                    .swal-modal.ascencia-passport-popup .swal-button:focus { box-shadow:0 0 0 3px rgba(205,7,50,.25); }
                    .enrol-zf .zf-alert { display:none; background:#fdecee; border:1px solid var(--zf-error); color:var(--zf-error); border-radius:4px; padding:10px 14px; font-size:13px; margin-top:18px; }
                    .enrol-zf .zf-thanks { text-align:center; padding:50px 10px; }
                    .enrol-zf .zf-thanks h2 { font-size:26px; font-weight:700; margin-bottom:12px; }
                    .enrol-zf .zf-thanks p { font-size:15px; line-height:1.7; color:#333; }
                    .zf-overlay { position:fixed; inset:0; background:rgba(0,0,0,.45); z-index:99999; display:flex; align-items:center; justify-content:center; }
                    .zf-overlay[hidden] { display:none; }
                    .zf-loader-box { background:#fff; border-radius:8px; padding:26px 40px; text-align:center; font-family:'Montserrat',sans-serif; font-size:14px; font-weight:500; }
                    .zf-dots { display:flex; gap:7px; justify-content:center; margin-bottom:12px; }
                    .zf-dots span { width:10px; height:10px; border-radius:50%; background:#c00000; animation:zfBounce 1s infinite ease-in-out both; }
                    .zf-dots span:nth-child(2){ animation-delay:.15s } .zf-dots span:nth-child(3){ animation-delay:.3s } .zf-dots span:nth-child(4){ animation-delay:.45s }
                    @keyframes zfBounce { 0%,80%,100%{ transform:scale(.5); opacity:.5 } 40%{ transform:scale(1); opacity:1 } }
                    .flatpickr-calendar { font-family:'Montserrat',sans-serif; }
                    .flatpickr-day.selected, .flatpickr-day.selected:hover { background:#c00000; border-color:#c00000; }
                    @media (max-width:640px) {
                        .enrol-zf { padding:22px 18px 30px; }
                        .enrol-zf hr { margin-left:-18px; margin-right:-18px; }
                .enrol-zf .zf-row { flex-direction:column; gap:10px; }
                        .enrol-zf .zf-w50 { max-width:100%; }
                    }

                            .zf-two-columns {
                            display: flex;
                            gap: 20px;
                            width: 100%;
                            align-items: flex-start;
                            }

                            .zf-two-columns .zf-field {
                            flex: 1 1 0;
                            width: 0;
                            min-width: 0;
                            max-width: none;
                            }

                            .zf-two-columns select,
                            .zf-two-columns input {
                            width: 100%;
                            box-sizing: border-box;
                            }

                            /* Mobile responsive */
                            @media (max-width: 600px) {
                            .zf-two-columns {
                                flex-direction: column;
                                gap: 15px;
                            }

                            .zf-two-columns .zf-field {
                                width: 100%;
                                flex: none;
                            }
                            }

                    </style>
                    @endverbatim

                    <div class="enrol-zf" id="enrolWrap">

                    <h2 class="zf-title mb-4 mt-2">Enrolment Form</h2>
                    <hr>

                    <form id="enrolForm" method="post" action="{{ url('enrol-form/submit') }}" data-action="{{ url('enrol-form/submit') }}" data-passport-check="{{ url('enrol-form/check-passport') }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        <input type="hidden" name="submission_id" value="{{ (string) \Illuminate\Support\Str::uuid() }}">

                        <!-- Name -->
                        <div class="zf-field">
                        <label class="zf-label" for="first_name">Name <em>*</em></label>
                        <div class="zf-row">
                            <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="first_name" name="first_name" maxlength="255" autocomplete="given-name">
                            <span class="zf-sub">First Name</span>
                            <p class="zf-err"></p>
                            </div>
                            <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="last_name" name="last_name" maxlength="255" autocomplete="family-name" aria-label="Last Name">
                            <span class="zf-sub">Last Name</span>
                            <p class="zf-err"></p>
                            </div>
                        </div>
                        </div>

                        {{-- <!-- Gender -->
                        <div class="zf-field zf-w50">
                        <label class="zf-label" for="gender">Gender <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="gender" name="gender">
                            <option value="">-Select-</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Date of birth -->
                        <div class="zf-field zf-w50">
                        <label class="zf-label" for="dob">Date of birth <em>*</em></label>
                        <div class="zf-cell" data-type="date" data-req="1">
                            <input type="text" id="dob" name="dob" maxlength="255" autocomplete="off">
                            <span class="zf-sub">dd-MMM-yyyy</span>
                            <p class="zf-err"></p>
                        </div>
                        </div> --}}

                            <div class="zf-two-columns">

                            <!-- Gender - Left -->
                            <div class="zf-field zf-w50">
                                <label class="zf-label" for="gender">Gender <em>*</em></label>
                                <div class="zf-cell" data-type="select" data-req="1">
                                <select id="gender" name="gender">
                                    <option value="">-Select-</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Prefer not to say">Prefer not to say</option>
                                </select>
                                <p class="zf-err"></p>
                                </div>
                            </div>

                            <!-- Date of Birth - Right -->
                            <div class="zf-field zf-w50">
                                <label class="zf-label" for="dob">Date of birth <em>*</em></label>
                                <div class="zf-cell" data-type="date" data-req="1">
                                <input type="text" id="dob" name="dob"
                                        maxlength="255" autocomplete="off">
                                {{-- <span class="zf-sub">dd-MMM-yyyy</span> --}}
                                <p class="zf-err"></p>
                                </div>
                            </div>

                            </div>


                        <!-- Email -->
                        <div class="zf-field">
                        <label class="zf-label" for="email">Email <em>*</em></label>
                        <div class="zf-cell" data-type="email" data-req="1">
                            <input type="text" id="email" name="email" maxlength="255" inputmode="email" autocapitalize="none" autocomplete="email">
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Phone -->
                        <div class="zf-field">
                        <label class="zf-label" for="phone_input">Contact Number <em>*</em></label>
                        <div class="zf-cell" data-type="phone" data-req="1">
                            <div style="display:grid;grid-template-columns:minmax(110px,40%) minmax(0,1fr);gap:12px">
                            <div style="min-width:0">
                                <select id="phone_country_code" name="phone_country_code" aria-label="Country calling code">
                                <option value="">Country code</option>
                                @foreach ($callingCodes as $callingCode)
                                    <option value="{{ $callingCode['code'] }}" @selected($callingCode['name'] === 'Malta')>{{ $callingCode['name'] }} ({{ $callingCode['code'] }})</option>
                                @endforeach
                                </select>
                            </div>
                            <div style="min-width:0">
                                <input type="tel" id="phone_input" name="phone_national_number" maxlength="20" autocomplete="tel-national" aria-label="Phone number without country code">
                            </div>
                            </div>
                            <input type="hidden" id="phone" name="phone" value="">
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Address -->
                        <h2 class="zf-section">Address</h2>

                        <div class="zf-field">
                        <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="address_line1" name="address_line1" maxlength="255" autocomplete="address-line1" aria-label="House / Flat Number">
                            <span class="zf-sub">House / Flat Number</span>
                            <p class="zf-err"></p>
                        </div>
                        <div class="zf-cell" data-type="text" data-req="1" style="margin-top:10px">
                            <input type="text" id="address_line2" name="address_line2" maxlength="255" autocomplete="address-line2" aria-label="Street">
                            <span class="zf-sub">Street</span>
                            <p class="zf-err"></p>
                        </div>
                        <div class="zf-row" style="margin-top:10px">
                            <div class="zf-cell" data-type="text" data-req="0">
                            <input type="text" id="city" name="city" maxlength="255" autocomplete="address-level2" aria-label="City">
                            <span class="zf-sub">City</span>
                            <p class="zf-err"></p>
                            </div>
                            <div class="zf-cell" data-type="text" data-req="0">
                            <input type="text" id="zip" name="zip" maxlength="255" autocomplete="postal-code" aria-label="Postal / Zip Code">
                            <span class="zf-sub">Postal / Zip Code</span>
                            <p class="zf-err"></p>
                            </div>
                        </div>
                        <div class="zf-cell" data-type="select" data-req="0" style="margin-top:10px">
                            <select id="country_residence" name="country_residence" autocomplete="country" aria-label="Country of residence">
                            <option value="">-Select-</option>
                            @foreach ($countries as $c)
                                <option value="{{ $c }}" {{ $c === 'India' ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                            </select>
                            <span class="zf-sub">Country of residence</span>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="nationality" name="nationality" aria-label="Nationality">
                            <option value="">-Select-</option>
                            @foreach ($countries as $c)
                                <option value="{{ $c }}" {{ $c === 'India' ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                            </select>
                            <span class="zf-sub">Nationality*</span>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="country_birth" name="country_birth" aria-label="Country of birth">
                            <option value="">-Select-</option>
                            @foreach ($countries as $c)
                                <option value="{{ $c }}" {{ $c === 'India' ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                            </select>
                            <span class="zf-sub">Country of birth*</span>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Programme details -->
                        <h2 class="zf-section">Programme Details</h2>

                        <div class="zf-field">
                        <label class="zf-label" for="course">Which course are you applying for? <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="course" name="course">
                            <option value="">{{ empty($courses) ? 'No programmes currently available' : '-Select-' }}</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="mode_of_study">Mode of Study <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="mode_of_study" name="mode_of_study">
                            <option value="">-Select-</option>
                            <option value="Full Time (On-Campus)" selected>Full Time (On-Campus)</option>
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="start_date">When would you like to start your study? <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="start_date" name="start_date">
                            <option value="">-Select-</option>
                            @foreach ($salesIntakes as $salesIntake)
                                <option value="{{ $salesIntake['label'] }}" @selected(count($salesIntakes) === 1)>{{ $salesIntake['label'] }}</option>
                            @endforeach
                            </select>
                            @if ($intakeError)
                            <p role="alert" style="color:#263475">{{ $intakeError }}</p>
                            @endif
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="higher_qualification">Higher Qualification <em>*</em></label>
                        <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="higher_qualification" name="higher_qualification" maxlength="255" autocomplete="off">
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Disabilities -->
                        <h2 class="zf-section">Disabilities/Special Needs</h2>
                        <p class="zf-section-desc">Offers are made on academic grounds only and the information you submit will be used to help Ascencia Malta provide appropriate support.</p>

                        <div class="zf-field">
                        <label class="zf-label" for="disability">Disclose any disability/medical condition <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="disability" name="disability">
                            <option value="">-Select-</option>
                            @foreach ($disabilities as $d)
                                <option value="{{ $d }}">{{ $d }}</option>
                            @endforeach
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Criminal record -->
                        <h2 class="zf-section">Declaration of Criminal Record</h2>
                        <p class="zf-section-desc">In an effort to help Ascencia Malta reduce the risk of harm or injury to their staff and students caused by the criminal behaviour of other students we must know about any relevant criminal convictions an applicant has.</p>

                        <div class="zf-field">
                        <label class="zf-label" for="criminal_conviction">Do you have any past/present criminal conviction? <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="criminal_conviction" name="criminal_conviction">
                            <option value="">-Select-</option>
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="criminal_details">If other, please give details - Do you have any past/present criminal conviction? <em>*</em></label>
                        <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="criminal_details" name="criminal_details" maxlength="255" autocomplete="off">
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Documents -->
                        <h2 class="zf-section">Documents</h2>
                        <p class="zf-section-desc">Please upload a copy of your passport/ID and qualification or Work reference letter</p>

                        <div class="zf-field">
                        <label class="zf-label" for="passport_number">Passport Number <em>*</em></label>
                        <div class="zf-cell" data-type="text" data-req="1">
                            <input type="text" id="passport_number" name="passport_number" maxlength="255" autocomplete="off">
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" id="passportCopyLabel">Passport Copy <em>*</em></label>
                        <div class="zf-cell" data-type="file" data-req="1">
                            <input type="file" id="passport_copy" name="passport_copy" hidden>
                            <button type="button" class="zf-upload" id="passportUploadBtn" aria-labelledby="passportCopyLabel">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4M12 4l-4 4M12 4l4 4M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>Choose File</span>
                            </button>
                            <div class="zf-filelist" id="passportFileList" hidden>
                            <span class="zf-fname"></span>
                            <span class="zf-fsize"></span>
                            <button type="button" class="zf-remove" id="passportRemoveBtn" aria-label="Remove file">&times;</button>
                            </div>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Declaration -->
                        <h2 class="zf-section">Declaration<em  style="margin-left:0; color: #c00000;">*</em></h2>

                        <div class="zf-field">
                        {{-- <label class="zf-label"></label> --}}
                        <div class="zf-cell" data-type="group" data-req="1">
                            <label class="zf-check">
                            <input type="checkbox" name="declaration[]" value="I confirm that the information I have submitted on this application form is accurate and complete *">
                            <span>I confirm that the information I have submitted on this application form is accurate and complete *</span>
                            </label>
                            <label class="zf-check">
                            <input type="checkbox" name="declaration[]" value="Ascencia Malta reserves the right to accept or decline your application based on Admission&#39;s panel review. *">
                            <span>Ascencia Malta reserves the right to accept or decline your application based on Admission&#39;s panel review. *</span>
                            </label>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="how_heard">How did you hear about Ascencia Malta? <em>*</em></label>
                        <div class="zf-cell" data-type="select" data-req="1">
                            <select id="how_heard" name="how_heard">
                            <option value="">-Select-</option>
                            @foreach ($heardFrom as $h)
                                <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                            </select>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-field">
                        <label class="zf-label" for="additional_info">Additional Information (if any)</label>
                        <div class="zf-cell" data-type="textarea" data-req="0">
                            <textarea id="additional_info" name="additional_info" maxlength="65535" autocomplete="off"></textarea>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <!-- Hidden fields (same values as the original form) -->
                        <input type="hidden" name="intake_month" value="{{ $salesIntakes[0]['month'] ?? '' }}">
                        <input type="hidden" name="intake_year" value="{{ $salesIntakes[0]['year'] ?? '' }}">
                        <input type="hidden" name="miscellaneous" value="Messenger">
                        <input type="hidden" name="fees_source" value="Other">
                        <input type="hidden" name="students_source" value="Direct">
                        <input type="hidden" name="agents" value="NEW-DIRECT-INTL-MALTA">
                        <input type="hidden" name="agents_contacts" value="NEW-DIRECT-INTL-MALTA">

                        <!-- Terms and conditions -->
                        <div class="zf-field">
                        <label class="zf-label" id="termsLabel">Terms and Conditions <em>*</em></label>
                        <div class="zf-cell" data-type="terms" data-req="1">
                            <div class="zf-terms-box" role="group" aria-labelledby="termsLabel">
                            <p>I accept that&nbsp; Ascencia Malta collects and uses the personal data I have just entered in this form in order to send me educational proposals, which I have agreed to receive.</p>
                            <p>The information I provide will be processed in accordance with Ascencia Malta <a href="https://www.ascenciamalta.edu.mt/our-policies" target="_blank" rel="noopener noreferrer">Policies</a>.</p>
                            </div>
                            <label class="zf-check">
                            <input type="checkbox" id="terms" name="terms" value="Agreed">
                            <span>I accept the Terms and Conditions.</span>
                            </label>
                            <p class="zf-err"></p>
                        </div>
                        </div>

                        <div class="zf-alert" id="zfAlert" role="alert"></div>

                        <div class="zf-footer">
                        <button type="submit" class="zf-submit" id="zfSubmitBtn" @disabled(empty($salesIntakes) || empty($callingCodes) || empty($courses))>Submit</button>
                        </div>
                    </form>

                    <div class="zf-thanks" id="zfThanks" hidden>
                        <h2>Thank you!</h2>
                        <p>Your application has been submitted successfully.<br>Our admissions team will review it and get in touch with you shortly.</p>
                    </div>
                    </div>

                    <div class="zf-overlay" id="zfSubmitting" hidden>
                    <div class="zf-loader-box">
                        <div class="zf-dots"><span></span><span></span><span></span><span></span></div>
                        <div role="alert" aria-live="assertive">Submitting...</div>
                    </div>
                    </div>

                    <script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
            <script src="{{ asset('assets/js/enrol-select.js') }}"></script>

                    @verbatim
                    <script>
                    (function () {
                    'use strict';

                    var form = document.getElementById('enrolForm');
                    if (!form) { return; }

                    var MAX_FILE_MB = 25;
                    var MAX_FILE_BYTES = MAX_FILE_MB * 1024 * 1024;
                    var MONTHS = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

                    var MSG = {
                        required: 'Enter a value for this field.',
                        select: 'Select a choice.',
                        email: 'Enter a valid email address. (eg: yourname@domain.com)',
                        phone: 'Enter a valid phone number. Allowed special characters: + - . ( ) space',
                        phoneStart: 'Enter a phone number that doesnt begin with + or ).',
                        phoneMin: 'You must enter at least 8 digits.',
                        phoneMax: 'Maximum limit: 12 digits.',
                        date: 'Choose a date.',
                        dateInvalid: 'Enter a valid date.',
                        file: 'Upload a file here. ',
                        choose: 'Choose your option(s).',
                        terms: 'You must accept the terms and conditions. ',
                        network: 'Please check your internet connection and try again.',
                        generic: 'Something went wrong while submitting the form. Please try again.',
                        invalidEntries: 'Invalid entries found. Please check your entries and try again.'
                    };

                    /* ---------- helpers ---------- */
                    function $(sel, root) { return (root || document).querySelector(sel); }
                    function all(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

                    function setError(cell, msg) {
                        var p = $('.zf-err', cell);
                        if (p) { p.textContent = msg || ''; p.style.display = msg ? 'block' : 'none'; }
                        cell.classList.toggle('has-error', !!msg);
                    }

                    function formatDate(d) {
                        var dd = String(d.getDate()); if (dd.length < 2) { dd = '0' + dd; }
                        return dd + '-' + MONTHS[d.getMonth()] + '-' + d.getFullYear();
                    }

                    function parseDate(s) {
                        var m = /^(\d{1,2})-([A-Za-z]{3})-(\d{4})$/.exec((s || '').trim());
                        if (!m) { return null; }
                        var mi = -1, i;
                        for (i = 0; i < 12; i++) { if (MONTHS[i].toLowerCase() === m[2].toLowerCase()) { mi = i; break; } }
                        if (mi < 0) { return null; }
                        var d = parseInt(m[1], 10), y = parseInt(m[3], 10);
                        if (y < 1900) { return null; }
                        var dt = new Date(y, mi, d);
                        if (dt.getFullYear() !== y || dt.getMonth() !== mi || dt.getDate() !== d) { return null; }
                        return dt;
                    }

                    function humanSize(b) {
                        if (b < 1024) { return b + ' B'; }
                        if (b < 1048576) { return (b / 1024).toFixed(1) + ' KB'; }
                        return (b / 1048576).toFixed(1) + ' MB';
                    }

                    /* ---------- phone (country code picker) ---------- */
                    var phoneInput = $('#phone_input');
                    var phoneHidden = $('#phone');
                    var phoneCountryCode = $('#phone_country_code');
                    phoneInput.addEventListener('input', function () {
                        phoneInput.value = phoneInput.value.replace(/[^0-9+\-.() ]/g, '');
                        phoneHidden.value = fullPhone();
                    });
                    phoneCountryCode.addEventListener('change', function () {
                        phoneHidden.value = fullPhone();
                        validateCell(phoneInput.closest('[data-type="phone"]'));
                    });

                    function fullPhone() {
                        var raw = phoneInput.value.trim();
                        if (!raw) { return ''; }
                        var digits = raw.replace(/\D/g, '');
                        return phoneCountryCode.value ? phoneCountryCode.value + digits : '';
                    }

                    $('#start_date').addEventListener('change', function () {
                        var parts = this.value.split(' ');
                        form.elements.intake_year.value = parts.pop() || '';
                        form.elements.intake_month.value = parts.join(' ');
                    });

                    /* ---------- passport duplicate check ---------- */
                    var passportInput = $('#passport_number');
                    var passportRevision = 0;
                    var lastPassportPopup = '';
                    function passportExistsPopup() {
                        var value = passportInput.value.trim().toUpperCase();
                        if (lastPassportPopup !== value) {
                        lastPassportPopup = value;
                        window.swal({
                            title: 'Passport already exists',
                            text: 'Passport number already exists.',
                            icon: 'warning',
                            className: 'ascencia-passport-popup',
                            button: 'OK'
                        });
                        }
                    }
                    passportInput.addEventListener('input', function () {
                        passportRevision++;
                        lastPassportPopup = '';
                    });
                    async function checkPassport() {
                        var value = passportInput.value.trim().toUpperCase();
                        if (!value) { return false; }
                        passportInput.value = value;
                        var revision = ++passportRevision;
                        var cell = passportInput.closest('.zf-cell');
                        var body = new FormData();
                        body.set('_token', form.elements._token.value);
                        body.set('passport_number', value);
                        try {
                        var response = await fetch(form.getAttribute('data-passport-check'), {
                            method: 'POST', body: body, credentials: 'same-origin',
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        var data = await response.json();
                        if (revision !== passportRevision) { return false; }
                        if (!response.ok || data.success !== true || typeof data.exists !== 'boolean') {
                            throw new Error('Passport check failed');
                        }
                        setError(cell, data.exists ? 'Passport number already exists.' : '');
                        if (data.exists) { passportExistsPopup(); }
                        return !data.exists;
                        } catch (error) {
                        if (revision === passportRevision) {
                            setError(cell, 'Unable to check passport number. Please try again.');
                        }
                        return false;
                        }
                    }
                    passportInput.addEventListener('change', function () { checkPassport(); });

                    /* ---------- date picker ---------- */
                    var dobInput = $('#dob');
                    if (window.flatpickr) {
                        window.flatpickr(dobInput, {
                        dateFormat: 'd-M-Y',
                        allowInput: true,
                        maxDate: 'today',
                        disableMobile: true,
                        onClose: function () { validateCell(dobInput.closest('.zf-cell')); }
                        });
                    }

                    /* ---------- file upload ---------- */
                    var fileInput = $('#passport_copy');
                    var uploadBtn = $('#passportUploadBtn');
                    var fileList = $('#passportFileList');
                    var removeBtn = $('#passportRemoveBtn');

                    uploadBtn.addEventListener('click', function () { fileInput.click(); });
                    fileInput.addEventListener('change', function () {
                        var f = fileInput.files && fileInput.files[0];
                        if (f) {
                        $('.zf-fname', fileList).textContent = f.name;
                        $('.zf-fsize', fileList).textContent = humanSize(f.size);
                        fileList.hidden = false;
                        } else {
                        fileList.hidden = true;
                        }
                        validateCell(fileInput.closest('.zf-cell'));
                    });
                    removeBtn.addEventListener('click', function () {
                        fileInput.value = '';
                        fileList.hidden = true;
                        validateCell(fileInput.closest('.zf-cell'));
                    });

                    /* ---------- validation ---------- */
                    function validateCell(cell) {
                        var type = cell.getAttribute('data-type');
                        var req = cell.getAttribute('data-req') === '1';
                        var el = $('input:not([type=hidden]):not([type=file]), select, textarea', cell);
                        var msg = '';
                        var v;

                        switch (type) {
                        case 'text':
                        case 'textarea':
                            v = el.value.trim();
                            if (req && !v) { msg = MSG.required; }
                            break;

                        case 'select':
                            if (req && !el.value) { msg = MSG.select; }
                            break;

                        case 'email':
                            v = el.value.trim();
                            if (!v) { if (req) { msg = MSG.required; } }
                            else if (!/^[^\s\x40]+\x40[^\s\x40]+\.[^\s\x40]{2,}$/.test(v)) { msg = MSG.email; }
                            break;

                        case 'phone':
                            v = phoneInput.value.trim();
                            if (!phoneCountryCode.value) { msg = 'Select a country calling code.'; }
                            else if (!v) { if (req) { msg = MSG.required; } }
                            else if (/^[+)]/.test(v)) { msg = MSG.phoneStart; }
                            else if (!/^[0-9+\-.() ]+$/.test(v)) { msg = MSG.phone; }
                            else {
                            var digits = v.replace(/\D/g, '');
                            if (digits.length < 6) { msg = 'Enter at least 6 digits.'; }
                            else if (digits.length > 14 || fullPhone().length > 17) { msg = 'Enter a valid phone number.'; }
                            }
                            break;

                        case 'date':
                            v = el.value.trim();
                            if (!v) { if (req) { msg = MSG.date; } }
                            else {
                            var dt = parseDate(v);
                            var today = new Date(); today.setHours(0, 0, 0, 0);
                            if (!dt) { msg = MSG.dateInvalid; }
                            else if (dt > today) { msg = 'Choose a date on or before ' + formatDate(today) + '.'; }
                            }
                            break;

                        case 'file':
                            var f = fileInput.files && fileInput.files[0];
                            if (!f) { if (req) { msg = MSG.file; } }
                            else if (f.size > MAX_FILE_BYTES) { msg = 'File size should be less than ' + MAX_FILE_MB + 'MB.'; }
                            break;

                        case 'group':
                            if (req && all('input[type=checkbox]:checked', cell).length === 0) { msg = MSG.choose; }
                            break;

                        case 'terms':
                            if (req && !$('input[type=checkbox]', cell).checked) { msg = MSG.terms; }
                            break;
                        }

                        setError(cell, msg);
                        return msg === '';
                    }

                    var cells = all('.zf-cell', form);

                    cells.forEach(function (cell) {
                        cell.addEventListener('focusout', function (e) {
                  if (e.relatedTarget && e.relatedTarget.closest('.zf-select-panel')) { return; }
                        var t = cell.getAttribute('data-type');
                        if (t === 'group' || t === 'terms' || t === 'file') { return; }
                        validateCell(cell);
                        });
                        var recheck = function () { if (cell.classList.contains('has-error')) { validateCell(cell); } };
                        cell.addEventListener('input', recheck);
                        cell.addEventListener('change', recheck);
                    });

                    function focusCell(cell) {
                        var t = cell.getAttribute('data-type');
                        var target = t === 'file' ? uploadBtn : $('input:not([type=hidden]):not([type=file]), select, textarea', cell);
                if (target && target.matches('select.zf-select-native')) { target = target.parentElement.querySelector('.zf-select-trigger'); }
                        if (target) {
                        try { target.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch (e) {}
                        target.focus({ preventScroll: true });
                        }
                    }

                    function validateAll() {
                        var firstBad = null;
                        cells.forEach(function (cell) {
                        if (!validateCell(cell) && !firstBad) { firstBad = cell; }
                        });
                        if (firstBad) { focusCell(firstBad); }
                        return !firstBad;
                    }

                    /* ---------- submit ---------- */
                    var alertBox = $('#zfAlert');
                    var overlay = $('#zfSubmitting');
                    var submitBtn = $('#zfSubmitBtn');
                    var thanks = $('#zfThanks');

                    function showAlert(msg) {
                        alertBox.textContent = msg || '';
                        alertBox.style.display = msg ? 'block' : 'none';
                    }

                    function setBusy(b) {
                        overlay.hidden = !b;
                        submitBtn.disabled = b;
                    }

                    function applyServerErrors(errors) {
                        var first = null;
                        Object.keys(errors || {}).forEach(function (key) {
                        var base = key.split('.')[0];
                        var el = form.querySelector('[name="' + base + '"], [name="' + base + '[]"]');
                        var cell = el ? el.closest('.zf-cell') : null;
                        if (cell) {
                            setError(cell, errors[key][0]);
                            if (base === 'passport_number' && /already exists/i.test(errors[key][0])) { passportExistsPopup(); }
                            if (!first) { first = cell; }
                        }
                        });
                        if (first) { focusCell(first); }
                        return !!first;
                    }

                    form.addEventListener('submit', async function (e) {
                        e.preventDefault();
                        if (submitBtn.disabled) { return; }
                        showAlert('');

                        if (!validateAll()) { return; }
                        setBusy(true);
                        if (!await checkPassport()) {
                        setBusy(false);
                        passportInput.focus();
                        return;
                        }

                        phoneHidden.value = fullPhone();

                        var fd = new FormData(form);
                        setBusy(true);

                        fetch(form.getAttribute('data-action'), {
                        method: 'POST',
                        body: fd,
                        credentials: 'same-origin',
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        })
                        .then(function (res) {
                        return res.json().catch(function () { return {}; }).then(function (data) {
                            return { status: res.status, ok: res.ok, data: data };
                        });
                        })
                        .then(function (r) {
                        setBusy(false);
                        if (r.ok && r.data.success === true) {
                            form.hidden = true;
                            thanks.hidden = false;
                            var title = $('.zf-title');
                            if (title) { title.hidden = true; }
                            try { $('#enrolWrap').scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch (err) {}
                        } else if (r.status === 422) {
                            if (!applyServerErrors(r.data.errors)) { showAlert(MSG.invalidEntries); }
                        } else if (r.status === 419) {
                            showAlert('Your session has expired. Please refresh the page and try again.');
                        } else {
                            showAlert(MSG.generic);
                        }
                        })
                        .catch(function () {
                        setBusy(false);
                        showAlert(MSG.network);
                        });
                    });
                    })();
                    </script>
                    @endverbatim

                </div>
                </section>
                <!-- enrol form end -->

    </main>
@endsection
