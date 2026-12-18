<!DOCTYPE HTML>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/frontend/images/favicon.ico') }}">
    <title>{{ isset($contentMain->title)?$contentMain->title:'Accounting and Taxation Courses Online | ICA Edu Skills' }}</title>
    <meta name="description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support.' }}" />
    <meta name="robots" content="index, follow" />
    <link rel="canonical" href="{{url()->current()}}"/>
    <meta name="author" content="ICA Course">
    <meta property="og:locale" content="en_IN" />
	<meta name="p:domain_verify" content="2757c24fbba370f3d146a24c9c17d66a"/>
	<meta name="google-site-verification" content="37KdQ39QcywGtqdFHMds0Q9LCbypRJICjnGKONQbLqU" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="title" content="Accounting and Taxation Courses Online | ICA Edu Skills">
    <meta property="og:locale" content="en_IN" />
    <meta property="og:site_name" content="Institute of Digital & Content Marketing" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title)?$contentMain->title:'Accounting and Taxation Courses Online | ICA Edu Skills' }}" />
    <meta property="og:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support.' }}" />
    <meta property="og:url" content="{{url()->current()}}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:site" content="@IDCM_dmtraining" />
    <meta name="twitter:title" content="{{ isset($contentMain->title)?$contentMain->title:'Accounting and Taxation Courses Online | ICA Edu Skills' }}" />
    <meta name="twitter:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification Best Accounting and Taxation courses Online by India’s No. 1 Vocational Training Institute. Courses with Triple Certification & 100% Placement Support. 100% Placement Support.' }}" />
    <meta name="twitter:creator" content="@IDCM_dmtraining" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="2 minute" />
    
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-NDKPWTPM');</script>
    <!-- End Google Tag Manager -->
    <!-- Fonts and Styles -->
    
    <link rel="icon" href="https://www.icacourse.in/wp-admin/images/favicon/favicon.ico" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/datepicker/1.0.10/datepicker.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/video.js/7.10.2/video-js.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link href='https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/min/dropzone.min.css?ver=6.8.2' rel='stylesheet' />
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
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-NDKPWTPM"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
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
                                <a target="_blank" href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </li>
                            <li style="margin-right: 20px;">
                                <a target="_blank" href="https://www.instagram.com/icaeduskills_onlinecourse/">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            </li>
                            <li style="margin-right: 20px;">
                                <a target="_blank" href="https://www.linkedin.com/showcase/ica-edu-skills-online-course/">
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
                        <a href="javascript:void(0)" class="thm-btn-border bg-white btn-rectangle" >
                        @else
                        <a href="{{ route('page-view','courses') }}" class="thm-btn-border bg-white btn-rectangle" >
                        @endif
                        <span class="icon-list"><i class="fal fa-list"></i></span> Courses</a>
                        <ul class="sub-menu desktop-menu">
                            @foreach($courseTypes as $courseType)
                            <li data-id="category-accounting-courses">
                                <a target="_blank" href="{{ route('category',$courseType->slug) }}">{{ $courseType->name }}</a>
                            </li>
                            @endforeach                      
                        </ul>
                    </div>
                    <!-- Navigation Start -->
                    <div class="menu-header-menu-container">
                        <ul id="accordion" class="main-menu">
                            @foreach($primaryMenu as $key => $menuItem)
                            <li class="menu-item"><a target="_blank" href="{{ url($menuItem['url']) }}">{{ $menuItem['name'] }}</a></li>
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
            <form id="leadCaptureForm" class="" action="{{ route('ad-page-capture-lead')}}" method="post" >
                @csrf
                @include('common.leadCaptureFormField')
            </form>
        </div>
        <div class="owl-carousel hero-carousel">
            <div class="hero-slide" style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                <div class="hero-overlay"></div>

                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course-v2/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text">
                            <h1 class="mt-4">DON'T JUST EARN A DEGREE</h1>
                            <h2>GRADUATE AND GAIN EXPERIENCE</h2>

                            <p class="hero-desc">A 3-year BBA featuring a full year of paid internship experience. Gain industry-recognized mastery in SAP, GST, and Tally, with placement support to launch your professional journey.</p>
                            <div class="hero-logos">
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/naac-icon.webp" alt="" class="img-fluid rounded-4">
                                    <p>NAAC Accredited</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/aicte-icon.webp" alt="" class="img-fluid rounded-4">    
                                    <p>AICTE Approved</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/banner-3ed-icon.webp" alt="" class="img-fluid rounded-4">
                                    <p>UGC DEB Approved</p>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-5 d-lg-none d-block">
                            <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow d-none d-lg-block" id="banner-form">
                                <span class="hero-badge">Start earning while you learn</span>
                                <h4>Admission started</h4>
                                <form id="leadCaptureForm" class="" action="{{ route('ad-page-capture-lead')}}" method="post" >
                                    @csrf
                                    @include('common.leadCaptureFormField')
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Duplicate slide 4 times -->
            <div class="hero-slide" style="background-image:url('/assets/frontend/degree-course-v2/images/2nd-banner.webp');">
                <div class="hero-overlay"></div>

                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course-v2/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text">

                            <h1 class="mt-lg-5 mt-2">Forget boring lectures</h1> 
                            <h2>Gain real world software expertise</h2>
                            <p class="hero-desc">Move beyond textbooks with India’s most advanced simulation-based curriculum designed for the modern finance professional.</p>

                            <ul class="bacic-list">
                                <li class="text-white fw-semibold"><i class="fa fa-long-arrow-right me-2 text-white"></i>90% Practical Learning</li>
                                <li class="text-white fw-semibold"><i class="fa fa-long-arrow-right me-2 text-white"></i>Simulation Based Training</li>
                                <li class="text-white fw-semibold"><i class="fa fa-long-arrow-right me-2 text-white"></i>Zero Irrelevant Subjects</li>
                            </ul>

                            <div class="hero-logos">
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/tally-prime-icon.webp" alt="" class="img-fluid rounded-4">
                                    <p>Tally Prime</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/sap-icon.webp" alt="" class="img-fluid rounded-4">    
                                    <p>SAP</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/zoho-books.webp" alt="" class="img-fluid rounded-4">
                                    <p>Zoho Books</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/excel-Logo.webp" alt="" class="img-fluid rounded-4">
                                    <p>Adv Excel</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course-v2/images/msoffice.webp" alt="" class="img-fluid rounded-4">
                                    <p>Ms Office</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- <div class="hero-slide" style="background-image:url('/assets/frontend/degree-course-v2/images/3nd-banner.jpg');">
                <div class="hero-overlay"></div>
                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course-v2/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text">
                            <h1 class="mt-lg-5 mt-2">India’s <span class="number">1</span>st Paid Internship</h1>
                            <h2>Apply now to earn a steady stipend</h2>
                            <p class="text-white">Join India’s only BBA that includes a 1-year paid internship at a reputed CA firm. Graduate with 12 months of experience and a resume that stands out from the crowd. </p>
                            <div class="row">
                                <div class="col-lg-6 col-12 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/bitmap-img.webp" alt="" class="img-fluid rounded-4">
                                    <h4 class="text-white fs-6 fw-medium mt-3">Internship Certification by CA Firm</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- <div class="hero-slide" style="background-image:url('/assets/frontend/degree-course-v2/images/4nd-banner.jpg');">
                <div class="hero-overlay"></div>
                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course-v2/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text">
                            <h1 class="mt-5">Will You Be Employable?</h1>
                            <h2>Break the No-Job Cycle!</h2>
                            <p class="hero-desc">Relax. With our Any Time Job Card, you get a 100% Job Guarantee. We don't stop until your appointment letter is signed and delivered in your hands.</p>
                            <div class="row">
                                <div class="col-lg-6 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/atj-front.png" alt="" class="img-fluid rounded-4">
                                    <h4 class="text-white fs-6 fw-medium mt-3">Any Time Job Card</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- <div class="hero-slide" style="background-image:url('/assets/frontend/degree-course-v2/images/slider-image2.webp');">
                <div class="hero-overlay"></div>
                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course-v2/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text">
                            <h1 class="mt-lg-5 mt-2">Is A Plain Degree Enough </h1>
                            <h2>To Survive In The Age Of AI?</h2>
                            <p class="hero-desc">Get a UGC-Recognized BBA Degree backed by 4 Professional Certifications and Software Mastery that employers actually value.</p>
                            <div class="row">
                                <div class="col-lg-3 col-6 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/cia-plus-certificate.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                    <h4 class="text-white fs-6 fw-medium mt-3">ICA + NSDC Certificate</h4>
                                </div>
                                <div class="col-lg-3 col-6 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                    <h4 class="text-white fs-6 fw-medium mt-3">ZOHO Training Shop Certification</h4>
                                </div>

                                <div class="col-lg-3 col-6 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/sap-certificate.png" alt="" class="img-fluid rounded-4 banner-certificate">
                                    <h4 class="text-white fs-6 fw-medium mt-3">SAP FICO Certificate</h4>
                                </div>
                                <div class="col-lg-3 col-6 text-center">
                                    <img src="/assets/frontend/degree-course-v2/images/bitmap-img.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                    <h4 class="text-white fs-6 fw-medium mt-3">Internship Certification by CA Firm</h4>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div> -->
        </div>
    </section>

   

    <!-- <div class="section section-h-feature">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="d-lg-flex">
                        <div class="feature-box rounded-start border-end-0 w-100 w-lg-25">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="/assets/frontend/degree-course-v2/images/internship.webp" alt="...">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5>1 YEAR</h5>
                                    <p class="text-withe">Paid Internship</p>
                                </div>
                            </div>
                        </div>    
                        <div class="feature-box border-end-0 w-100 w-lg-25">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="/assets/frontend/degree-course-v2/images/responsibility.webp" alt="...">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5>90%</h5>
                                    <p class="text-withe">Practical Training</p>
                                </div>
                            </div>
                        </div>    
                        <div class="feature-box rounded-end w-100 w-lg-25">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <img src="/assets/frontend/degree-course-v2/images/certificate.webp" alt="...">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5>4</h5>
                                    <p class="text-withe">Certifications</p>
                                </div>
                            </div>
                        </div>    
                    </div>
                </div>
            </div>
        </div>
    </div> -->


    <div class="section section-pade-internship" id="benefits">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                1-Year Paid Internship <span class="right-link">Learn More</span>
                            </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>With this 1-year paid internship, you’re not just a student, you’re a professional from day one. It’s the perfect way to build your resume and get a steady paycheck while you are still pursuing your degree. You get the security of a long-term role and the financial freedom to support your growth.</p>
                                    <div class="row">
                                        <div class="col-lg-3 col-12 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/bitmap-img.webp" alt="" class="img-fluid rounded-4">
                                            <h4 class="text-black fs-6 fw-medium mt-3">Internship Certification by CA Firm</h4>
                                        </div>
                                    </div>
                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn" target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                90% Practical Training <span class="right-link">Learn More</span>
                            </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Let’s be honest: nobody likes sitting through hours of dry lectures. That’s why we flip the script and spend 90% of the time on computer based training. You’ll be diving into real-world projects and using the actual tools the professionals use.</p>


                                    <div class="hero-logos-2 mb-5">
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
                                    </div>



                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn" target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                4 Certifications <span class="right-link">Learn More</span>
                            </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>We want your resume to stand out from the crowd, so we give four credentials. You’ll earn an ICA certificate partnered with NSDC and a Zoho Training Shop certificate to prove your tech-savviness. You’ll also get an official SAP FICO certificate (as we’re officially partnered with SAP) and a professional internship certificate from a CA firm. It’s everything you need to show employers you’ve been trained by the best.</p>
                                    <div class="row">
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/cia-plus-certificate.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">ICA + NSDC Certificate</h4>
                                        </div>
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">ZOHO Training Shop Certification</h4>
                                        </div>

                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/sap-certificate.png" alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">SAP FICO Certificate</h4>
                                        </div>
                                        <div class="col-lg-3 col-6 text-center">
                                            <img src="/assets/frontend/degree-course-v2/images/bitmap-img.webp" alt="" class="img-fluid rounded-4 banner-certificate">
                                            <h4 class="text-black fs-6 fw-medium mt-3">Internship Certification by CA Firm</h4>
                                        </div>
                                    </div>
                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn" target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="section section-works">
        <div class="container">
            <div class="training-process-bar mt-5">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <h2>Career Ready</h2>
                        <h3>Why This <span class="fw-bold">BBA Works</span> For You</h3>
                    </div>
                </div>
                <div class="row mt-5">
                    <div class="col-lg-3">
                        <div class="process-box">
                            <h4>Practical <br>Skill</h4>
                            <div class="line"></div>
                            <img src="/assets/frontend/degree-course-v2/images/practical-skill.svg" alt="" class="img-fluid mb-5 mt-3">
                            <p>Master high-demand tools like SAP, GST, and TallyPrime daily.</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="process-box mt-lg-5">
                            <h4>No Irrelevant <br>Subjects</h4>
                            <div class="line"></div>
                            <img src="/assets/frontend/degree-course-v2/images/irrelevant-subjects.svg" alt="" class="img-fluid mb-5 mt-3">
                            <p>Study only what the modern corporate world actually requires</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="process-box">
                            <h4>1-Year Paid <br>Internship</h4>
                            <div class="line"></div>
                            <img src="/assets/frontend/degree-course-v2/images/internship.svg" alt="" class="img-fluid mb-5 mt-3">
                            <p>Gain professional experience while earning a monthly stipend</p>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="process-box mt-lg-5">
                            <h4>No Additional <br>Study</h4>
                            <div class="line"></div>
                            <img src="/assets/frontend/degree-course-v2/images/additional.svg" alt="" class="img-fluid mb-5 mt-3">
                            <p>Graduate fully certified without needing extra coaching.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->


    <!-- <div class="section-benefit">
        <img src="/assets/frontend/degree-course-v2/images/benefit-left.webp" alt="" class="benefit-side-image d-none d-lg-block">
        <img src="/assets/frontend/degree-course-v2/images/benefit-right.webp" alt="" class="benefit-side-image2 d-none d-lg-block">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7 my-4 text-center">
                    <h2 class="text-white">Why This BBA Works For You</h2>
                    <div class="benefit-wrapper">
                        <table class="benefit-table">
                            <tr>
                                <td class="text-center">PRACTICAL SKILL</td>
                                <td class="benefit-plus-col"></td>
                                <td class="text-center">NO IRRELEVANT SUBJECTS</td>
                            </tr>
                            <tr>
                                <td class="text-center">1 year Paid INTERNSHIP</td>
                                <td class="benefit-plus-col"></td>
                                <td>NO ADDITIONAL STUDY</td>
                            </tr>
                            <tr>
                                <td class="text-center">100% JOB Guarantee</td>
                                <td class="benefit-plus-col"></td>
                                <td>NO TUITION</td>
                            </tr>                            
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> -->


    <!-- <div class="section-bba-syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="fs-1 text-center mb-5">Skills Covered in Syllabus</h2>
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button fs-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                Certificate
                            </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                <div class="accordion-body p-5">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 1</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Business Computer Applications</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Financial Accounting</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>TallyPrime</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Business Communication</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Virtual Office Project & Live Project</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 2</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Advanced MS Excel</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Accounts Finalisation & Ratio Analysis</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Direct Tax with Simulation</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>GST with Simulation</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>AI Tools in Accounts & Finance</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button fs-3 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                Diploma
                            </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                <div class="accordion-body p-5">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 3</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Accounting with ERP Software</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Banking & Auditing</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Data Analytics Tools</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Indian Accounting Standards</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>MCA (Including XBRL & LLP)</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 4</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Cost Accounting</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Business Finance</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Business Laws</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Micro Economics</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Principles of Management</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading4">
                            <button class="accordion-button fs-3 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                Degree
                            </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#accordionExample">
                                <div class="accordion-body p-5">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 5</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Entrepreneurship</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Internship / Project by CA Firm</li>
                                            </ul>
                                        </div>
                                        <div class="col-lg-6">
                                            <h4 class="semester-heading">Semester 6</h4>
                                            <ul class="semester-list">
                                                <li><i class="fa fa-arrow-circle-right"></i>Business Ethics & Corporate Governance</li>
                                                <li><i class="fa fa-arrow-circle-right"></i>Internship / Project by CA Firm</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> -->


    <div class="section-syllabus-bar position-relative" id="syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2>Skills Covered in Syllabus</h2>
                </div>
            </div>
            <div class="syllabus-wrapper">
                <!-- <h4>Certificate</h4> -->
                <table class="curriculum-table table-responsive mb-0">
                    <!-- SEM 1 -->
                    <tr>
                        <td class="sem-col"><span>Semester 1</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Computer Applications</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/business-computer-applications.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Financial Accounting</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/financial-accounting.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>TallyPrime</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/tally.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Communication</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ai-interview.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Virtual Office Project & Live Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/live-project.webp" alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box">Certificate</div>
                        </td> -->
                    </tr>
                    <!-- SEM 2 -->
                    <tr>
                        <td class="sem-col"><span>Semester 2</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Advanced MS Excel</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Accounts Finalisation & Ratio Analysis</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/accountiont-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Direct Tax with Simulation</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/itr.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>GST with Simulation</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/gst-icon.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>AI Tools in Accounts & Finance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/artificial-intelligence-icon.webp" alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 3 -->
                </table>
                <!-- <h4>Diploma</h4> -->
                <table class="curriculum-table table-responsive mb-0">
                    <tr>
                        <td class="sem-col"><span>Semester 3</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Accounting with ERP Software</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/zoho-icon.webp" alt=""></span></li>
                            <li><span><span class="tick">✔</span>Banking & Auditing</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/banking-auditing.webp" alt=""></span></li>
                            <li><span><span class="tick">✔</span>Data Analytics Tools</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/power-bi.webp" alt=""></span></li>
                            <li><span><span class="tick">✔</span>Indian Accounting Standards</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/excel-icon.webp" alt=""></span></li>
                            <li><span><span class="tick">✔</span>MCA (Including XBRL & LLP)</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/accounting-standards.webp" alt=""></span></li>
                        </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box">Diploma</div>
                        </td> -->
                    </tr>
                    <!-- SEM 4 -->
                    <tr>
                        <td class="sem-col"><span>Semester 4</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Cost Accounting</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/cost-accounting.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Finance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/finances.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Laws</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/business-laws.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Micro Economics</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/economics.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Principles of Management</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/management.webp" alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 5 -->
                </table>
                <!-- <h4>Degree</h4> -->
                <table class="curriculum-table table-responsive mb-0">    
                    <tr>
                        <td class="sem-col"><span>Semester 5</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Entrepreneurship</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 6 -->
                    <tr>
                        <td class="sem-col"><span>Semester 6</span></td>
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Ethics & Corporate Governance</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/internship-icon-2.webp" alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img src="/assets/frontend/degree-course-v2/images/ca-icon-2.webp" alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box-2">Degree</div>
                        </td> -->
                    </tr>
                </table>
            </div>
            <div class="row justify-content-center align-items-center">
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
                    <p class="bg-white text-black p-4 rounded-4 text-center mb-0">You can exit after completing any level, be it a certificate, a diploma or a degree level. In compliance with UGC guidelines, all academic credits are deposited into the Academic Bank of Credits (ABC), a Government of India initiative established under the National Education Policy (NEP) 2020.</p>
                </div>
            </div>
        </div>
    </div>



    <!-- <section class="section-smart bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="traditional-bg">
                        <img src="/assets/frontend/degree-course-v2/images/traditional.svg" alt="" class="img-fluid rounded-4">
                    </div>
                </div>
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
                                
                                <tr>
                                    <td style="border-right: transparent;">AI Integration</td>
                                    <td class="text-center" style="border-right: transparent; border-left: transparent;" class="check">✓</td>
                                    <td style="border-left: transparent;" class="question text-danger">x</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="university-header">
                        <div class="uni-pill active">Shobhit University</div>
                        <div class="uni-pill">Others University</div>
                    </div>
                    
                    <div class="usage-wrapper">

                        <div class="usage-bar">
                            <div class="usage-label">Computer Usage</div>
                            <div class="usage-progress">
                                <div class="usage-main">90%</div>
                                <div class="usage-rest">10%</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">Content Updated Every Year</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">?</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">Industry Experienced Faculty Members</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">x</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">Simulation for Practice</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">x</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">1 Year Paid Internship</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">x</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">PAN India Placement Support</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">x</div>
                            </div>
                        </div>

                        <div class="usage-bar">
                            <div class="usage-label">AI Integration</div>
                            <div class="usage-progress">
                                <div class="usage-main">✓</div>
                                <div class="usage-rest">x</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->


    <section class="industry-standard">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="mb-5">Here is what you’ll get after you commit to <span>Shobhit University</span> industry standard skills that traditional degrees miss…</h2>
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
                            <td>1 Year Internship</td>
                            <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                            <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                        </tr>

                        <tr>
                            <td>PAN India Placement Support</td>
                            <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                            <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                        </tr>

                        <tr>
                            <td>No Tuition Fees</td>
                            <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                            <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                        </tr>

                        <tr>
                            <td>AI</td>
                            <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                            <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                        </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>    
    </section>


    <!-- <div class="section-syllabus-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2>Skills Covered in Syllabus</h2>
                </div>
            </div>
            <div class="syllabus-wrapper">
                <table class="curriculum-table table-responsive">
                    
                    <tr>
                        <td class="sem-col"><span>Sem-1</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Business Computer Applications</span><span class="tool">Ms Office</span></li>
                            <li><span><span class="tick">✔</span>Financial Accounting</span><span class="tool">Financial Accounting</span></li>
                            <li><span><span class="tick">✔</span>TallyPrime</span><span class="tool">TallyPrime</span></li>
                            <li><span><span class="tick">✔</span>Business Communication</span><span class="tool">Interview</span></li>
                            <li><span><span class="tick">✔</span>Virtual Office Project & Live Project</span><span class="tool">Live Project</span></li>
                        </ul>
                        </td>
                        <td class="award-col">
                        <div class="award-box">Certificate</div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td class="sem-col"><span>Sem-2</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Advanced MS Excel</span><span class="tool">Excel</span></li>
                            <li><span><span class="tick">✔</span>Accounts Finalisation & Ratio Analysis</span><span class="tool">Accounting</span></li>
                            <li><span><span class="tick">✔</span>Direct Tax with Simulation</span><span class="tool">TDS/ITR</span></li>
                            <li><span><span class="tick">✔</span>GST with Simulation</span><span class="tool">GST</span></li>
                            <li><span><span class="tick">✔</span>AI Tools in Accounts & Finance</span><span class="tool">AI</span></li>
                        </ul>
                        </td>
                        <td class="award-col"></td>
                    </tr>
                    
                    <tr>
                        <td class="sem-col"><span>Sem-3</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Accounting with ERP Software</span><span class="tool">SAP</span></li>
                            <li><span><span class="tick">✔</span>Banking & Auditing</span><span class="tool">Banking Auditing</span></li>
                            <li><span><span class="tick">✔</span>Data Analytics Tools</span><span class="tool">Power BI</span></li>
                            <li><span><span class="tick">✔</span>Indian Accounting Standards</span><span class="tool">Accounting Standards</span></li>
                            <li><span><span class="tick">✔</span>MCA (Including XBRL & LLP)</span><span class="tool">XBRL</span></li>
                        </ul>
                        </td>
                        <td class="award-col">
                        <div class="award-box">Diploma</div>
                        </td>
                    </tr>
                    
                    <tr>
                        <td class="sem-col"><span>Sem-4</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Cost Accounting</span><span class="tool">Cost Accounting</span></li>
                            <li><span><span class="tick">✔</span>Business Finance</span><span class="tool">Finance</span></li>
                            <li><span><span class="tick">✔</span>Business Laws</span><span class="tool">Business Law</span></li>
                            <li><span><span class="tick">✔</span>Micro Economics</span><span class="tool">Economics</span></li>
                            <li><span><span class="tick">✔</span>Principles of Management</span><span class="tool">Management</span></li>
                        </ul>
                        </td>
                        <td class="award-col"></td>
                    </tr>
                    
                    <tr>
                        <td class="sem-col"><span>Sem-5</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Entrepreneurship</span><span class="tool">Internship</span></li>
                            <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool">by CA</span></li>
                        </ul>
                        </td>
                        <td class="award-col"></td>
                    </tr>
                    
                    <tr>
                        <td class="sem-col"><span>Sem-6</span></td>
                        <td class="subject-col">
                        <ul class="subject-list">
                            <li><span><span class="tick">✔</span>Business Ethics & Corporate Governance</span><span class="tool">Internship</span></li>
                            <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool">by CA</span></li>
                        </ul>
                        </td>
                        <td class="award-col">
                            <div class="award-box-2">Degree</div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div> -->
    

    <!-- <div class="section-syllabus">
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
    </div> -->

    <!-- <div class="section-career">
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
                        <img src="/assets/frontend/degree-course-v2/images/ai-img-soft.svg" alt="" class="img-fluid rounded-4">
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
    </div>     -->

    <!-- <div class="section-internship">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="row justify-content-center align-items-center mb-5">
                        <div class="col-lg-5 text-center">
                            <h3 class="fs-4 fw-light my-1 text-white"><span class="fw-bold">INDUSTRY PRACTICES</h3>
                        </div>
                        <div class="col-lg-2 text-center ">
                            <img src="/assets/frontend/degree-course-v2/images/plus-img.svg" alt="" class="my-1" style="width: 43px;">
                        </div>
                        <div class="col-lg-5 text-center">
                            <h3 class="fs-4 fw-light my-1 text-white"><span class="fw-bold">STIPEND ALSO</h3>
                        </div>
                    </div>
                    <img src="/assets/frontend/degree-course-v2/images/internship-certificate.webp" alt="" class="img-fluid rounded-4 mb-5">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="ri-arrow-right-up-line"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div> -->

    <div class="section-certifications" id="certifications">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-6 text-center">
                    <h2 class="fs-1 section-heading fw-light">4 INDUSTRY <span class="fw-bold">RECOGNISED CERTIFICATIONS WITH BВА</span></h3>
                </div>  
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/cia-plus-certificate.webp" class="cert-popup">
                        <img src="/assets/frontend/degree-course-v2/images/cia-plus-certificate.webp" alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp" class="cert-popup">
                        <img src="/assets/frontend/degree-course-v2/images/zoho-books-certification.webp" alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/sap-certificate.png" class="cert-popup">
                        <img src="/assets/frontend/degree-course-v2/images/sap-certificate.png" alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course-v2/images/bitmap-img.webp" class="cert-popup">
                        <img src="/assets/frontend/degree-course-v2/images/bitmap-img.webp" alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>
                <div class="col-12 text-center">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="fa fa-arrow-right"></i>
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
            <div class="row">
                <div class="col-lg-6 my-lg-0 my-4">
                    <img src="https://www.icajobguarantee.com/assets/img/awards-recognition.png" alt="ICA Edu Skills: Awards &amp; Recognition" class="img-fluid rounded-2">
                </div>
                <div class="col-lg-6">
                    <div class="row g-4 popup-gallery">
                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course-v2/images/3-asia education.webp" title="Outstanding Achievement Award">
                                    <img src="/assets/frontend/degree-course-v2/images/3-asia education.webp" alt="Award 1 Thumbnail">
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
                                <a href="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" title="Top Performer 2025">
                                    <img src="/assets/frontend/degree-course-v2/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp" alt="Award 4 Thumbnail">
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
                            <img src="/assets/frontend/degree-course-v2/images/logo-1.webp" alt="Placeholder Image 1" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-2.webp" alt="Placeholder Image 2" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-3.webp" alt="Placeholder Image 3" class="img-fluid">
                        </div>                        
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-5.webp" alt="Placeholder Image 4" class="img-fluid">
                        </div>
                        <div class="col-auto">
                            <img src="/assets/frontend/degree-course-v2/images/logo-4.webp" alt="Placeholder Image 4" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>



    


    


    <section class="faq-section" id="FAQ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="faq-tag">🎓 QUICK ANSWERS</div>
                        <h2 class="faq-title">Frequently Asked Questions</h2>

                    <div class="accordion" id="faqAccordion">

                        <!-- 1 -->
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

                        <!-- 2 -->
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

                        <!-- 3 -->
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

                        <!-- 4 -->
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

                        <!-- 5 -->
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


                        
                        <!-- FAQ 1 -->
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

                        <!-- FAQ 2 -->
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

                        <!-- FAQ 3 -->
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

                        <!-- FAQ 4 -->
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

                        <!-- FAQ 5 -->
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

                        <!-- FAQ 6 -->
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

                        <!-- FAQ 7 -->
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

                        <!-- FAQ 8 -->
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

                        <!-- FAQ 9 -->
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

                        <!-- FAQ 10 -->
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
    </section>




    <div class="section-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>About Us</h2>
                        <p class="text-white mb-3">ICA Edu Skills, India’s leading career-focused training institute, has entered into a landmark strategic alliance as the official skilling partner for Shobhit University, a prestigious NAAC ‘A’ accredited institution. This collaboration is designed to bridge the gap between traditional academic degrees and corporate reality through a "Work-Integrated Learning" model. By merging Shobhit’s academic prestige with ICA’s practical expertise, we are launching a revolutionary BBA in Finance & Accounting that ensures students are job-ready the moment they graduate.</p>
                        <p class="text-white">This initiative goes beyond standard education by empowering students to master critical industry tools like SAP, GST, and TallyPrime while earning their degree. Our shared vision is to dismantle the barriers between education and employment, moving away from theoretical learning toward hands-on, industry-relevant training. We are committed to ensuring that every graduate is not just a degree holder, but a skilled professional fully prepared to lead and excel in the modern finance landscape.</p>
                </div>
            </div>
        </div>
    </div>


    <div class="whatsapp-bar-fixd-screen d-none d-lg-block">
        <a href="https://api.whatsapp.com/send?phone=9831724858">
            <img src="\assets\frontend\images\whatsapp.webp" alt="">
        </a>
    </div>
    
    @if(check_device("mobile"))
