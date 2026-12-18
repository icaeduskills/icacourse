<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounting and Taxation Courses Online | ICA Edu Skills' }}
    </title>
    <meta name="description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support.' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta name="author" content="ICA Course">
    <meta property="og:locale" content="en_IN" />
    <meta name="p:domain_verify" content="2757c24fbba370f3d146a24c9c17d66a" />
    <meta name="google-site-verification" content="37KdQ39QcywGtqdFHMds0Q9LCbypRJICjnGKONQbLqU" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="Accounting and Taxation Courses Online | ICA Edu Skills">
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="Institute of Digital & Content Marketing" />
    <meta property="og:type" content="website" />
    <meta property="og:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'Accounting and Taxation Courses Online | ICA Edu Skills' }}" />
    <meta property="og:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@IDCM_dmtraining" />
    <meta name="twitter:title"
        content="{{ isset($contentMain->title) ? $contentMain->title : 'Accounting and Taxation Courses Online | ICA Edu Skills' }}" />
    <meta name="twitter:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support. 100% Placement Support.' }}" />
    <meta name="twitter:creator" content="@IDCM_dmtraining" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="2 minute" />

    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-NDKPWTPM');</script>
    <!-- End Google Tag Manager -->
    <!-- Fonts and Styles -->

    <link rel="icon" href="https://www.icacourse.in/wp-admin/images/favicon/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link href='https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css?ver=6.8.2'
        rel='stylesheet' />
    <link href="{{ url('assets/frontend/css/plugins/slick.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/magnific-popup.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/plugins/animate.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/flaticon/flaticon.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/fonts/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/css/ad-page.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/vgu-course/css/custom.css') }}" rel="stylesheet">

    @yield('style')
    @if(isset($contentMain->schema) && $contentMain->schema != "null")
        {!! $contentMain->schema !!}
    @else
        {!! get_theme_setting('schema') !!}
    @endif

    <script>
        let popUp = 1
    </script>
    <style>

    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NDKPWTPM" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="page-wrapper">


        <header class="header header-3" style="background:#fff">
            <div class="topbar bg-thm-color-two">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 xs-display-none">
                            <ul class="right-side">
                                <li>
                                    <a href="tel:{{ get_theme_setting('mobile') }}">
                                        <i class="fal fa-phone"></i>
                                        Call : {{ get_theme_setting('mobile') }}
                                    </a>
                                </li>
                                <li>
                                    <a href="mailto:{{ get_theme_setting('email') }}">
                                        <i class="fal fa-envelope"></i>
                                        {{ get_theme_setting('email') }}
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-lg-5 xs-display-none">
                            <div class="left-side">
                            </div>
                        </div>
                        <div class="col-lg-3 xs-display-none">
                            <ul class="right-side">
                                <li style="margin-right: 20px;">
                                    <a target="_blank" href="https://www.facebook.com/onlinevertical">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li style="margin-right: 20px;">
                                    <a target="_blank"
                                        href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li style="margin-right: 20px;">
                                    <a target="_blank" href="https://www.instagram.com/icaeduskills_onlinecourse/">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                </li>
                                <li style="margin-right: 20px;">
                                    <a target="_blank"
                                        href="https://www.linkedin.com/showcase/ica-edu-skills-online-course/">
                                        <i class="fab fa-linkedin"></i>
                                    </a>
                                </li>
                                <li style="margin-right: 20px;">
                                    <a target="_blank" href="">
                                        <i class="fab fa-youtube"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <!-- inner -->
                <div class="nav_warp">
                    <nav>
                        <!-- logo start -->
                        <div class="logo">
                            <a href="{{ url('/') }}">
                                <img src="{{ url('/assets/frontend/degree-course/images/logo.webp') }}" alt="logo">
                            </a>
                        </div>
                        <!-- logo end -->
                        <div class="course-header-menu menu-item menu-item-has-children">
                            @if(check_device("mobile") || check_device("tablet"))
                                <a href="javascript:void(0)" class="thm-btn-border bg-white btn-rectangle">
                            @else
                                    <a href="{{ route('page-view', 'courses') }}"
                                        class="thm-btn-border bg-white btn-rectangle">
                                @endif
                                    <span class="icon-list"><i class="fal fa-list"></i></span> Courses</a>
                                <ul class="sub-menu desktop-menu">
                                    @foreach($courseTypes as $courseType)
                                        <li data-id="category-accounting-courses">
                                            <a target="_blank"
                                                href="{{ route('category', $courseType->slug) }}">{{ $courseType->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                        </div>
                        <!-- Navigation Start -->
                        <div class="menu-header-menu-container">
                            <ul id="accordion" class="main-menu">
                                @foreach($primaryMenu as $key => $menuItem)
                                    <li class="menu-item"><a target="_blank"
                                            href="{{ url($menuItem['url']) }}">{{ $menuItem['name'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <!-- Navigation Ens -->
                        <!-- Head Actions -->
                        <div class="head_actions">
                            <!-- Search -->
                            <a href="{{ url('/cart') }}" class="product-bag-icon desktop-cart">
                                <i class="fal fa-shopping-bag"></i>
                                <span class="header_cart-items">
                                    {{ count($cartItems) }}
                                </span>
                            </a>
                        </div>
                        <!-- Head Actions -->
                    </nav>
                </div>
                <!-- inner -->
            </div>
            <div class="nav_sec" style="padding-top: 0;"> </div>
            <!-- Search Start -->
            <div class="search-form-wrapper">
                <div class="close-search-trigger close_trigger">
                    <span></span>
                    <span></span>
                </div>
                <form class="search-form">
                    <input type="text" placeholder="Search..." value="" required="">
                    <button type="submit" class="search-btn">
                        <i class="fal fa-search m-0"></i>
                    </button>
                </form>
            </div>
            <!-- Search End -->
        </header>


        <section class="mba-landing-banner">
            <img src="/assets/frontend/digital-marketing-course-v3/images/banner-right-img.svg" alt=""
                class="mba-landing-banner-right-img">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="banner-content">
                            <h1><span>MBA Elective Digital Finance & Accounting Analytics</span></h1>
                            <h2>India's Most Job Ready MBA</h2>
                            <p class="text-white banner-text">Not just a degree, a career launch pad. Built on the Skill
                                + Internship + Degree model, this MBA trains you on 10+ real-world finance tools and
                                places you in a 1-year paid internship so you graduate job-ready from Day 1.</p>

                            <ul class="mba-landing-banner-list">
                                <li>Train on TallyPrime, SAP, Xero, QuickBooks & more</li>
                                <li>1 Year Classroom Training + 1 Year Internship with Stipend</li>
                                <li>MBA Degree from VGU (NAAC A+ | UGC & AICTE Approved)</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow"
                            id="banner-form">
                            <span class="hero-badge">Start earning while you learn</span>
                            <h4>Admission started</h4>
                            <form id="leadCaptureForm" class="" action="{{ route('ad-page-capture-lead')}}"
                                method="post">
                                @csrf
                                @include('common.leadCaptureFormField')
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="about-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <img src="assets/frontend/vgu-course/images/about-img-vgu.png" alt="" class="img-fluid">
                    </div>
                    <div class="col-lg-7">
                        <div class="content-bar">
                            <h2>ABOUT US</h2>
                            <p>ICA Edu Skills is India's No. 1 pioneer in job-oriented finance and accounting education,
                                with 27+ years of trust, 30+ placement offices, 70,000+ registered employers, and a
                                presence across 100+ cities.</p>
                            <p>In partnership with Vivekananda Global University (VGU), Jaipur, a NAAC A+ Accredited,
                                UGC-approved, AICTE-approved university with 14 years of academic excellence. ICA brings
                                you an MBA that reduces the gap between classroom learning and corporate reality.</p>
                            <p>While 67% of India's unemployed youth are graduates, this program is designed to ensure
                                you are not among them. The finance and accounting sector employs 1.4 million
                                professionals in India, is expanding at 10–13% annually, and has over 1.56 crore
                                GST-registered taxpayers creating continuous demand for skilled talent.</p>
                            <p>This MBA is designed specifically for working professionals seeking career growth,
                                freshers wanting to become job-ready, and anyone aspiring to build a career in global
                                finance and accounting.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <div class="sbsc-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card">

                            <!-- Title -->
                            <div class="title">
                                <span class="word-smart">Smart </span><span class="word-bano">Bano </span><span
                                    class="word-sahi">Sahi
                                </span><span class="word-chuno">Chuno</span>
                            </div>
                            <div class="subtitle">Comparison Sheet</div>

                            <!-- Table -->
                            <table class="table-wrap">
                                <thead>
                                    <tr>
                                        <th class="th-feature"></th>
                                        <th class="th-vgu">VGU<br>University</th>
                                        <th class="th-others">Others<br>University</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="td-feature">How Many Tech Tools Covered</td>
                                        <td><span class="val-green">10</span></td>
                                        <td><span class="val-red">1-2</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">Reallives Simulation<br>(GST, ITR, Accounts etc.)</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-question">?</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">Industry Experienced Faculty Members</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-cross">✖</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">Content Updated Every Year</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-cross">✖</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">Paid Internship</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-cross">✖</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">PAN India Placement Support</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-cross">✖</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">International Tools</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-cross">✖</span></td>
                                    </tr>
                                    <tr>
                                        <td class="td-feature">AI Enabled</td>
                                        <td><span class="icon icon-check">✔</span></td>
                                        <td><span class="icon icon-question">?</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="section-semester">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5 text-center">
                        <h2 class="section-heading text-dark">
                            1 Year Classroom Training + 1 Year Internship
                        </h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="syllabus-section">
                            <!-- SEM 1 -->
                            <div class="semester">
                                <div class="semester-label">Semester - 1</div>
                                <div class="semester-content">
                                    <div class="semester-header">
                                        <div class="header-left">SYLLABUS</div>
                                        <div class="header-right">SKILLS COVERED</div>
                                    </div>

                                    <div class="row">
                                        <div class="cell left">Managerial Economics</div>
                                        <div class="cell right">Economics</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Managerial Concepts & OB</div>
                                        <div class="cell right">Managerial Concepts</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Business Environment</div>
                                        <div class="cell right">Business Environment</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Legal Aspects</div>
                                        <div class="cell right">Legal</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Accounting (IND AS)</div>
                                        <div class="cell right">IND AS</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Business Communication (AI)</div>
                                        <div class="cell right">AI Enabled</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Business Analytics I</div>
                                        <div class="cell right">Analytics</div>
                                    </div>
                                </div>
                            </div>

                            <!-- SEM 2 -->
                            <div class="semester">
                                <div class="semester-label">Semester - 2</div>
                                <div class="semester-content">
                                    <div class="semester-header">
                                        <div class="header-left">SYLLABUS</div>
                                        <div class="header-right">SKILLS COVERED</div>
                                    </div>

                                    <div class="row">
                                        <div class="cell left">Financial Management</div>
                                        <div class="cell right">Finance</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Marketing Management</div>
                                        <div class="cell right">Management</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">HR Management</div>
                                        <div class="cell right">HRM</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">International Business</div>
                                        <div class="cell right">IB</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Tally</div>
                                        <div class="cell right">TallyPrime</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Direct Tax</div>
                                        <div class="cell right">ITR</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">GST</div>
                                        <div class="cell right">GST</div>
                                    </div>
                                </div>
                            </div>

                            <!-- SEM 3 -->
                            <div class="semester">
                                <div class="semester-label">Semester - 3</div>
                                <div class="semester-content">
                                    <div class="semester-header">
                                        <div class="header-left">SYLLABUS</div>
                                        <div class="header-right">SKILLS COVERED</div>
                                    </div>

                                    <div class="row">
                                        <div class="cell left">Project Management</div>
                                        <div class="cell right">Project</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Entrepreneurship</div>
                                        <div class="cell right">Startup</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Research</div>
                                        <div class="cell right">Research</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Internship I</div>
                                        <div class="cell right">Internship</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">ZOHO</div>
                                        <div class="cell right">ZOHO Books</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Excel</div>
                                        <div class="cell right">Advanced Excel</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">SAP FICO</div>
                                        <div class="cell right">SAP</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">GAAP</div>
                                        <div class="cell right">USA GAAP</div>
                                    </div>
                                </div>
                            </div>

                            <!-- SEM 4 -->
                            <div class="semester">
                                <div class="semester-label">Semester - 4</div>
                                <div class="semester-content">
                                    <div class="semester-header">
                                        <div class="header-left">SYLLABUS</div>
                                        <div class="header-right">SKILLS COVERED</div>
                                    </div>

                                    <div class="row">
                                        <div class="cell left">Internship II</div>
                                        <div class="cell right">Phase 2</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">AI for Finance</div>
                                        <div class="cell right">AI</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Costing & Auditing</div>
                                        <div class="cell right">Accounting</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">QuickBooks</div>
                                        <div class="cell right">QuickBooks</div>
                                    </div>
                                    <div class="row">
                                        <div class="cell left">Xero</div>
                                        <div class="cell right">Xero</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="mba-fintech-wrapper">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6">


                        <div class="card">
                            <!-- Header -->
                            <div class="header">
                                <div class="header-line">
                                    <span class="header-degree">DEGREE</span>
                                    <div class="badge-with">with</div>
                                    <div class="header-year">
                                        <span class="year-num">1 YEAR</span>
                                        <span class="year-label">EXPERIENCE</span>
                                    </div>
                                </div>
                            </div>

                            <!-- MBA Banner -->
                            <div class="mba-banner">
                                <div class="mba-text">MBA</div>
                                <div class="mba-sub">Fintech + AI (Online)</div>
                            </div>

                            <!-- Two columns -->
                            <div class="columns">

                                <!-- Left column -->
                                <div class="col">
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box">
                                        <span class="box-label">PRACTICAL<br>SKILL</span>
                                    </div>
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box">
                                        <span class="box-label">INTERNSHIP</span>
                                    </div>
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box job">
                                        <span class="box-label">JOB</span>
                                    </div>
                                </div>

                                <!-- Right column -->
                                <div class="col">
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box no-style">
                                        <span class="box-label"><span class="no-tag">NO</span>
                                            IRRELEVANT<br>SUBJECTS</span>
                                    </div>
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box no-style">
                                        <span class="box-label"><span class="no-tag">NO</span>
                                            ADDITIONAL<br>STUDY</span>
                                    </div>
                                    <div class="arrow">
                                        <div class="arrow-shaft"></div>
                                        <div class="arrow-head"></div>
                                    </div>
                                    <div class="box no-style">
                                        <span class="box-label"><span class="no-tag">NO</span> TUITION</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




        <section class="faq-section" id="faqs">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <h2 class="faq-title">Frequently Asked Questions</h2>


                        <div class="accordion" id="faqAccordion">
                            <!-- 1 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq11">
                                        What are highlights of the BBA Online Course?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                </h2>
                                <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        The BBA in Finance and Accounting course highlights include a
                                        UGC-recognized degree with practical computer-based training on industry
                                        software. You’ll learn SAP, TallyPrime, and GST, gaining real-world
                                        experience through a 1-year internship with stipend and flexible online
                                        sessions.
                                    </div>
                                </div>
                            </div>

                            <!-- 2 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq12">
                                        What is the criteria for admission in BBA course?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                </h2>
                                <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        To qualify for the BBA in Finance and Accounting course, you must have
                                        completed Class 12 (10+2) in any stream from a recognized board. While
                                        there is no strict age limit, a minimum of 45–50% marks is required.
                                        It’s ideal for students seeking a work-integrated degree.
                                    </div>
                                </div>
                            </div>

                            <!-- 3 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq13">
                                        What is the curriculum of the BBA online course?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                </h2>
                                <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        The curriculum features core management subjects alongside intensive
                                        practical training in SAP S/4 HANA, TallyPrime, and Zoho Books. It
                                        covers GST, Income Tax, and advanced Excel, combined with a one-year of
                                        internship with stipend to ensure hands-on professional experience
                                        before graduation.
                                    </div>
                                </div>
                            </div>

                            <!-- 4 -->
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                        data-bs-target="#faq14">
                                        What are the career opportunities after doing the BBA online course?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                </h2>
                                <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Graduates can pursue high-growth roles like Financial Analyst, Tax
                                        Consultant, and Auditor. The course prepares you for government jobs
                                        (UPSC, Banking) and private sector positions in Investment Banking. With
                                        a 1-year internship with stipend, you enter the market as a day-1 ready
                                        professional.
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-lg-12 text-center mt-5">
                        <a href="#banner-form" class="buy-btn">
                            <i class="fa fa-arrow-right"></i>
                            <span class="text-white">Apply Now</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>






        <div class="section-certifications" id="certifications">
            <div class="container">

                <!-- Heading -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <h2 class="section-heading fw-light text-white">
                            <span>4 INDUSTRY RECOGNISED CERTIFICATIONS WITH BBA</span>
                        </h2>
                    </div>
                </div>

                <!-- Images -->
                <div class="row cert-gallery">

                    <div class="col-lg-3 col-md-6 my-4">
                        <div class="certification-bar">
                            <a href="assets/frontend/vgu-course/images/ica-edu-skills-cia-plus-certificate.jpeg">
                                <img src="assets/frontend/vgu-course/images/ica-edu-skills-cia-plus-certificate.jpeg"
                                    class="cert-img">
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 my-4">
                        <div class="certification-bar">
                            <a href="assets/frontend/vgu-course/images/ms-office-course-certification.jpeg">
                                <img src="assets/frontend/vgu-course/images/ms-office-course-certification.jpeg"
                                    class="cert-img">
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 my-4">
                        <div class="certification-bar">
                            <a href="assets/frontend/vgu-course/images/sap-certificate.jpeg">
                                <img src="assets/frontend/vgu-course/images/sap-certificate.jpeg" class="cert-img">
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 my-4">
                        <div class="certification-bar">
                            <a href="assets/frontend/vgu-course/images/zoho-books-certification.jpeg">
                                <img src="assets/frontend/vgu-course/images/zoho-books-certification.jpeg"
                                    class="cert-img">
                            </a>
                        </div>
                    </div>

                    <!-- Button -->
                    <div class="col-12 text-center">
                        <a href="#banner-form" class="buy-btn mt-4">
                            <i class="fa fa-arrow-right"></i>
                            <span>Apply Now</span>
                        </a>
                    </div>

                </div>
            </div>
        </div>


        <section class="section-partners-wrapper">
            <div class="container">
                <div class="row partnership-container shadow-lg">

                    <div class="col-md-2 partners-title d-flex align-items-center text-block">
                        <ul>
                            <li>Partners</li>
                            <li>Associations</li>
                            <li>Certification</li>
                        </ul>
                    </div>

                    <div class="col-md-10 bg-light-purple-right d-flex justify-content-around align-items-center p-4">
                        <div class="row row-cols-2 row-cols-md-6 g-4 w-100 justify-content-around gy-3">
                            <div class="col-auto">
                                <img src="/assets/frontend/degree-course-v2/images/logo-1.webp"
                                    alt="Placeholder Image 1" class="img-fluid">
                            </div>
                            <div class="col-auto">
                                <img src="/assets/frontend/degree-course-v2/images/logo-2.webp"
                                    alt="Placeholder Image 2" class="img-fluid">
                            </div>
                            <div class="col-auto">
                                <img src="/assets/frontend/degree-course-v2/images/logo-3.webp"
                                    alt="Placeholder Image 3" class="img-fluid">
                            </div>
                            <div class="col-auto">
                                <img src="/assets/frontend/degree-course-v2/images/logo-4.webp"
                                    alt="Placeholder Image 4" class="img-fluid">
                            </div>
                            <div class="col-auto">
                                <img src="/assets/frontend/degree-course-v2/images/logo-5.webp"
                                    alt="Placeholder Image 4" class="img-fluid">
                            </div>
                            <div class="col-auto">
                                <img src="assets/frontend/vgu-course/images/logo-6.png" alt="Placeholder Image 4"
                                    class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </div>
    </section>









    @if(check_device("mobile"))
        <div class="footer-menu">
            <ul>
                <li><a href="{{ route('website') }}"><i class="fas fa-home"></i></a></li>
                <li><a href="{{ route('page-view', 'courses') }}"><i class="fal fa-book"></i></a></li>
                <li><a href="{{ route('page-view', 'cart') }}" class="product-bag-icon">
                        <i class="fal fa-shopping-bag"></i>
                        <span class="header_cart-items">
                            {{ count($cartItems) }}
                        </span>
                    </a>
                </li>
                <!-- <li><a href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}"><i class="fab fa-whatsapp text-green"></i></a></li> -->
                <li><a href="#" class="head_trigger mobile_trigger"><i class="fas fa-bars"></i></a></li>
            </ul>
        </div>
    @endif

    <!-- <div class="whatsapp-bar-fixd-screen d-none d-lg-block">
    <a href="https://api.whatsapp.com/send?phone=9831724858">
        <img src="\assets\frontend\images\whatsapp.webp" alt="">
    </a>
</div>

<div class="call-bar-fixd-screen">
    <a href="tel:{{ get_theme_setting('mobile') }}">
        <i class="fa fa-solid fa-phone"></i>
    </a>
</div> -->


    <footer class="footer bg-thm-color-one style_2 style_3"
        style="background-image:url(/assets/frontend/images/elements/element_18.png);">
        <div class="container">
            <div class="footer_top section-padding">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="ft_widget ft_about xs-text-center">
                            <a href="https://www.icacourse.in/" class="logo">
                                <img src="{{ url('/assets/frontend/images/logo.png') }}" alt="logo" class="image-fit">
                            </a>
                            <ul class="info xs-text-center text-white">
                                <li>
                                    <i class="fal fa-map"></i>
                                    <a target="_blank" href="https://goo.gl/maps/txdRDtPS75qvoB2QA">Unit No.
                                        ECSL1401, EcoCentre Business Park, EM Block, Sector V, Salt Lake, Kolkata,
                                        West Bengal 700091</a>
                                </li>
                                <li>
                                    <i class="fal fa-phone"></i>
                                    <a href="tel:+918100704872">+918100704872</a>
                                </li>
                                <li>
                                    <i class="fal fa-envelope"></i>
                                    <a target="_blank" href="mailto:online@icacourse.in">online@icacourse.in</a>
                                </li>
                            </ul>
                            <ul class="social xs-text-center">
                                <li>
                                    <a target="_blank" href="https://www.facebook.com/onlinevertical">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                </li>
                                <li>
                                    <a target="_blank" href="https://api.whatsapp.com/send?phone=8100704872">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li>
                                    <a target="_blank" href="https://www.instagram.com/icaeduskills_onlinecourse/">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                </li>
                                <li>
                                    <a target="_blank"
                                        href="https://www.linkedin.com/showcase/ica-edu-skills-online-course/">
                                        <i class="fab fa-linkedin"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="ft_widget ft_menu xs-text-center">
                            <h6 class="ft-title">Featured Courses</h6>
                            <ul>
                                <li> <a href="/category/job-assurance-courses"> Job Assured Course </a> </li>
                                <li> <a href="/courses/sap-fico-course-online"> SAP FICO Course </a></li>
                                <li> <a href="/courses/gst-dt-tds-course-online"> GST + DT + TDS Course </a></li>
                                <li> <a href="/courses/ms-office-2019-course-online"> MS Office Course </a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="ft_widget ft_menu xs-text-center">
                            <h6 class="ft-title">Classroom Courses</h6>
                            <ul>
                                <li>
                                    <a href="https://www.icajobguarantee.com/courses/accounting-course-cia"
                                        target="_blank"> Accounting Course (Offline) </a>
                                </li>
                                <li>
                                    <a href="https://www.icajobguarantee.com/courses/sap-fico-course" target="_blank">
                                        Sap Fico Course (Offline) </a>
                                </li>
                                <li>
                                    <a href="https://www.icajobguarantee.com/courses/tallyprime-gst-course"
                                        target="_blank"> Tally Prime Course (Offline) </a>
                                </li>
                                <li>
                                    <a href="https://www.icajobguarantee.com/courses/microsoft-office-course"
                                        target="_blank"> MS Office Course (Offline) </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="ft_widget ft_menu xs-text-center">
                            <h6 class="ft-title">About Us</h6>
                            <ul>
                                <li> <a href="/about-us"> Our Story </a></li>
                                <li> <a href="{{ route('page-view', 'courses') }}"> Courses </a></li>
                                <li> <a href="/blog/"> Blog </a></li>
                                <li> <a href="/shobhit-online/">Shobhit Online </a></li>
                                <li> <a href="/contact-us"> Contact Us </a></li>
                                <li> <a href="/privacy-policy"> Privacy Policy </a> </li>
                                <li> <a href="/terms-conditions"> Terms & Conditions </a> </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer_bottom">
                <p class="mb-0">Copyright © 2025 All Rights Reserved, ICA EDU SKILLS</p>
            </div>
        </div>
    </footer>


    <!-- <div class="custom-social-bar">
            
            <a href="tel:{{ get_theme_setting('mobile') }}" class="social-btn call" title="Call Now">
                <img src="\assets\frontend\images\phone-icon.webp" alt="">
            </a>

            
            <a href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}" target="_blank"
                class="social-btn whatsapp" title="WhatsApp">
                <img src="\assets\frontend\images\whatsapp.webp" alt="">
            </a>

            
            <a href="#lead-generate-popup" class="social-btn brochure open-popup-link">
                <img src="\assets\frontend\images\download-icon.png" alt="">
            </a>
        </div> -->

    <div id="lead-generate-popup" class="white-popup mfp-hide">

        @include('common.leadCaptureForm')

    </div>

    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (isset($contentMain->enable_otp)) ? $contentMain->enable_otp : get_theme_setting('enable_otp') }}
            let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="{{ url('assets/frontend/js/plugins/jquery-3.6.0.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/HichemTab-tech/OTP-designer-jquery@2.0.1/dist/otpdesigner.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/slick.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/imagesloaded.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/isotope.pkgd.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.inview.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.easypiechart.js') }}"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.countdown.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <!-- <script src="{{ url('assets/frontend/js/plugins/wow.min.js') }}"></script> -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.validate.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/vgu-course/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/js/functions.js') }}"></script>
    </div>
</body>

</html>