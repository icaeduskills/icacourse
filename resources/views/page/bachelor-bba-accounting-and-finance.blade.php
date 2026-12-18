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
    <link href="{{ url('assets/frontend/degree-course/css/custom.css') }}" rel="stylesheet">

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


        <section class="hero-slider" id="home">

            <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow" id="banner-form">
                <span class="hero-badge">Start earning while you learn</span>
                <h4>Admission started</h4>
                <form id="leadCaptureForm" class="" action="{{ route('ad-page-capture-lead')}}" method="post">
                    @csrf
                    @include('common.leadCaptureFormField')
                </form>
            </div>
            <div class="owl-carousel hero-carousel">
                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">

                    <div class="container h-100">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <h1 class="banner-heading-text">BBA in Finance and Accounting</h1>
                                <div class="bba-banner-slide-1">
                                    <img src="/assets/frontend/degree-course/images/banner-top-obj.webp"
                                        class="img-fluid position-relative">
                                    <!-- <div class="process-wrapper">
                                        <div class="process-card">
                                            <div class="process-inner">
                                                <h2 class="process-title">SKILL</h2>
                                                <div class="process-icon">⚙️</div>
                                            </div>
                                        </div>
                                        <div class="connector"></div>
                                        <div class="process-card">
                                            <div class="process-inner">
                                                <h2 class="process-title">INTERN</h2>
                                                <div class="process-icon">👨‍💼</div>
                                            </div>
                                        </div>
                                        <div class="connector"></div>
                                        <div class="process-card">
                                            <div class="process-inner">
                                                <h2 class="process-title">DEGREE</h2>
                                                <div class="process-icon">🎓</div>
                                            </div>
                                        </div>
                                        <div class="connector"></div>
                                        <div class="process-card">
                                            <div class="process-inner">
                                                <h3 class="process-title small-top">Making</h3>
                                                <h2 class="process-title job">JOB</h2>
                                                <h3 class="process-title ready">Ready</h3>
                                                <div class="process-icon">💼</div>
                                            </div>
                                        </div>
                                    </div> -->
                                    <h2 class="mt-4">One year paid internship</h2>
                                    <h3 class="sub-head-line-paid-internship">Apply for an internship after 6 months of
                                        coursework, work with top companies, build your portfolio and earn while you
                                        learn. (*T&C Apply)</h3>

                                    <div class="banner-btn-bba mt-5">
                                        <a href="#banner-form" class="grow-skew-forward-btn">Start Learning Today</a>
                                        <a href="#pricing-wrapper" class="grow-skew-forward-btn">Secure Your Seat</a>
                                    </div>





                                </div>
                            </div>
                            <div class="col-lg-5 d-lg-none d-block">
                                <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow d-none d-lg-block"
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
                </div>


                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <div class="d-none d-lg-block">
                                    <img src="/assets/frontend/degree-course/images/2nd-slide-img.webp" alt=""
                                        class="img-fluid position-relative">
                                </div>
                                <div class="d-block d-lg-none">
                                    <img src="/assets/frontend/degree-course/images/who-will-be-img.webp" alt=""
                                        class="img-fluid position-relative who-will-be-img">
                                    <img src="/assets/frontend/degree-course/images/sonu-worried-img.webp" alt=""
                                        class="img-fluid position-relative sonu-worried-img">
                                    <img src="/assets/frontend/degree-course/images/experience-img.webp" alt=""
                                        class="img-fluid position-relative job-icon">
                                </div>

                                <!-- <div class="bba-banner-slide-2">
                                        <div class="bba2-wrap">
                                            <div class="bba2-top">
                                                <div class="bba2-dashed-line"></div>
                                                <div class="bba2-dot-left"></div>
                                                <div class="bba2-dot-right"></div>
                                                <div class="bba2-candidate bba2-sonu">
                                                    <div class="bba2-avatar-wrap">
                                                        <img class="bba2-avatar"
                                                            src="/assets/frontend/degree-course/images/sonu.webp" alt="Sonu">
                                                    </div>
                                                    <span class="bba2-name-badge bba2-badge-red">Sonu</span>
                                                    <p class="bba2-marks">90% Marks</p>
                                                    <div class="bba2-stat-row">
                                                        <span class="bba2-stat-icon bba2-si-red">&#127891;</span>
                                                        <span>Fresher</span>
                                                    </div>
                                                    <div class="bba2-stat-row">
                                                        <span class="bba2-stat-icon bba2-si-gray">&#128100;</span>
                                                        <span>No Experience</span>
                                                    </div>
                                                </div>
                                                <div class="bba2-center">
                                                    <span class="bba2-who-label">WHO WILL BE</span>
                                                    <span class="bba2-hired-text">HIRED?</span>
                                                    <div class="bba2-search-icon">
                                                        <span class="bba2-people-icon">&#128101;</span>
                                                        <span class="bba2-magnify">&#128269;</span>
                                                    </div>
                                                </div>
                                                <div class="bba2-candidate bba2-monu">
                                                    <div class="bba2-avatar-wrap">
                                                        <img class="bba2-avatar"
                                                            src="/assets/frontend/degree-course/images/monu.webp" alt="Monu">
                                                        <span class="bba2-tick">&#10003;</span>
                                                    </div>
                                                    <span class="bba2-name-badge bba2-badge-green">Monu</span>
                                                    <p class="bba2-marks">50% Marks</p>
                                                    <div class="bba2-stat-row">
                                                        <span class="bba2-stat-icon bba2-si-green">&#128188;</span>
                                                        <span>Two Years<br>Experience</span>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="bba2-bottom">
                                                <div class="bba2-worried-person">
                                                    <span class="bba2-question-mark">&#10067;</span>
                                                </div>
                                                <div class="bba2-worried-text">
                                                    <p class="bba2-worried-name">Sonu Worried &amp; Asked,</p>
                                                    <p class="bba2-worried-quote">"Where can I<br>get Experience?"</p>
                                                </div>
                                                <div class="bba2-arrow-section">
                                                    <span class="bba2-briefcase">&#128188;</span>
                                                    <span class="bba2-arrow">&#9654;</span>
                                                </div>
                                                <div class="bba2-intern-box">
                                                    <span class="bba2-intern-line1">INTERNSHIP</span>
                                                    <span class="bba2-intern-eq">=</span>
                                                    <span class="bba2-intern-line2">EXPERIENCE</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div> -->
                            </div>
                        </div>
                    </div>
                </div>


                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">
                    <div class="container h-100">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <div class="bba-banner-slide-3">
                                    <div class="bba3-card">
                                        <!-- TOP BANNER -->
                                        <div class="bba3-top-banner">
                                            <div class="bba3-banner-deco">
                                                <span class="bba3-d2"></span>
                                                <span class="bba3-d1"></span>
                                            </div>
                                            <span class="bba3-banner-text">Along With MBA</span>
                                            <div class="bba3-banner-deco">
                                                <span class="bba3-d1"></span>
                                                <span class="bba3-d2"></span>
                                            </div>
                                        </div>

                                        <!-- HERO TITLE -->
                                        <div class="bba3-hero">
                                            <div class="bba3-hero-top">
                                                <div class="bba3-num">4</div>
                                                <div class="bba3-title-lines">
                                                    <span class="bba3-title-line1">Industry Recognized</span>
                                                    <span class="bba3-title-line2">Certifications</span>
                                                </div>
                                            </div>

                                            <!-- Star divider -->
                                            <div class="bba3-subtitle-row">
                                                <div class="bba3-star-line">
                                                    <span class="bba3-star">&#9733;</span>
                                                </div>
                                            </div>

                                            <p class="bba3-subtitle">
                                                Gain in-demand skills. Boost your career. Stay ahead.
                                            </p>
                                        </div>

                                        <!-- CERTIFICATIONS GRID -->
                                        <div class="bba3-certs-wrap">
                                            <div class="bba3-certs-grid">

                                                <div class="bba3-cert-item">
                                                    <img src="/assets/frontend/degree-course/images/sap-logo.webp"
                                                        alt="SAP Certification">
                                                </div>

                                                <div class="bba3-cert-item">
                                                    <img src="/assets/frontend/degree-course/images/zoho-books-2.webp"
                                                        alt="ZOHO Certification">
                                                </div>

                                                <div class="bba3-cert-item">
                                                    <img src="/assets/frontend/degree-course/images/bitmap-img.webp"
                                                        alt="Internship by CA">
                                                </div>

                                                <div class="bba3-cert-item">
                                                    <img src="/assets/frontend/degree-course/images/cia-plus-certificate.webp"
                                                        alt="ICA Edu Skills Certificate">
                                                </div>

                                            </div>
                                        </div>

                                        <!-- FEATURE ICONS ROW -->
                                        <!-- <div class="bba3-features-wrap">
                                            <div class="bba3-features-box">

                                                <div class="bba3-feature-item">
                                                    <div class="bba3-feat-icon bba3-feat-icon-1">&#128100;</div>
                                                    <span class="bba3-feat-label">Industry<br>Recognized</span>
                                                    <div class="bba3-feat-underline bba3-fu-1"></div>
                                                </div>

                                                <div class="bba3-feature-item">
                                                    <div class="bba3-feat-icon bba3-feat-icon-2">&#128188;</div>
                                                    <span class="bba3-feat-label">Career<br>Focused</span>
                                                    <div class="bba3-feat-underline bba3-fu-2"></div>
                                                </div>

                                                <div class="bba3-feature-item">
                                                    <div class="bba3-feat-icon bba3-feat-icon-3">&#128694;</div>
                                                    <span class="bba3-feat-label">Future<br>Ready</span>
                                                    <div class="bba3-feat-underline bba3-fu-3"></div>
                                                </div>

                                                <div class="bba3-feature-item">
                                                    <div class="bba3-feat-icon bba3-feat-icon-4">&#128640;</div>
                                                    <span class="bba3-feat-label">Stay Ahead of<br>the
                                                        Competition</span>
                                                    <div class="bba3-feat-underline bba3-fu-4"></div>
                                                </div>

                                            </div>
                                        </div> -->

                                    </div><!-- /.bba3-card -->

                                </div>

                            </div>
                        </div>
                    </div>
                </div>


                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">
                    <div class="container h-100">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <div class="bba4-card position-relative z-2 text-center">
                                    <h2 class="banner-industry-title fs-2 fw-bold">MASTERS WITH INDUSTRY EXPERIENCE
                                    </h2>
                                    <p class="banner-industry-subtitle">(1 YEAR INTERNSHIP with STIPEND)</p>
                                    <div class="row justify-content-center">
                                        <div class="col-lg-2 col-md-3 col-3">
                                            <div class="banner-industry-icon">
                                                <img src="/assets/frontend/degree-course/images/internship-icon.png"
                                                    alt="" class="img-fluid">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-3">
                                            <div class="banner-industry-icon">
                                                <img src="/assets/frontend/degree-course/images/ad.png" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-3 col-3">
                                            <div class="banner-industry-icon pt-3">
                                                <img src="/assets/frontend/degree-course/images/ca.png" alt=""
                                                    class="img-fluid">
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-primary">

                                    </button>
                                    <a data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                        class="banner-zoom-style">
                                        <img src="/assets/frontend/degree-course/images/internship-certificate.webp"
                                            alt="Internship Letter" class="img-fluid">

                                        <div class="zoom-icon">
                                            <i class="fa fa-search-plus"></i>
                                        </div>
                                    </a>

                                    <img src="/assets/frontend/degree-course/images/internship-certificate.webp" alt=""
                                        class="img-fluid mt-2 d-block d-lg-none">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">

                    <div class="container h-100">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <div class="bba-banner-slide-4">
                                    <div class="bba4-card">
                                        <!-- TITLE -->
                                        <div class="bba4-title-row">
                                            <div class="bba4-dots">
                                                <span></span><span></span><span></span><span></span>
                                                <span></span><span></span><span></span><span></span>
                                                <span></span><span></span><span></span><span></span>
                                            </div>
                                            <h1 class="bba4-title">What <span class="bba4-green">Tech Tools</span> are
                                                Used In Industries?</h1>
                                            <div class="bba4-dots">
                                                <span></span><span></span><span></span><span></span>
                                                <span></span><span></span><span></span><span></span>
                                                <span></span><span></span><span></span><span></span>
                                            </div>
                                        </div>

                                        <!-- SECTION 1 : ACCOUNTING ENTRIES -->
                                        <div class="bba4-section">
                                            <div class="bba4-section-header">
                                                <span class="bba4-section-btn bba4-btn-blue">ACCOUNTING ENTRIES</span>
                                            </div>
                                            <div class="bba4-tools-grid">

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/tally-prime-icon.webp"
                                                            alt="Tally Prime">
                                                    </div>
                                                    <span class="bba4-tool-label">Tally Prime</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/sap-icon.webp"
                                                            alt="SAP">
                                                    </div>
                                                    <span class="bba4-tool-label">SAP</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/zoho-books.webp"
                                                            alt="ZOHO Books">
                                                    </div>
                                                    <span class="bba4-tool-label">ZOHO Books</span>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- SECTION 2 : TAXATION & COMPLIANCE -->
                                        <div class="bba4-section">
                                            <div class="bba4-section-header">
                                                <span class="bba4-section-btn bba4-btn-green">TAXATION &amp;
                                                    COMPLIANCE</span>
                                            </div>
                                            <div class="bba4-tools-grid">

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/tds-logo.webp"
                                                            alt="TDS">
                                                    </div>
                                                    <span class="bba4-tool-label">TDS</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/gst-logo.webp"
                                                            alt="GST">
                                                    </div>
                                                    <span class="bba4-tool-label">GST</span>
                                                </div>

                                                <!-- <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/itr-logo.webp"
                                                            alt="ITR">
                                                    </div>
                                                    <span class="bba4-tool-label">ITR</span>
                                                </div> -->

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/epf-logo.webp"
                                                            alt="PF">
                                                    </div>
                                                    <span class="bba4-tool-label">PF</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/esi-logo.webp"
                                                            alt="ESI">
                                                    </div>
                                                    <span class="bba4-tool-label">ESI</span>
                                                </div>

                                            </div>
                                        </div>

                                        <!-- SECTION 3 : PRODUCTIVITY TOOLS -->
                                        <div class="bba4-section">
                                            <div class="bba4-section-header">
                                                <span class="bba4-section-btn bba4-btn-purple">PRODUCTIVITY TOOLS</span>
                                            </div>
                                            <div class="bba4-tools-grid">

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/microsoft_office.webp"
                                                            alt="Microsoft Excel">
                                                    </div>
                                                    <span class="bba4-tool-label">Microsoft Excel</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/power-logo.webp"
                                                            alt="Power BI">
                                                    </div>
                                                    <span class="bba4-tool-label">Power BI</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/google-logo.webp"
                                                            alt="Google Workspace">
                                                    </div>
                                                    <span class="bba4-tool-label">Google Workspace</span>
                                                </div>

                                                <div class="bba4-tool-item">
                                                    <div class="bba4-icon-box">
                                                        <img src="/assets/frontend/degree-course/images/ai-logo.webp"
                                                            alt="AI Tools">
                                                    </div>
                                                    <span class="bba4-tool-label">AI Tools</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div><!-- /.bba4-card -->
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Duplicate slide 4 times -->
                <div class="hero-slide-2"
                    style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                    <div class="hero-overlay"></div>
                    <img src="/assets/frontend/degree-course/images/banner-bottom-obj-2.png" alt=""
                        class="banner-bottom-obj-2">



                    <div class="container h-100">
                        <div class="row align-items-center">
                            <div class="col-lg-7 col-md-9">
                                <div class="bba-banner-slide-5">
                                    <div class="bba-card">

                                        <h1 class="bba-heading">How We <span>Train</span> our Candidates?</h1>
                                        <p class="bba-subheading"><span>10 Simulation Software</span> for Practical
                                            Learning</p>

                                        <div class="bba-diagram">

                                            <!-- SVG Dashed Connector Lines -->
                                            <svg class="bba-lines-svg" viewBox="0 0 560 560"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <line class="bba-dash-line" x1="190" y1="90" x2="265" y2="240" />
                                                <line class="bba-dash-line" x1="280" y1="65" x2="280" y2="215" />
                                                <line class="bba-dash-line" x1="370" y1="90" x2="305" y2="240" />
                                                <line class="bba-dash-line" x1="82" y1="188" x2="238" y2="276" />
                                                <line class="bba-dash-line" x1="478" y1="188" x2="330" y2="276" />
                                                <line class="bba-dash-line" x1="58" y1="302" x2="228" y2="295" />
                                                <line class="bba-dash-line" x1="504" y1="302" x2="338" y2="295" />
                                                <line class="bba-dash-line" x1="86" y1="432" x2="244" y2="342" />
                                                <line class="bba-dash-line" x1="276" y1="492" x2="279" y2="366" />
                                                <line class="bba-dash-line" x1="474" y1="432" x2="322" y2="342" />
                                                <!-- Outer node-end dots -->
                                                <circle cx="190" cy="90" r="5" fill="#f5a623" />
                                                <circle cx="280" cy="65" r="5" fill="#f5a623" />
                                                <circle cx="370" cy="90" r="5" fill="#f5a623" />
                                                <circle cx="82" cy="188" r="5" fill="#f5a623" />
                                                <circle cx="478" cy="188" r="5" fill="#f5a623" />
                                                <circle cx="58" cy="302" r="5" fill="#f5a623" />
                                                <circle cx="504" cy="302" r="5" fill="#f5a623" />
                                                <circle cx="86" cy="432" r="5" fill="#f5a623" />
                                                <circle cx="276" cy="492" r="5" fill="#f5a623" />
                                                <circle cx="474" cy="432" r="5" fill="#f5a623" />
                                                <!-- Inner laptop-end dots -->
                                                <circle cx="265" cy="240" r="4" fill="#e08c00" />
                                                <circle cx="280" cy="215" r="4" fill="#e08c00" />
                                                <circle cx="305" cy="240" r="4" fill="#e08c00" />
                                                <circle cx="238" cy="276" r="4" fill="#e08c00" />
                                                <circle cx="330" cy="276" r="4" fill="#e08c00" />
                                                <circle cx="228" cy="295" r="4" fill="#e08c00" />
                                                <circle cx="338" cy="295" r="4" fill="#e08c00" />
                                                <circle cx="244" cy="342" r="4" fill="#e08c00" />
                                                <circle cx="279" cy="366" r="4" fill="#e08c00" />
                                                <circle cx="322" cy="342" r="4" fill="#e08c00" />
                                            </svg>

                                            <!-- Laptop Center -->
                                            <div class="bba-laptop-wrap">
                                                <div class="bba-laptop">
                                                    <div class="bba-laptop-screen">
                                                        <div class="bba-ai-badge">AI</div>
                                                        <div class="bba-sim-text">SIMULATION<br>SOFTWARE</div>
                                                    </div>
                                                    <div class="bba-laptop-base"></div>
                                                    <div class="bba-laptop-stand"></div>
                                                    <div class="bba-laptop-foot"></div>
                                                </div>
                                            </div>

                                            <!-- 10 Nodes -->
                                            <div class="bba-node bba-n-jet">JET</div>
                                            <div class="bba-node bba-n-tally">Tally</div>
                                            <div class="bba-node bba-n-vobap">VO·BAP</div>
                                            <div class="bba-node bba-n-esi">E.S.I.</div>
                                            <div class="bba-node bba-n-itr">ITR</div>
                                            <div class="bba-node bba-n-pf">P.F.</div>
                                            <div class="bba-node bba-n-pan">PAN</div>
                                            <div class="bba-node bba-n-interview">Interview<br>Practice</div>
                                            <div class="bba-node bba-n-gstn">GSTN</div>
                                            <div class="bba-node bba-n-tds">TDS</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>








    </div>
    </section>
    <div class="section section-pade-internship" id="benefits">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                    1-Year Internship with Stipend <span class="right-link">Learn More</span>
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>With this 1-year internship with stipend, you’re not just a student, you’re a
                                        professional from day one. It’s the perfect way to build your resume and get
                                        a steady paycheck while you are still pursuing your degree. You get the
                                        security of a long-term role and the financial freedom to support your
                                        growth.</p>
                                    <div class="row">
                                        <div class="col-lg-3 col-12 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/certificate-ca.webp"
                                                alt="" class="img-fluid rounded-4">
                                            <h4 class="text-black fs-6 fw-medium mt-3">Internship Certification at
                                                CA Firm</h4>
                                        </div>
                                    </div>
                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn"
                                        target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    90% Practical Training <span class="right-link">Learn More</span>
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Our curriculum is 90% practical, moving you away from the blackboard and
                                        directly onto the system. Master industry-standard tools through hands-on
                                        computer training and real-world case studies designed for immediate
                                        application.</p>

                                    <div class="row justify-content-center">
                                        <div class="col-lg-5 my-4 text-center">
                                            <h5 class="mb-2">Traditional BBA/ MBA</h5>
                                            <p class="mb-3">(Only 1-2 Tech Tools)</p>
                                            <img src="/assets/frontend/degree-course/images/traditional-bba-mba.webp"
                                                alt="" class="practical-training-img">
                                        </div>
                                        <div class="col-lg-5 my-4 text-center">
                                            <h5 class="mb-2">Our BBA/ MBA</h5>
                                            <p class="mb-3">(15 + Tech Tools & 6 AI Tools)</p>
                                            <img src="/assets/frontend/degree-course/images/ica-bba-mba.webp"
                                                alt="" class="practical-training-img">
                                        </div>
                                    </div>


                                    <!-- <div class="hero-logos-2 mb-5">
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/tally-prime-icon-1.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/vo-bap-icon.webp" alt="" class="img-fluid rounded-4">    
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/itr-icon.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/pan-icon.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/tds.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/gstn-icon.webp" alt="" class="img-fluid rounded-4">    
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/net-banking-icon.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/pf.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/esi-icon.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                        <div>
                                            <img src="/assets/frontend/degree-course-v2/images/jet-icon.webp" alt="" class="img-fluid rounded-4">
                                        </div>
                                    </div> -->


                                    <div class="text-center">
                                        <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn"
                                            target="_blank">
                                            <i class="fa fa-arrow-right"></i>
                                            <span class="text-white">Learn More</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    4 Certifications <span class="right-link">Learn More</span>
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>We want your resume to stand out from the crowd, so we give four credentials.
                                        You’ll earn an ICA certificate partnered with NSDC and a Zoho Training Shop
                                        certificate to prove your tech-savviness. You’ll also get an official SAP
                                        FICO certificate (as we’re officially partnered with SAP) and a professional
                                        internship certificate from a CA firm. It’s everything you need to show
                                        employers you’ve been trained by the best.</p>
                                    <div class="row">
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/bba-in-finance-and-accounting-certificate.webp"
                                                alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">ICA + NSDC Certificate</h4>
                                        </div>
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp"
                                                alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">ZOHO Training Shop Certificate
                                            </h4>
                                        </div>

                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/sap-certificate.webp"
                                                alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">SAP FICO Certificate</h4>
                                        </div>
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/certificate-ca.webp"
                                                alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">Internship Certificate from CA
                                            </h4>
                                        </div>
                                    </div>
                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn"
                                        target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-lg-12 text-center">
                        <a href="#banner-form" class="buy-btn-2">
                            <i class="fa fa-arrow-right"></i>
                            <span>Start Learning Today</span>
                        </a>
                        <a href="#pricing-wrapper" class="buy-btn-2">
                            <i class="fa fa-arrow-right"></i>
                            <span>Secure Your Seat</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>






    <div class="section-syllabus-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="fs-1">Skills Covered in Syllabus</h2>
                </div>
            </div>
            <div class="syllabus-wrapper">
                <table class="curriculum-table table-responsive">
                    <!-- SEM 1 -->
                    <tr>
                        <td class="sem-col"><span>Sem-1</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Computer Applications</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/business-computer-applications.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Financial Accounting</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/financial-accounting.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>TallyPrime</span><span class="tool">TallyPrime</span></li>
                                <li><span><span class="tick">✔</span>Business Communication</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ai-interview.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Virtual Office Project & Live Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/live-project.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                    <!-- SEM 2 -->
                    <tr>
                        <td class="sem-col"><span>Sem-2</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Advanced MS Excel</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Accounts Finalisation & Ratio Analysis</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/accountiont-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Direct Tax with Simulation</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/itr.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>GST with Simulation</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/gst-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>AI Tools in Accounts & Finance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/artificial-intelligence-icon.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                    <!-- SEM 3 -->
                    <tr>
                        <td class="sem-col"><span>Sem-3</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Accounting with ERP Software</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/zoho-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Banking & Auditing</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/banking-auditing.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Data Analytics Tools</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/power-bi.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Indian Accounting Standards</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>MCA (Including XBRL & LLP)</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/accounting-standards.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                    <!-- SEM 4 -->
                    <tr>
                        <td class="sem-col"><span>Sem-4</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Cost Accounting</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/cost-accounting.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Finance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/finances.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Laws</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/business-laws.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Micro Economics</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/economics.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Principles of Management</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/management.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                    <!-- SEM 5 -->
                    <tr>
                        <td class="sem-col"><span>Sem-5</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Entrepreneurship</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                    <!-- SEM 6 -->
                    <tr>
                        <td class="sem-col"><span>Sem-6</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Ethics & Corporate Governance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt=""></span></li>
                            </ul>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>    








    <!-- <section class="section-syllabus-skills-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="text-white fs-1">Skills Covered in Syllabus</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="course-wrapper">
                        <div class="course-left">
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-1
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Business Computer Applications</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/business-computer-applications.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Financial Accounting</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/financial-accounting.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>TallyPrime</h4>
                                        <div class="blue-box"></div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Business Communication</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/ai-interview.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Virtual Office Project & Live Project</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/live-project.webp"
                                                alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-2
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Advanced MS Excel</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Accounts Finalisation & Ratio Analysis</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/accountiont-icon.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Direct Tax with Simulation</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/itr.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>GST with Simulation</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/gst-icon.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>AI Tools in Accounts & Finance</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/artificial-intelligence-icon.webp"
                                                alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="course-right">
                            <div class="right-content">
                                <h3>Get your</h3>
                                <div class="right-image">
                                    <img src="/assets/frontend/degree-course/images/certificate.png" alt="">
                                </div>
                                <h3>Certificate</h3>
                            </div>
                        </div>
                    </div>


                    <div class="course-wrapper">
                        <div class="course-left">
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-3
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Accounting with ERP Software</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/zoho-icon.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Banking & Auditing</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/banking-auditing.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Data Analytics Tools</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/power-bi.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Indian Accounting Standards</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>MCA (Including XBRL & LLP)</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/accounting-standards.webp"
                                                alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-4
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Cost Accounting</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/cost-accounting.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Business Finance</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/finances.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Business Laws</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/business-laws.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Micro Economics</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/economics.webp" alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Principles of Management</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/management.webp" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="course-right">
                            <div class="right-content">
                                <h3>Get your</h3>
                                <div class="right-image">
                                    <img src="/assets/frontend/degree-course/images/graduated.png" alt="">
                                </div>
                                <h3>Diploma</h3>
                            </div>
                        </div>
                    </div>

                    <div class="course-wrapper-2">
                        <div class="course-left">
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-5
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Entrepreneurship</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Internship / Project</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="course-row">
                                <div class="vertical-title">
                                    Sem-6
                                </div>
                                <div class="course-content">
                                    <div class="course-item">
                                        <h4>Business Ethics & Corporate Governance</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp"
                                                alt="">
                                        </div>
                                    </div>
                                    <div class="course-item">
                                        <h4>Internship / Project</h4>
                                        <div class="blue-box">
                                            <img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="course-right">
                            <div class="right-content">
                                <h3>Get your</h3>
                                <div class="right-image">
                                    <img src="/assets/frontend/degree-course/images/degree.png" alt="">
                                </div>
                                <h3>Degree</h3>
                            </div>
                        </div>
                    </div>


                </div>
            </div> -->

            <!-- <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 my-2">
                    <h4 class="text-center text-white">Multiple Exit Option</h4>
                    <div class="exit-table-wrapper">
                        <table class="exit-table mb-0">
                            <thead>
                                <tr>
                                    <th>Semester</th>
                                    <th>What You Get</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Semester 2</td>
                                    <td>Certificate</td>
                                </tr>
                                <tr>
                                    <td>Semester 4</td>
                                    <td>Diploma</td>
                                </tr>
                                <tr>
                                    <td>Semester 6</td>
                                    <td>Degree</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="col-lg-5 my-2">
                    <p class="bg-white text-black p-4 rounded-4 text-center mb-0">You can exit after completing any
                        level, be it a certificate, a diploma or a degree level. In compliance with UGC guidelines,
                        all academic credits are deposited into the Academic Bank of Credits (ABC), a Government of
                        India initiative established under the National Education Policy (NEP) 2020.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-12 mt-3 text-center">
                    <a href="#banner-form" class="buy-btn-2">
                        <i class="fa fa-arrow-right"></i>
                        <span>Download Course Brochure</span>
                    </a>
                    <a href="#banner-form" class="buy-btn-2">
                        <i class="fa fa-arrow-right"></i>
                        <span>Pay & Lock Your Seat</span>
                    </a>
                </div>
            </div> -->

        <!-- </div>
    </section> -->




    <section class="entry-exit-section position-relative"
        style="background-image:url('/assets/frontend/degree-course/images/bg-multiple.jpg');">
        <!-- <div class="big-arrow arrow-top">
            <img src="/assets/frontend/degree-course/images/top-left-down.webp" alt="">
        </div>

        <div class="big-arrow arrow-bottom">
            <img src="/assets/frontend/degree-course/images/down-left-top.webp" alt="">
        </div> -->

        <div class="container main-content">

           
            <div class="section-title mb-0">
                <h2>
                    <span>Multiple </span>Entry & Exit <span>Option</span>
                </h2>

                <p>
                    Life doesn't always go as planned. That's why this program lets you exit and rejoin after any level
                    with an official credential backed by UGC-recognized academic credits.
                </p>
            </div>

            
            <!-- <div class="row justify-content-center g-5">

                
                <div class="col-lg-4 col-md-6 entry-item">

                    <div class="semester-card">

                        <div class="semester-flex">

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 1</h3>
                            </div>

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 2</h3>
                            </div>

                        </div>

                    </div>

                    <div class="down-arrow d-none d-lg-block">
                        <img src="/assets/frontend/degree-course/images/arrows-1.png" alt="" class="img-fluid">
                    </div>

                    <div class="certificate-box">

                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135810.png" class="certificate-icon"
                            alt="">

                        <h4>Certificate</h4>

                    </div>

                    <div class="down-arrow d-block d-lg-none">
                        <img src="/assets/frontend/degree-course/images/arrows-1.png" alt="" class="img-fluid">
                    </div>

                </div>

                
                <div class="col-lg-4 col-md-6 entry-item">

                    <div class="semester-card">

                        <div class="semester-flex">

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 3</h3>
                            </div>

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 4</h3>
                            </div>

                        </div>

                    </div>

                    <div class="down-arrow d-none d-lg-block">
                        <img src="/assets/frontend/degree-course/images/arrows-1.png" alt="" class="img-fluid">
                    </div>

                    <div class="certificate-box">

                        <img src="https://cdn-icons-png.flaticon.com/512/4207/4207253.png" class="certificate-icon"
                            alt="">

                        <h4>Diploma</h4>

                    </div>
                    <div class="down-arrow d-block d-lg-none">
                        <img src="/assets/frontend/degree-course/images/arrows-1.png" alt="" class="img-fluid">
                    </div>

                </div>

                
                <div class="col-lg-4 col-md-6 entry-item">

                    <div class="semester-card">

                        <div class="semester-flex">

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 5</h3>
                            </div>

                            <div class="semester-item">
                                <div class="semester-icon">
                                    <img src="/assets/frontend/degree-course/images/book-icon.png" alt="">
                                </div>

                                <h3>Semester 6</h3>
                            </div>

                        </div>

                    </div>

                    <div class="down-arrow d-none d-lg-block">
                        <img src="/assets/frontend/degree-course/images/arrows-1.png" alt="" class="img-fluid">
                    </div>

                    <div class="certificate-box">

                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" class="certificate-icon"
                            alt="">

                        <h4>Degree</h4>

                    </div>

                </div>

            </div> -->

        </div>

    </section>





    <section class="section-arka-jain">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <img src="/assets/frontend/degree-course/images/shobhit-university-img.png" alt="">
                </div>
            </div>
        </div>
    </section>


    <!-- <section class="industry-standard">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="mb-5">Here is what you’ll get after you commit to <span>Shobhit University</span>
                        industry standard skills that traditional degrees miss…</h2>
                </div>
                <div class="col-lg-12">
                    <div class="industry-standard__wrapper">

                        <table class="industry-standard__table">
                            <tr>
                                <th></th>
                                <th class="industry-standard__shobhit">Shobhit University</th>
                                <th class="industry-standard__others">Others University</th>
                            </tr>


                            <tr>
                                <td>1-Year Internship with Stipend</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                            <tr>
                                <td>90% Practical Training</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                            <tr>
                                <td>4 Certifications</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">✖</span></td>
                            </tr>

                            <tr>
                                <td>Computer Usage</td>
                                <td class="industry-standard__percent">90%</td>
                                <td class="industry-standard__percent">10%</td>
                            </tr>

                            <tr>
                                <td>Content Updated Every Year</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>

                            <tr>
                                <td>Industry Experienced Faculty Members</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>Simulation for Practice</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>PAN India Placement Support</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>
                            <tr>
                                <td>AI</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-12 mt-3 text-center">
                    <a href="#banner-form" class="buy-btn">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Speak to an Advisor</span>
                    </a>
                    <a href="#pricing-wrapper" class="buy-btn">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Enroll & Get Certified</span>
                    </a>
                </div>

            </div>
        </div>
    </section> -->





    <!-- <div class="section-certifications" id="certifications">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-6 text-center">
                    <h2 class="fs-1 section-heading fw-light">4 INDUSTRY <span class="fw-bold">RECOGNISED
                            CERTIFICATIONS WITH BВА</span></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/bba-in-finance-and-accounting-certificate.webp"
                            class="cert-popup">
                            <img src="/assets/frontend/degree-course-v2/images/bba-in-finance-and-accounting-certificate.webp"
                                alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp"
                            class="cert-popup">
                            <img src="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/sap-certificate.webp" class="cert-popup">
                            <img src="/assets/frontend/degree-course-v2/images/sap-certificate.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/certificate-ca.webp" class="cert-popup">
                            <img src="/assets/frontend/degree-course-v2/images/certificate-ca.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div> -->



    <section class="section-new-price-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="heading-bar"><span>Choose</span> your plan</h2>
                </div>
                @php $course = getCourseById(37); @endphp
                @foreach(getCourseFees($course->erp_course_id) as $fee)
                    @if($fee->Install_Payable == "N")
                        <div class="col-lg-4 my-2">
                            <form action="{{ route('buy-now') }}" method="post">
                                @csrf
                                <div class="new-price-card">
                                    <div class="price-left">
                                        <div class="semester-title"><span></span>Full Pay</div>
                                        <div class="main-price">₹{{  number_format($fee->Down_Payment) }}</div>
                                    </div>
                                    <div class="price-right">
                                        <div class="course-price-top text-center">
                                            <span>✦ CIA Plus ₹90,000</span>
                                            <span>✦ BBA ₹63,500</span>
                                        </div>
                                        <div class="total-price">
                                            Total : <span class="total-price-2">₹1,53,500</span>
                                        </div>

                                        <div class="pay-details">
                                            <h4>10 % OFF<br><span>On full payment</span></h4>
                                        </div>
                                        <div class="bottom-pay-wrapper">
                                            <div class="bottom-price">
                                                ₹{{number_format($fee->Down_Payment)}}
                                            </div>
                                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                                            <input type="hidden" name="course_fee_id" class="course_fee_selection"
                                                id="select_price_option_{{ $fee->FeeID }}"
                                                value="{{ $fee->FeeID }},{{ $fee->Down_Payment }}">
                                            <button type="submit" class="pay-btn">Pay Now</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="col-lg-4 my-2">
                            <form action="{{ route('buy-now') }}" method="post">
                                @csrf
                                <div class="new-price-card">
                                    <div class="price-left">
                                        <div class="semester-title"><span></span>Semester<br>wise Pay</div>
                                        <div class="main-price">₹1,53,500</div>
                                    </div>
                                    <div class="price-right">
                                        <div class="course-price-top text-center">
                                            <span>✦ CIA Plus ₹90,000</span>
                                            <span>✦ BBA ₹63,500</span>
                                        </div>
                                        <div class="total-price">Total : ₹1,53,500</div>
                                        <div class="installment-btn">
                                            Installment details
                                        </div>
                                        <div class="installment-wrapper">
                                            <div class="installment-box">
                                                <p>1st Sem ₹40,000</p>
                                                <p>3rd Sem ₹40,000</p>
                                                <p>5th Sem ₹13,500</p>
                                            </div>
                                            <div class="installment-box">
                                                <p>2nd Sem ₹40,000</p>
                                                <p>4th Sem ₹20,000</p>
                                            </div>
                                        </div>
                                        <div class="bottom-pay-wrapper">
                                            <div class="bottom-price">
                                                ₹{{number_format($fee->Down_Payment)}}
                                            </div>
                                            <input type="hidden" name="course_id" value="{{ $course->id }}">
                                            <input type="hidden" name="total_installment" value="{{ $fee->NoOfInstall }}">
                                            <input type="hidden" name="course_fee_id" class="course_fee_selection"
                                                id="select_price_option_{{ $fee->FeeID }}"
                                                value="{{ $fee->FeeID }},{{ $fee->Down_Payment }}">
                                            <button type="submit" class="pay-btn">Pay Now</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @php break; @endphp
                    @endif
                @endforeach
                <div class="col-lg-4 my-2">
                    <div class="new-price-card">
                        <div class="price-left">
                            <div class="semester-title"><span></span>Loan Pay</div>
                            <div class="main-price">₹1,53,500</div>
                        </div>
                        <div class="price-right">
                            <div class="course-price-top text-center">
                                <span>✦ CIA Plus ₹90,000</span>
                                <span>✦ BBA ₹63,500</span>
                            </div>
                            <div class="total-price">Total : ₹1,53,500</div>

                            <div class="pay-details">
                                <h4>0% Interest <br><span>No hidden Charges</span></h4>
                            </div>
                            <div class="bottom-pay-wrapper">
                                <div class="bottom-price">

                                </div>
                                <a href="{{ route('loan-eligibility') }}" class="pay-btn">
                                    Apply Loan
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- 
    <section class="pricing-wrapper" id="pricing-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                @php $course = getCourseById(37); @endphp
                @foreach(getCourseFees($course->erp_course_id) as $fee)
                    @if($fee->Install_Payable == "N")
                        <div class="col-lg-4">
                            <form action="{{ route('buy-now') }}" method="post">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <div class="card">
                                    <div class="badge">
                                        <img src="/assets/frontend/images/off-wrapper.svg" alt="">
                                    </div>
                                    <div class="card-header-bgimg">
                                        <div class="price-header-content">
                                            <div class="card-header-side-obj"></div>
                                            <div class="card-header">
                                                <h4>Full Pay</h4>
                                                <div class="old-price">₹ 1,53,500</div>
                                                <div class="price">₹ {{  number_format($fee->Down_Payment) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="price-body-content">
                                            <ul class="features">
                                                <li>CIA+ ₹90,000</li>
                                                <li>BBA ₹63,500</li>

                                                <li>Total - ₹1,53,500</li>
                                            </ul>
                                            <h4 class="pay-full-text"><span class="pay-full-asterisk">*</span>Pay full
                                                course
                                                fees
                                                and
                                                get instant<br>
                                                <span class="pay-full-off">10% off to be appeared once</span>
                                            </h4>
                                        </div>
                                    </div>
                                    <div class="card-footer text-center">
                                        <div class="row align-items-center text-center">
                                            <div class="col-6">
                                                <div class="pay-price">
                                                    <h5>₹{{number_format($fee->Down_Payment)}}</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                <input type="hidden" name="course_fee_id" class="course_fee_selection"
                                                    id="select_price_option_{{ $fee->FeeID }}"
                                                    value="{{ $fee->FeeID }},{{ $fee->Down_Payment }}">
                                                <button type="submit" class="btn-price-box">Pay Now</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    @else
                        <div class="col-lg-4">
                            <form action="{{ route('buy-now') }}" method="post">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <input type="hidden" name="total_installment" value="{{ $fee->NoOfInstall }}">
                                <div class="card">
                                    <div class="card-header-bgimg">
                                        <div class="price-header-content">
                                            <div class="card-header-side-obj"></div>
                                            <div class="card-header">
                                                <h4>Semester wise</h4>
                                                <div class="price">₹ 1,53,500</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="price-body-content">
                                            <ul class="features">
                                                <li>CIA+ ₹ 90,000</li>
                                                <li>BBA ₹ 63,500</li>

                                                <li>Total - ₹1,53,500</li>
                                            </ul>
                                            <h4 class="features-two-head">Installment details</h4>
                                            <ul class="features-2">
                                                <li>1st Semester ₹40,000</li>
                                                <li>2nd Semester ₹40,000</li>
                                                <li>3rd Semester ₹40,000</li>
                                                <li>4th Semester ₹20,000</li>
                                                <li>5th Semester ₹13,500</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="card-footer ">
                                        <div class="row align-items-center text-center">
                                            <div class="col-6">
                                                <div class="pay-price">
                                                    <h5>₹{{number_format($fee->Down_Payment)}}</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <input type="hidden" name="course_fee_id" class="course_fee_selection"
                                                    id="select_price_option_{{ $fee->FeeID }}"
                                                    value="{{ $fee->FeeID }},{{ $fee->Down_Payment }}">
                                                <button type="submit" class="btn-price-box">Pay Now</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endif
                @endforeach
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header-bgimg">
                            <div class="price-header-content">
                                <div class="card-header-side-obj"></div>
                                <div class="card-header">
                                    <h4>Apply LOAN</h4>
                                    <div class="price">₹ 1,53,500</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="price-body-content">
                                <ul class="features">
                                    <li>CIA+ ₹ 90,000</li>
                                    <li>BBA ₹ 63,500</li>

                                    <li>Total - ₹1,53,500</li>
                                </ul>
                                <h4 class="features-two-head">Installment options</h4>
                                <div class="radio-group">
                                    <label>
                                        <input type="radio" name="emi" value="₹31,737" data-price="31,737" checked>
                                        Pay ₹30,700 (₹15,350x10/Month)
                                    </label>
                                    <label>
                                        <input type="radio" name="emi" value="₹39,412" data-price="39,412">
                                        Pay ₹38,375 (₹12,792x12/Month)
                                    </label>
                                    <label>
                                        <input type="radio" name="emi" value="₹35,148" data-price="35,148">
                                        Pay ₹34,111 (₹8,528x18/Month)
                                    </label>
                                    <label>
                                        <input type="radio" name="emi" value="₹39,412" data-price="₹39,412">
                                        ₹Pay ₹38,375 (₹6,396x24/Month)
                                    </label>
                                    <span>*Processing Fee : ₹1,037</span>

                                </div>
                            </div>
                        </div>
                        <div class="card-footer ">
                            <div class="row align-items-center text-center">
                                <div class="col-6">
                                    <div class="emi pay-price">
                                        <h5>₹31,737</h5>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <a href="{{ route('loan-check-eligibility', $course->id) }}"
                                        class="btn-price-box">Apply
                                        Loan</a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>




            </div>

        </div>
    </section> -->


    <div class="section-awards">
        <div class="container gallery-container py-5">
            <h1 class="text-center header-title mb-5">
                Awards <span class="highlight">&</span> Recognitions
            </h1>
            <div class="row">
                <div class="col-lg-6 my-lg-0 my-4">
                    <img src="https://www.icajobguarantee.com/assets/img/awards-recognition.png"
                        alt="ICA Edu Skills: Awards &amp; Recognition" class="img-fluid rounded-2">
                </div>
                <div class="col-lg-6">
                    <div class="row g-4 popup-gallery">
                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course-v2/images/3-asia education.webp"
                                    title="Outstanding Achievement Award">
                                    <img src="/assets/frontend/degree-course-v2/images/3-asia education.webp"
                                        alt="Award 1 Thumbnail">
                                </a>
                            </div>
                        </div>
                        <!-- <div class="col-lg-6 my-lg-4 my-0">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course-v2/images/2-indian-education-excellence-2018.webp" title="Best Innovator of the Year">
                                    <img src="/assets/frontend/degree-course-v2/images/2-indian-education-excellence-2018.webp" alt="Award 2 Thumbnail">
                                </a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course-v2/images/2-assocham-national-leadership-excellence-2018.webp" title="Excellence in Service">
                                    <img src="/assets/frontend/degree-course-v2/images/2-assocham-national-leadership-excellence-2018.webp" alt="Award 3 Thumbnail">
                                </a>
                            </div>
                        </div> -->
                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp"
                                    title="Top Performer 2025">
                                    <img src="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp"
                                        alt="Award 4 Thumbnail">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- <div class="row g-4 popup-gallery">
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course-v2/images/3-asia education.webp" title="Outstanding Achievement Award">
                            <img src="/assets/frontend/degree-course-v2/images/3-asia education.webp" alt="Award 1 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course-v2/images/2-indian-education-excellence-2018.webp" title="Best Innovator of the Year">
                            <img src="/assets/frontend/degree-course-v2/images/2-indian-education-excellence-2018.webp" alt="Award 2 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course-v2/images/2-assocham-national-leadership-excellence-2018.webp" title="Excellence in Service">
                            <img src="/assets/frontend/degree-course-v2/images/2-assocham-national-leadership-excellence-2018.webp" alt="Award 3 Thumbnail">
                        </a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 gallery-item">
                    <div class="image-wrapper">
                        <a href="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" title="Top Performer 2025">
                            <img src="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" alt="Award 4 Thumbnail">
                        </a>
                    </div>
                </div>
            </div> -->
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
                    <div class="row row-cols-2 row-cols-md-5 g-4 w-100 justify-content-around gy-3">
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-1.webp" alt="Placeholder Image 1"
                                class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-2.webp" alt="Placeholder Image 2"
                                class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-3.webp" alt="Placeholder Image 3"
                                class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-5.webp" alt="Placeholder Image 4"
                                class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-4.webp" alt="Placeholder Image 4"
                                class="img-fluid">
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


                    <div class="d-flex justify-content-center">
                        <div class="course-tabs-scroll mb-5">
                            <ul class="nav nav-pills mb-4" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                        aria-selected="true">About the Program</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-2-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-2" type="button" role="tab" aria-controls="pills-2"
                                        aria-selected="false" tabindex="-1">Training</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-3-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-3" type="button" role="tab" aria-controls="pills-3"
                                        aria-selected="false" tabindex="-1">Admission</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-4-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-4" type="button" role="tab" aria-controls="pills-4"
                                        aria-selected="false" tabindex="-1">Examination</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="pills-5-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-5" type="button" role="tab" aria-controls="pills-5"
                                        aria-selected="false" tabindex="-1">Certification</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link me-0" id="pills-6-tab" data-bs-toggle="pill"
                                        data-bs-target="#pills-6" type="button" role="tab" aria-controls="pills-6"
                                        aria-selected="false" tabindex="-1">Support</button>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <a href="#banner-form" class="nav-link me-0" id="pills-7-tab"></a>
                                </li> -->
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" data-bs-toggle="collapse"
                                            data-bs-target="#faq11">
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

                        <div class="tab-pane fade" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <!--div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq11">
                                         What are the career options after bachelor in accounting and finance?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                    </h2>
                                    <div id="faq11" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Graduates can secure diverse roles such as Financial Analyst, Tax Consultant, Auditor, and Accounts Executive. The degree also opens doors to Government jobs (UPSC, Banking) and corporate positions in Investment Banking or Risk Management across global MNCs and top audit firms.
                                    </div>
                                    </div>
                                </div-->

                                <!-- 2 -->
                                <!--div class="accordion-item">
                                    <h2 class="accordion-header">
                                    <button class="accordion-button collapsed"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq12">
                                        What softwares/tools would have needed for the training?
                                        <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                    </button>
                                    </h2>
                                    <div id="faq12" class="accordion-collapse collapse"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Training involves mastering industry-standard software like SAP S/4 HANA, TallyPrime, and Zoho Books. You will also develop expertise in Advanced Excel for data analysis, and professional tools for GST and Income Tax filing to ensure you are day-1 ready for the financial sector.
                                    </div>
                                    </div>
                                </div-->

                                <!-- 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq13">
                                            What device desktop/laptop/mobile is required for the online training?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            A Laptop or Desktop (Windows/Mac) is required for software training.
                                            While tablets or mobiles can be used to view lectures, a computer is
                                            essential for hands-on practice with accounting software and attending
                                            online exams.
                                        </div>
                                    </div>
                                </div>

                                <!-- 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq14">
                                            What are the pre-requisites from the course?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The primary requirement for this course is completion of the 12th grade
                                            (10+2) from any recognized board. While a background in Commerce or
                                            Accountancy is beneficial for understanding core concepts, it is not
                                            mandatory, as the training starts with foundational business and
                                            accounting principles.
                                        </div>
                                    </div>
                                </div>

                                <!-- 5 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq15">
                                            In which language the course will be taught?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq15" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The course is primarily taught in English and Hindi (Hinglish) to ensure
                                            clarity for students across India.
                                        </div>
                                    </div>
                                </div>



                                <!-- FAQ 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq1">
                                            What will be the timing of training?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Training sessions are designed for flexibility, offering morning and
                                            evening batches to accommodate both students and working professionals.
                                            Live online classes are scheduled for 1.5 to 3 hours per day, with
                                            recorded sessions available for 24/7 review to suit your personal
                                            schedule.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq2">
                                            I want to know the mode of delivery. How the classes will be conducted?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Classes are conducted via a Work-Integrated Learning model using live
                                            interactive sessions and recorded lectures. You’ll access the
                                            Learnersmall App for 24/7 study, allowing you to learn from any
                                            location.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq3">
                                            What kind of technical specification is required? (Like Internet speed,
                                            operating system, webcam if any)
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You need a laptop or desktop with Windows 10/11 or macOS, at least 8GB
                                            RAM, and a webcam for proctored exams. A stable internet connection with
                                            a minimum speed of 5-10 Mbps is recommended to ensure smooth streaming
                                            of live classes and seamless use of simulation software.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq4">
                                            Will I get the access of online deliverables lifetime?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You will have access to the online learning management system (LMS)
                                            throughout the 3-year program duration. While access isn't lifetime, the
                                            recorded sessions and digital resources are available 24/7 during your
                                            enrollment.
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 5 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq5">
                                            Can I download the study material?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            <p>Yes, you can download the study materials, including e-books, module
                                                notes, and assignments, through the Learnersmall App. </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- FAQ 6 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq6">
                                            What tools and softwares are taught during this program?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The program provides hands-on training in industry-leading tools like
                                            SAP S/4 HANA, TallyPrime, and Zoho Books. You will also master Advanced
                                            Excel for financial modeling and gain experience with specialized
                                            simulations for GST, Income Tax filing, and E.S.I./P.F. compliance
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" data-bs-toggle="collapse"
                                            data-bs-target="#faq11">
                                            What is the admission process of the BBA Online course?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The process is simple and digital: visit the official website, fill out
                                            the application form, and upload your documents. After a quick
                                            eligibility verification and a counseling session with an expert, you
                                            can confirm your seat by paying the admission fee through the secure
                                            student portal.
                                        </div>
                                    </div>
                                </div>

                                <!-- 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq12">
                                            What are the admission requirements for BBA Online program?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            To apply, you must have completed 10+2 (Higher Secondary) from a
                                            recognized board. Required documents include your mark sheets, a valid
                                            ID proof, and passport-size photographs. No entrance exam is required,
                                            making the program accessible to all eligible students.
                                        </div>
                                    </div>
                                </div>

                                <!-- 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq13">
                                            Is there any option for student loan to pay the course fees?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, low-cost EMI and student loan facilities are available through
                                            partner financial institutions. These options allow you to break down
                                            the course fees into manageable monthly installments.
                                        </div>
                                    </div>
                                </div>

                                <!-- 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq14">
                                            Is there any option to pay the fees online?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            You can pay your fees online using Credit/Debit Cards, Net Banking, or
                                            UPI through the integrated payment gateway.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" data-bs-toggle="collapse"
                                            data-bs-target="#faq11">
                                            How are exams conducted? Are they proctored?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            AI-proctored online exams are held online through a secure system to
                                            ensure integrity. You can take them from your home using a computer with
                                            a webcam. This system monitors your screen, audio, and video, providing
                                            a flexible yet credible testing environment without needing to visit a
                                            physical center.
                                        </div>
                                    </div>
                                </div>

                                <!-- 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq12">
                                            Where the examinations are conducted?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Since the program is 100% online, examinations are conducted from your
                                            own location. There is no need to travel to a university campus or
                                            designated test center; as long as you have a stable internet connection
                                            and a functional webcam, you can complete all assessments remotely.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" data-bs-toggle="collapse"
                                            data-bs-target="#faq11">
                                            Are the programs offered by BBA Online accredited?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The BBA Online program is recognized by UGC-DEB and approved by AICTE.
                                            This ensures the degree is valid for government job applications,
                                            competitive exams like UPSC, and higher education both in India and
                                            abroad.
                                        </div>
                                    </div>
                                </div>

                                <!-- 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq12">
                                            Will I be getting hard copy of all the certificate?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Upon successful completion, you will receive hard copy certificates for
                                            both your BBA degree and your skill-based certifications. While digital
                                            versions remain accessible via the LMS for immediate verification by
                                            employers.
                                        </div>
                                    </div>
                                </div>

                                <!-- 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq13">
                                            What is the significance of joint certification of ICA Edu Skills with
                                            NSDC?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            The joint certification with NSDC (National Skill Development
                                            Corporation) validates that the training meets national industry
                                            standards. It enhances your credibility, making you a "certified
                                            professional" under the Skill India mission, which is highly valued by
                                            top corporate recruiters.
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab">
                            <div class="accordion" id="faqAccordion">
                                <!-- 1 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button" data-bs-toggle="collapse"
                                            data-bs-target="#faq11">
                                            What academic support services are available to online students?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Students enjoy comprehensive support including live doubt-clearing
                                            sessions, 24/7 access to recorded lectures, and personalized mentorship.
                                            You also receive placement assistance, mock interview training, and
                                            technical support for simulation software to ensure a smooth learning
                                            journey.
                                        </div>
                                    </div>
                                </div>

                                <!-- 2 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq12">
                                            Does the university provide placement assistance for online students?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes, the program includes dedicated placement support through ICA Edu
                                            Skills’ network of 70,000+ registered employers. You’ll benefit from a
                                            1-year paid internship, mock interviews, and grooming sessions designed
                                            to help you secure roles in top MNCs and accounting firms.
                                        </div>
                                    </div>
                                </div>

                                <!-- 3 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq13">
                                            Which University is Best for an Online BBA in India?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Shobhit University is a leading choice for Online BBA programs. With a
                                            NAAC ‘A’ Grade accreditation and an industry-oriented curriculum
                                            designed
                                            with inputs from CA firms, Shobhit ensures students are job-ready from
                                            the very first year.
                                        </div>
                                    </div>
                                </div>

                                <!-- 4 -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                            data-bs-target="#faq14">
                                            Can I Get a Job After an Online BBA?
                                            <span class="right-link"><i class="fa fa-chevron-down"></i></span>
                                        </button>
                                    </h2>
                                    <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                        <div class="accordion-body">
                                            Yes. Leading recruiters such as Accenture, IBM, TCS, and HDFC Bank hire
                                            Online BBA graduates. Since students can work or intern alongside their
                                            studies, many online graduates gain more real-world experience than
                                            regular students, making them highly employable.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-lg-12 text-center mt-5">
                    <h4 class="fs-4">Need Further Assistance?</h4>
                    <a href="#banner-form" class="buy-btn">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Talk to an Advisor</span>
                    </a>
                    <a href="#pricing-wrapper" class="buy-btn">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Pay & Get Started</span>
                    </a>
                </div>
            </div>
        </div>
    </section>




    <!-- <section class="faq-section" id="FAQ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="faq-tag">🎓 QUICK ANSWERS</div>
                        <h2 class="faq-title">Frequently Asked Questions</h2>

                    <div class="accordion" id="faqAccordion">

                                            <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq11">
                                Can You Really Get a Govt Job with an Online BBA?
                            </button>
                            </h2>
                            <div id="faq11" class="accordion-collapse collapse show"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, absolutely. As per UGC guidelines, an online BBA from a recognized
                                university is 100% valid for all government exams such as UPSC, SSC,
                                Banking, Railways, and PSU jobs. It carries the same legal value as a
                                regular on-campus degree.
                            </div>
                            </div>
                        </div>

                                            <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq12">
                                What is an Online BBA Degree in India?
                            </button>
                            </h2>
                            <div id="faq12" class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                An Online BBA is a three-year undergraduate management program delivered
                                through a Learning Management System (LMS). It includes live webinars,
                                recorded lectures, digital assessments, and interactive sessions, allowing
                                students to earn a professional degree without attending a physical campus.
                            </div>
                            </div>
                        </div>

                                            <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq13">
                                Which University is Best for an Online BBA in India?
                            </button>
                            </h2>
                            <div id="faq13" class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Shobhit University is a leading choice for Online BBA programs. With a
                                NAAC ‘A’ Grade accreditation and an industry-oriented curriculum designed
                                with inputs from CA firms, Shobhit ensures students are job-ready from
                                the very first year.
                            </div>
                            </div>
                        </div>

                                            <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq14">
                                Can I Get a Job After an Online BBA?
                            </button>
                            </h2>
                            <div id="faq14" class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Leading recruiters such as Accenture, IBM, TCS, and HDFC Bank hire
                                Online BBA graduates. Since students can work or intern alongside their
                                studies, many online graduates gain more real-world experience than
                                regular students, making them highly employable.
                            </div>
                            </div>
                        </div>

                                            <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq15">
                                Online BBA vs. Regular BBA: What’s the Difference?
                            </button>
                            </h2>
                            <div id="faq15" class="accordion-collapse collapse"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                The primary difference lies in the mode of delivery. A regular BBA
                                requires physical attendance and higher campus-related costs, while an
                                Online BBA offers the same UGC-approved degree at a significantly lower
                                cost with the flexibility to work while studying.
                            </div>
                            </div>
                        </div>


                        
                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Is BBA available online?
                            </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Many top-tier Indian and international universities offer Bachelor of Business Administration (BBA) programs entirely online. These programs use digital Learning Management Systems (LMS) to deliver live lectures, recorded sessions, and study materials.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Can I get a BBA degree online?
                            </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Absolutely. You can complete the entire course, including examinations (usually proctored online), and receive a degree certificate from the comfort of your home.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Is online BBA valid in India?
                            </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, 100%. According to the University Grants Commission (UGC), degrees earned through online mode from recognized universities are treated as equivalent to regular on-campus degrees for all purposes, including employment and further studies.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Is online BBA 3 or 4 years?
                            </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                               <h4 class="fs-5">In 2026, it can be both.</h4>
                               <ul>
                                    <li><span class="fw-bold">3-Year Track:</span> The traditional route, ideal for those wanting to enter the workforce quickly.</li>
                                    <li><span class="fw-bold">4-Year Track:</span> Introduced under the National Education Policy (NEP) 2020, this "Honours with Research" pathway is perfect for students planning to study abroad or skip a year of their Master’s degree.</li>
                               </ul>
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Does UGC approve online degrees?
                            </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p>Yes. The UGC, through its Distance Education Bureau (DEB), maintains a list of universities authorized to offer online programs. Always check if your chosen university is "UGC-DEB Approved" before enrolling.</p>
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Is an online degree valid for government jobs?
                            </button>
                            </h2>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. An online BBA degree is fully valid for appearing in competitive exams like UPSC (IAS/IPS), SSC, Banking (IBPS/SBI), Railways, and other state government recruitments, provided the degree is from a UGC-recognized institution.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq7">
                                Is Shobhit University BBA valid?
                            </button>
                            </h2>
                            <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes. Shobhit Institute of Engineering & Technology (Deemed-to-be University) is UGC-recognized and NAAC 'A' Grade accredited. Their online BBA program follows all regulatory guidelines, making the degree valid for jobs and higher education globally.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq8">
                                Does an online BBA have value?
                            </button>
                            </h2>
                            <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, it does. Beyond the legal validity, recruiters increasingly value online graduates for their multitasking abilities, digital literacy, and time-management skills. Many students use the flexibility of an online BBA to complete professional certifications or internships simultaneously, which significantly boosts their resume.
                            </div>
                            </div>
                        </div>

                                                <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq9">
                                Which BBA college gives 100% placement in India?
                            </button>
                            </h2>
                            <div id="faq9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                While "100% placement" is a strong claim, several top online universities offer 100% placement assistance. Leading names include:
                                <ul>
                                    <li>Shobhit University</li>
                                    <li>Amity University Online</li>
                                    <li>Manipal University Jaipur (Online Manipal)</li>
                                    <li>IGNOU</li>
                                </ul>
                            </div>
                            </div>
                        </div>

                        
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                            <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq10">
                                Which university is best for an online BBA degree?
                            </button>
                            </h2>
                            <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <p>The "best" depends on your goals:</p>
                                <ul class="bacic-list">
                                    <li>For Job Readiness: Shobhit University for its 1-year paid internship and accounting certifications.</li>
                                    <li>For Global Brand: Amity University Online or Manipal University.</li>
                                    <li>For Affordability: IGNOU.</li>
                                </ul>
                            </div>
                            </div>
                        </div>




                    </div>

                </div>
            </div>
        </div>
    </section> -->




    <div class="section-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>About Us</h2>
                    <p class="text-white mb-3">ICA Edu Skills, India’s leading career-focused training institute,
                        has entered into a landmark strategic alliance as the official skilling partner for Shobhit
                        University, a prestigious NAAC ‘A’ accredited institution. This collaboration is designed to
                        bridge the gap between traditional academic degrees and corporate reality through a
                        "Work-Integrated Learning" model. By merging Shobhit’s academic prestige with ICA’s
                        practical expertise, we are launching a revolutionary BBA in Finance & Accounting that
                        ensures students are job-ready the moment they graduate.</p>
                    <p class="text-white">This initiative goes beyond standard education by empowering students to
                        master critical industry tools like SAP, GST, and TallyPrime while earning their degree. Our
                        shared vision is to dismantle the barriers between education and employment, moving away
                        from theoretical learning toward hands-on, industry-relevant training. We are committed to
                        ensuring that every graduate is not just a degree holder, but a skilled professional fully
                        prepared to lead and excel in the modern finance landscape.</p>
                </div>
                <div class="col-lg-12 mt-3">
                    <a href="#banner-form" class="buy-btn-2">
                        <i class="fa fa-arrow-right"></i>
                        <span>Request a Callback</span>
                    </a>
                    <a href="#pricing-wrapper" class="buy-btn-2">
                        <i class="fa fa-arrow-right"></i>
                        <span>Enroll Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>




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


    <!-- Modal -->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-bottom-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img src="/assets/frontend/degree-course/images/internship-certificate.webp" alt=""
                        class="img-fluid">
                </div>
            </div>
        </div>
    </div>


    <div class="custom-social-bar">
        <!-- Call -->
        <a href="tel:{{ get_theme_setting('mobile') }}" class="social-btn call" title="Call Now">
            <img src="\assets\frontend\images\phone-icon.webp" alt="">
        </a>

        <!-- WhatsApp -->
        <a href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}" target="_blank"
            class="social-btn whatsapp" title="WhatsApp">
            <img src="\assets\frontend\images\whatsapp.webp" alt="">
        </a>

        <!-- Brochure -->
        <a href="#lead-generate-popup" class="social-btn brochure open-popup-link">
            <img src="\assets\frontend\images\download-icon.png" alt="">
        </a>
    </div>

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ url('assets/frontend/js/plugins/jquery.validate.min.js') }}"></script>
    <script src="{{ url('assets/frontend/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/degree-course/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/js/functions.js') }}"></script>
    </div>
</body>

</html>