<div class="footer-menu">
    <ul>
        <li><a href="{{ route('website') }}"><i class="fas fa-home"></i></a></li>
        <li><a href="{{ route('page-view','courses') }}"><i class="fal fa-book"></i></a></li>
        <li><a href="{{ route('page-view','cart') }}" class="product-bag-icon">
            <i class="fal fa-shopping-bag"></i> 
                <span class="header_cart-items"> 
                    {{ count($cartItems) }}                   
                </span>
            </a>
        </li>
        <li><a href="https://api.whatsapp.com/send?phone={{ get_theme_setting('whatsapp') }}"><i class="fab fa-whatsapp text-green"></i></a></li>
        <li><a href="#" class="head_trigger mobile_trigger" ><i class="fas fa-bars"></i></a></li>
    </ul>
</div>
@endif


<div class="call-bar-fixd-screen">
    <a href="tel:{{ get_theme_setting('mobile') }}">
        <i class="fa fa-solid fa-phone"></i>
    </a>
</div>


<footer class="footer bg-thm-color-one style_2 style_3" style="background-image:url(/assets/frontend/images/elements/element_18.png);">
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
                                <a target="_blank" href="https://goo.gl/maps/txdRDtPS75qvoB2QA">Unit No. ECSL1401, EcoCentre Business Park, EM Block, Sector V, Salt Lake, Kolkata, West Bengal 700091</a>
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
                                <a target="_blank" href="https://www.linkedin.com/showcase/ica-edu-skills-online-course/">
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
                            <li> <a href="/category/job-assurance-courses"> Job Assured Course </a>  </li>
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
                                <a href="https://www.icajobguarantee.com/courses/accounting-course-cia" target="_blank"> Accounting Course (Offline) </a>
                            </li>
                            <li> 
                                <a href="https://www.icajobguarantee.com/courses/sap-fico-course" target="_blank"> Sap Fico Course (Offline) </a>
                            </li>
                            <li> 
                                <a href="https://www.icajobguarantee.com/courses/tallyprime-gst-course" target="_blank"> Tally Prime Course (Offline) </a>
                            </li>
                            <li> 
                                <a href="https://www.icajobguarantee.com/courses/microsoft-office-course" target="_blank"> MS Office Course (Offline) </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="ft_widget ft_menu xs-text-center">
                        <h6 class="ft-title">About Us</h6>
                        <ul>
                            <li> <a href="/about-us"> Our Story </a></li>
                            <li> <a href="{{ route('page-view','courses') }}"> Courses </a></li>
                            <li> <a href="/blog/"> Blog </a></li>
                            <li> <a href="/contact-us"> Contact Us </a></li>								
                            <li> <a href="/privacy-policy" > Privacy Policy </a>  </li>
                            <li> <a href="/terms-conditions" > Terms & Conditions </a>  </li>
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
    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (isset($contentMain->enable_otp))?$contentMain->enable_otp:get_theme_setting('enable_otp') }}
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
    <script src="{{ url('assets/frontend/degree-course/js/custom.js') }}"></script>
    <script src="{{ url('assets/frontend/js/functions.js') }}"></script>
</div>
</body>
</html>