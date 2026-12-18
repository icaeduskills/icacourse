
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-NDKPWTPM');</script>
    <!-- End Google Tag Manager -->    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>AI in Accounting | ICA Edu Skills</title>
    <meta name="description" content="Learn how AI is transforming accounting with automation, data analysis, auditing, forecasting, and financial reporting. Gain practical skills to improve accuracy, efficiency, and decision-making." />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="profile" href="http://gmpg.org/xfn/11" />
    <link rel="icon" href="{{ url('/assets/frontend/images/favicon.ico') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css?ver=6.8.2' rel='stylesheet' />
    <link href="{{ url('assets/frontend/css/plugins/slick.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/animate.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/flaticon/flaticon.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/ad-page.css') }}" rel="stylesheet">
    <style>
        .price-heading {
            background: #abacff;
            border-radius: 5px 5px 0 0;
        }
        .price-heading h6 {
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NDKPWTPM"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->    
    <div class="aside-overlay trigger-right"></div>


    <div class="banner-pagelanding vh-100 pt-0" id="brochure">
        <div class="container">
            <div class="row" style="justify-content: center;" >
                <div class="col-lg-5 text-center">
                    <div class="my-4">
                        <h2 class="text-center fw-bold">Lorem ipsum dolor sit amet</h2>
                        <div class="price-heading p-3">
                            <div class="row">
                                <div class="col-5">
                                    <img src="{{ url('/assets/frontend/images/logo.png') }}">
                                </div>
                                <div class="col-7"  style="text-align: left;">
                                    <h6> 
                                        @php $amount = 0 @endphp
                                        @foreach(json_decode($contentMain->course_id) as $course_id)
                                            @php 
                                                $course = getCourseById($course_id);
                                            @endphp
                                            {{ $course->name }}
                                            @php $amount += getOneTimePayFee($course->erp_course_id)->Down_Payment; @endphp
                                        @endforeach
                                    </h6>
                                    <span style="font-size: 25px;font-weight: 800;"> <strike>₹{{ $amount }}/-</strike> ₹{{ $amount - 14000}}/- </span>
                                </div>
                            </div>
                        </div>
                        <div class="banner-form text-center" id="banner-form">
                            <form id="directAdmissionProcess" class="" action="{{ route('phonepe-course-purchese')}}" method="post" >
                                @csrf
                                <div class="text-start"> 
                                    <h4> Personal Information </h4>
                                </div>
                                @if ($errors->any())
                                    <div class="alert alert-danger text-left">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li><i class="fa fa-times"></i> {{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @if(session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session()->get('message') }}
                                    </div>
                                @endif
                                <div class="lead_steps step_1 active">
                                    <div class="row">
                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" name="first_name" id="first_name" value="{{ old('first_name') }}" placeholder="Full Name" autocomplete="off" required="">
                                                <label for="first_name">First Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" name="last_name" id="last_name" value="{{ old('last_name') }}" placeholder="Full Name" autocomplete="off" required="">
                                                <label for="last_name">Last Name</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mb-2"> 
                                            <div class="form-floating">
                                                <input type="number" class="form-control" name="mobile" id="mobile" value="{{ old('mobile') }}" placeholder="Mobile Number" autocomplete="off" required min="6000000000" max="9999999999">
                                                <label for="email">Mobile Number</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" placeholder="Enter email" autocomplete="off" required="">
                                                <label for="email">Email Address</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" value="{{ old('date_of_birth') }}" placeholder="Date Of Birth" value="" autocomplete="off" required="">
                                                <label for="date_of_birth">Date Of Birth</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <select class="form-control" name="gender" id="gender" required="">
                                                    <option value="">  Select Gender</option>
                                                    <option value="M"> Male </option>
                                                    <option value="F"> Female </option>
                                                    <option value="O"> Other </option> 
                                                </select>
                                                <label for="gender">Gender</label>
                                            </div>
                                        </div>
                                        
                                        <div class="text-start"> <h4> Billing Information</h4> </div>
                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" autocomplete="off" placeholder="Select Address" value="" required="">
                                                <label for="address" >Address</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <select class="form-control" name="state" id="state" onChange="getCitiesByStateId(this);" required>
                                                    <option value="">  Select your state</option>
                                                    @foreach(getStates() as $value)
                                                        <option value="{{ $value->Id }}"> {{ $value->name }} </option>
                                                    @endforeach
                                                </select>
                                                <label for="state" >State</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <select class="form-control" name="city" id="city" required="">
                                                    <option value="">  Select City</option>
                                                </select>
                                                <label for="city">City</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mb-2">
                                            <div class="form-floating">
                                                <input type="number" class="form-control" name="pincode" id="pincode" value="{{ old('pincode') }}" placeholder="Enter Pincode" autocomplete="off" required="">
                                                <label for="pincode">Pincode</label>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group disclaimer">
                                                <p style="margin:0"><input type="checkbox" class="" checked> I agree to receive updates on <i class="fab fa-whatsapp" style="color: green;"></i> whatsapp. 
                                                </p>
                                                <p><input type="checkbox" class="" checked> I agree to <a target="_blank" href="/privacy-policy" >Privacy Policy</a> & overriding DNC/NDNC request for Call/SMS. 
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">

                                        </div>
                                        <div class="col-md-6">
                                            <button type="submit" class="thm-btn bg-thm-color-three thm-color-three-shadow btn-rectangle"> GET OTP <i class="fal fa-chevron-right ml-2"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="lead_steps step_2">
                                    <h3 class="td_mb_20 td_fs_24 td_semibold">We’ve sent you an OTP</h3>
                                    <p class="td_fs_14 m-0">On your phone number <a href="javascript:void(0)" class="backstep">+91 <span class="submitted_lead_mobile_no"></span> <i class="fa fa-edit" ></i> </a></p>
                                    <div id="otp_target"></div>
                                    <span id="otp_target-error" class="otp_error" style="display:none">Please Enter valid OTP</span>
                                    <div class="otp-content">
                                        <p class="message"> Did not receive OTP?
                                            <span class="countdown_label"> Resend in <span class="countdown" >59</span> Sec </span>
                                            <a class="resendOtp display-none" href="javascript:void(0)"> Resend OTP </a>
                                        </p>
                                    </div>
                                    <p class="td_fs_14 td_mb_20 mt-3">By entering the OTP and clicking continue I confirm that I have read, understood and agree with the <a href="{{ url('/term-condition') }}" >Terms and Conditions</a> and <a href="{{ url('/privacy-policy') }}" >Privacy Policy</a>.</p>
                                    <div class="row align-items-center td_row_reverse_lg td_gap_y_20">
                                        <div class="col-lg-6 text-center-lg">
                                        
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-one__control form-one__control--full">
                                                <button type="submit" class="form-submit-btn disabled thm-btn bg-thm-color-two thm-color-two-shadow btn-rectangle" disabled>
                                                    <span>PAY NOW</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" class="formFieldOtpResponse" >
                                <input type="hidden" class="lead_id" name="lead_id"> 
                                @if(isset($contentMain->course_id))
                                <input type="hidden" name="course_id" value="{{$contentMain->course_id}}">
                                @endif
                                <input type="hidden" name="utm_campaign" value="{{ getUtmCampaign(isset($contentMain->utm_campaign)?$contentMain->utm_campaign:null) }}">
                                <input type="hidden" name="utm_source" value="{{ getUtmSource(isset($contentMain->utm_source)?$contentMain->utm_source:null) }}">
                                <input type="hidden" name ="lead_type" value="{{ getCommunicationMedium(isset($contentMain->lead_type)?$contentMain->lead_type:null) }}" >
                                <input type="hidden" name ="store_area" value="{{ isset($contentMain->store_area)?$contentMain->store_area:'1' }}" >
                                <input type="hidden" name ="utm_term" value="{{ (isset($_GET['utm_term']))?$_GET['utm_term']:'' }}" >  
                                <input type="hidden" name ="utm_device" value="{{ (isset($_GET['utm_device']))?$_GET['utm_device']:'' }}" >  
                                <input type="hidden" name ="utm_adgroup" value="{{(isset($_GET['utm_adgroup']))?$_GET['utm_adgroup']:''}}" >  
                                <input type="hidden" name ="utm_content" value="{{(isset($_GET['utm_content']))?$_GET['utm_content']:''}}" > 
                                <input type="hidden" name ="utm_creative" value="{{(isset($_GET['utm_creative']))?$_GET['utm_creative']:''}}" > 
                                <input type="hidden" name ="utm_adset" value="{{(isset($_GET['utm_adset']))?$_GET['utm_adset']:''}}" >
                                <input type="hidden" name ="ref_code" value="{{ (isset($_GET['ref']))?$_GET['ref']:'' }}" >  
                                <input type="hidden" name ="source_url" value="{{ url()->current() }}" >
                                <input type="hidden" name="discount" id="discount" value="14000">
                                <input type="hidden" name="amount" id="discount" value="{{ $amount -  14000  }}">
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?get_theme_setting('enable_otp'):$contentMain->enable_otp }}
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="{{ url('assets/frontend/js/plugins/jquery-3.6.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/slick.min.js') }}"></script>
    <script src="https://www.icacourse.in/assets/frontend/js/plugins/jquery.magnific-popup.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.validate.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/ad-script.js') }}"></script>
    <script type="text/javascript" >
        jQuery('.courses-bar').on('click',function(){
            let id = jQuery(this).parent().attr("id");
            console.log(id);
            
            jQuery('.course-details').removeClass('active');
            jQuery('.'+id).addClass('active');
        })
    </script>
</body>
</html>