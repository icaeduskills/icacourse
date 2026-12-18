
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
    <title>CIA Plus + BBA Course Online: Become a Graduate with Job</title>
    <meta name="description" content="Join the 2 Years Classroom + 1 Year Internship program by ICA Edu Skills & Shobhit University. Earn a UGC-recognized degree while mastering SAP, GST, and TallyPrime. The smartest way to launch your career in finance." />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="profile" href="http://gmpg.org/xfn/11" />
    <link rel="icon" href="https://www.icacourse.in/wp-admin/images/favicon/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href='https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css?ver=6.8.2' rel='stylesheet' />
    <link href="{{ url('assets/frontend/css/plugins/slick.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/animate.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/flaticon/flaticon.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/font-awesome.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon/fonts/remixicon.css" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/ad-page.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/degree-course/css/custom.css') }}" rel="stylesheet">

</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NDKPWTPM"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->    
    <div class="aside-overlay trigger-right"></div>

    


    <nav class="navbar bg-white">
        <div class="container">
            <a href="javascript:void(0)">
                <img src="{{ url('/assets/frontend/degree-course/images/logo.webp') }}" alt="logo">
            </a>
            <div class="d-none d-lg-block">
                <a href="#banner-form" class="buy-btn mt-2">
                    <i class="ri-arrow-right-up-line"></i>
                    <span class="text-white">Apply Now</span>
                </a>
            </div>
        </div>
    </nav>


    <div class="banner-bba-degree-course d-flex align-items-center" style="background-image: url('/assets/frontend/degree-course/images/banner-back-img.svg');">
        <!-- <div class="right-logo-bar d-none d-md-block d-lg-block">
            <img src="/assets/frontend/degree-course/images/shobhit-logo.webp" alt="" class="banner-logo">
        </div> -->
        <!-- <div class="right-bar-img">
            <img src="/assets/frontend/degree-course/images/banner-right.webp" alt="" class="banner-logo">
        </div> -->
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-lg-6 text-center text-lg-start">

                    <!-- <img src="/assets/frontend/degree-course/images/shobhit-logo.webp" alt="" class="bg-white py-2 px-4 rounded-3 d-lg-none d-md-none d-block mb-3 w-100"> -->

                    <div class="row align-items-center">
                        <div class="col-lg-5 col-5">
                            <img src="/assets/frontend/degree-course/images/cia-plus-text-banner.webp" alt="">
                        </div>
                        <div class="col-lg-2 col-2">
                            <img src="/assets/frontend/degree-course/images/plus-img.svg" alt="">
                        </div>
                        <div class="col-lg-5 col-5">
                            <img src="/assets/frontend/degree-course/images/bba-text-banner.webp" alt="">
                        </div>
                    </div>
                    
                    <h1 class="mt-3 text-center text-lg-start">Get More Than a Degree: <br>A <span>ВВA</span> Powered by Experience and Success</h1>
                    <p class="text-white ">Join the <span class="fw-bold text-warning">2 Years Classroom + 1 Year Internship</span> program by ICA Edu Skills & Shobhit University. Earn a UGC-recognized degree while mastering SAP, GST, and TallyPrime. The smartest way to launch your career in finance.</p>
                    <h4>Unlock Your Potential. Design Your Destiny</h4>
                    <!-- <ul class="banner-point">
                        <li>SKILL</li>
                        <li>INTERN</li>
                        <li>JOB</li>
                        <li>DEGREE</li>
                    </ul> -->

                    <!-- <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply For Admission</span>
                    </a> -->
                </div>
                <div class="col-lg-5">
                    <div class="my-4">
                        <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow" id="banner-form">
                            <h5 class="fw-bold mb-4">Become A Complete Professional</h5>
                            <form id="leadCaptureForm" class="" action="{{ route('ad-page-capture-lead')}}" method="post" >
                                @csrf
                                @include('common.leadCaptureFormField')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-benefit">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 my-4">
                    <img src="/assets/frontend/degree-course/images/pc-use.webp" alt="" class="img-fluid rounded-4">
                </div>
                <div class="col-lg-6 my-4 text-center">
                    <h2>DUAL BENEFIT</h2>


                    <div class="benefit-wrapper">
                        <table class="benefit-table">
                            <tr>
                                <td class="benefit-footer text-center">
                                    <img src="/assets/frontend/degree-course/images/cia-plus-text-white.webp" alt="" style="width: 115px;">
                                </td>

                                <td class="benefit-plus-col">
                                    <div class="benefit-plus">+</div>
                                </td>

                                <td class="benefit-footer">
                                    <img src="/assets/frontend/degree-course/images/bba-text-white.webp" alt="" style="width: 115px;">
                                </td>
                            </tr>
                            <tr>
                                <td class="benefit-header text-center fw-bold">JOB</td>
                                <td class="benefit-plus-col">
                                </td>
                                <td class="benefit-header text-center fw-bold">DEGREE</td>
                            </tr>
                            <tr>
                                <td class="text-center">PRACTICAL SKILL</td>
                                <td class="benefit-plus-col"></td>
                                <td class="text-center">NO IRRELEVANT SUBJECTS</td>
                            </tr>
                            <tr>
                                <td class="text-center">INTERNSHIP</td>
                                <td class="benefit-plus-col"></td>
                                <td>NO ADDITIONAL STUDY</td>
                            </tr>
                            <tr>
                                <td class="text-center">JOB</td>
                                <td class="benefit-plus-col"></td>
                                <td>NO TUITION</td>
                            </tr>                            
                        </table>
                    </div>
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <section class="section-smart">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 my-6">
                <h2>Smart Bano Sahi Chuno</h2>
                <h4>Comparison Sheet</h4>
                
                <div class="comparison-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th style="border-right: transparent;"></th>
                                <th class="text-center" style="border-right: transparent; border-left: transparent;">Shobhit University</th>
                                <th class="text-center" style="border-left: transparent;">Others University</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="border-right: transparent;">Computer Usage</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;">90%</td>
                                <td style="border-left: transparent;">10%</td>
                            </tr>
                            <tr>
                                <td style="border-right: transparent;">Content Updated Every Year</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question">?</td>
                            </tr>
                            <tr>
                                <td style="border-right: transparent;">Industry Experienced Faculty Members</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question text-danger">x</td>
                            </tr>
                            <tr>
                                <td style="border-right: transparent;">Simulation for Practice</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question text-danger">x</td>
                            </tr>
                            <tr>
                                <td style="border-right: transparent;">1 Year Paid Internship</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question text-danger">x</td>
                            </tr>
                            <tr>
                                <td style="border-right: transparent;">PAN India Placement Support</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question text-danger">x</td>
                            </tr>
                            <!-- <tr>
                                <td style="border-right: transparent;">Tuition Fees</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question">?</td>
                            </tr> -->
                            <tr>
                                <td style="border-right: transparent;">AI Integration</td>
                                <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                <td style="border-left: transparent;" class="question text-danger">x</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-lg-6">
                <img src="/assets/frontend/degree-course/images/sheet-img.webp" alt="" class="img-fluid rounded-4">
            </div>
        </div>
    </div>
    </section>

    <div class="section-syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2>Skills Covered in Syllabus</h2>
                </div>
                <div class="col-lg-12">
                    <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item mx-2" role="presentation">
                            <button class="nav-link my-2 active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Certificate</button>
                        </li>
                        <li class="nav-item mx-2" role="presentation">
                            <button class="nav-link my-2" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Diploma</button>
                        </li>
                        <li class="nav-item mx-2" role="presentation">
                            <button class="nav-link my-2" id="pills-contact-tab" data-bs-toggle="pill" data-bs-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Degree</button>
                        </li>
                    </ul>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane bg-white p-5 rounded-4 fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                            <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item mx-2" role="presentation">
                                    <button class="nav-link my-2 active" id="pills-sem-1-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-1" type="button" role="tab" aria-controls="pills-sem-1" aria-selected="true">Sem-1</button>
                                </li>
                                <li class="nav-item mx-2" role="presentation">
                                    <button class="nav-link my-2" id="pills-sem-2-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-2" type="button" role="tab" aria-controls="pills-sem-2" aria-selected="false">Sem-2</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-sem-1" role="tabpanel" aria-labelledby="pills-sem-1-tab" tabindex="0">
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            TallyPrime
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            G Suite
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            Office 365
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            Division Accounting
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            Finance
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-sem-2" role="tabpanel" aria-labelledby="pills-sem-2-tab" tabindex="0">
                                    
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            TDS
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            GST GOODS AND SERVICES TAX
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            ITR INCOME TAX RETURN
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            BALANCE SHEET
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            ADVANCE EXCEL
                                        </div>
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            AI
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane bg-white p-5 rounded-4 fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                            <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link my-2 mx-2 active" id="pills-sem-3-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-3" type="button" role="tab" aria-controls="pills-sem-3" aria-selected="true">Sem-3</button>
                                </li>
                                <li class="nav-item mx-2" role="presentation">
                                    <button class="nav-link my-2" id="pills-sem-4-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-4" type="button" role="tab" aria-controls="pills-sem-4" aria-selected="false">Sem-4</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-sem-3" role="tabpanel" aria-labelledby="pills-sem-3-tab" tabindex="0">
                                    
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            Power BI
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            ZOHO
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            SAP S/4 HANA
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            Data Analytics
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            eXtensible Business Reporting Language
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="pills-sem-4" role="tabpanel" aria-labelledby="pills-sem-4-tab" tabindex="0">
                                    
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            COST ACCOUNTING
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            FINANCE
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            BUSNISS LAW
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            MANAGEMENT
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane bg-white p-5 rounded-4 fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
                            

                            <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link my-2 mx-2 active" id="pills-sem-5-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-5" type="button" role="tab" aria-controls="pills-sem-5" aria-selected="true">Sem-5</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link my-2 mx-2" id="pills-sem-6-tab" data-bs-toggle="pill" data-bs-target="#pills-sem-6" type="button" role="tab" aria-controls="pills-sem-6" aria-selected="false">Sem-6</button>
                                </li>
                            </ul>
                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-sem-5" role="tabpanel" aria-labelledby="pills-sem-5-tab" tabindex="0">
                                    
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            INTERNSHIP
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            BY
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            CA
                                        </div>
                                    </div>

                                </div>
                                <div class="tab-pane fade" id="pills-sem-6" role="tabpanel" aria-labelledby="pills-sem-6-tab" tabindex="0">
                                    <div class="tools-wrap">
                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            INTERNSHIP
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            BY
                                        </div>

                                        <div class="tool-pill">
                                            <span class="tool-icon">✓</span>
                                            CA
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-career">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 my-4">
                    <h2 class="text-center">Career Options</h2>
                    <div class="bg-white p-4 rounded-4">
                        <ul class="career-list">
                            <li>Accounts Receivable Manager</li>
                            <li>Accounts Payable Manager</li>
                            <li>Banking Operation Executive</li>
                            <li>Financial Planner</li>
                            <li>Accounts Manager</li>
                            <li>Accounts Executive</li>
                            <li>Internal Auditor</li>
                            <li>Sr. Manager - Accounts</li>
                            <li>Entrepreneurship</li>
                            <li>Audit Assistant</li>
                        </ul>
                    </div>
                    <div class="text-center">
                        <a href="#banner-form" class="buy-btn mt-5">
                            <i class="ri-arrow-right-up-line"></i>
                            <span class="text-white">Enquire Now</span>
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 my-4">
                    <div class="text-center">
                        <h2 class="fw-light mb-3"><span class="fw-bold">India's 1st</span> Practical Learning Platforms</h2>
                        <img src="/assets/frontend/degree-course/images/ai-img-soft.svg" alt="" class="img-fluid rounded-4">
                    </div>
                    <div class="text-center">
                        <a href="#banner-form" class="buy-btn mt-5">
                            <i class="ri-arrow-right-up-line"></i>
                            <span class="text-white">Apply Now</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>    

    <div class="section-internship">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="row justify-content-center align-items-center mb-5">
                        <div class="col-lg-5 text-center">
                            <h3 class="fs-4 fw-light my-1 text-white"><span class="fw-bold">INDUSTRY PRACTICES</h3>
                        </div>
                        <div class="col-lg-2 text-center ">
                            <img src="/assets/frontend/degree-course/images/plus-img.svg" alt="" class="my-1" style="width: 43px;">
                        </div>
                        <div class="col-lg-5 text-center">
                            <h3 class="fs-4 fw-light my-1 text-white"><span class="fw-bold">STIPEND ALSO</h3>
                        </div>
                    </div>
                    <img src="/assets/frontend/degree-course/images/internship-certificate.webp" alt="" class="img-fluid rounded-4 mb-5">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="section-certifications">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-6 text-center">
                    <h2 class="fs-1 section-heading fw-light">4 INDUSTRY <span class="fw-bold">RECOGNISED CERTIFICATIONS WITH BВА</span></h3>
                </div>  
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <img src="/assets/frontend/degree-course/images/cia-plus-certificate.webp" alt="" class="img-fluid cert-img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <img src="/assets/frontend/degree-course/images/zoho-books-certification.webp" alt="" class="img-fluid cert-img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <img src="/assets/frontend/degree-course/images/sap-certificate.png" alt="" class="img-fluid cert-img">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <img src="/assets/frontend/degree-course/images/bitmap-img.webp" alt="" class="img-fluid cert-img">
                    </div>
                </div>
                <div class="col-12 text-center">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="section-awards">
        <div class="container gallery-container py-5">
            <h1 class="text-center header-title mb-5">
                Awards <span class="highlight">&</span> Recognitions
            </h1>
            <div class="row g-4 popup-gallery">
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course/images/3-asia education.webp" title="Outstanding Achievement Award">
                            <img src="/assets/frontend/degree-course/images/3-asia education.webp" alt="Award 1 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course/images/2-indian-education-excellence-2018.webp" title="Best Innovator of the Year">
                            <img src="/assets/frontend/degree-course/images/2-indian-education-excellence-2018.webp" alt="Award 2 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course/images/2-assocham-national-leadership-excellence-2018.webp" title="Excellence in Service">
                            <img src="/assets/frontend/degree-course/images/2-assocham-national-leadership-excellence-2018.webp" alt="Award 3 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" title="Top Performer 2025">
                            <img src="/assets/frontend/degree-course/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" alt="Award 4 Thumbnail">
                        </a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="https://www.icajobguarantee.com/awards-recognitions" class="buy-btn mt-5 me-lg-2" target="_blank">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">See All Awards</span>
                    </a>
                </div>
            </div>
        </div>
    </div>   

    <div class="section">
        <div class="container">
            <div class="row partnership-container shadow-lg">
                
                <div class="col-md-3 bg-dark-blue text-white d-flex align-items-center text-block">
                    <ul class="list-unstyled ms-4">
                        <li><strong class="fw-bold">• Partners</strong></li>
                        <li><strong class="fw-bold">• Associations</strong></li>
                        <li><strong class="fw-bold">• Certification</strong></li>
                    </ul>
                </div>

                <div class="col-md-9 bg-light-purple d-flex justify-content-around align-items-center p-4">
                    <div class="row row-cols-1 row-cols-md-5 g-4 w-100 justify-content-around gy-3">
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course/images/logo-1.webp" alt="Placeholder Image 1" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course/images/logo-2.webp" alt="Placeholder Image 2" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course/images/logo-3.webp" alt="Placeholder Image 3" class="img-fluid">
                        </div>                        
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course/images/logo-5.webp" alt="Placeholder Image 4" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course/images/logo-4.webp" alt="Placeholder Image 4" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="section-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>About Us</h2>
                        <p class="text-white mb-3">ICA Edu Skills, recognised globally as India’s leading career-focused training institute, is proud to announce a landmark strategic alliance as the official skilling partner for Shobhit University, a prestigious NAAC ‘A’ accredited institution. This collaboration marks a significant turning point in higher education, designed to bridge the widening gap between traditional academic degrees and the practical demands of the corporate world.</p>
                        <p class="text-white">Together, we are launching a revolutionary BBA in Finance & Accounting that is seamlessly integrated with ICA’s flagship CIA+ (Certified Industrial Accountant) program. This initiative is more than just a curriculum update; it is a fundamental shift toward "Work-Integrated Learning." By combining the academic rigour of Shobhit University with the hands-on, industry-relevant training of ICA, we are empowering students to master critical tools like SAP, GST, and TallyPrime while earning their degree. Our shared vision is to dismantle the barrier between education and employment, ensuring that every graduate is not just a degree holder but a skilled professional ready to shape the future of finance.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <h5 class="text-white mb-0">Copyright © 2025 All Rights Reserved, ICA EDU SKILLS</h5>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?get_theme_setting('enable_otp'):$contentMain->enable_otp }}
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="{{ url('assets/frontend/js/plugins/jquery-3.6.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/slick.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.validate.min.js') }}"></script>
    <script src="https://www.icacourse.in/assets/frontend/js/plugins/jquery.magnific-popup.min.js"></script>
    <script src="{{ url('assets/frontend/degree-course/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/js/ad-script.js') }}"></script>
</body>
</html>