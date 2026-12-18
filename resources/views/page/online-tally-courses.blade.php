@extends('layouts.main')
@section('content')
    <section class="banner-inner">
        <div class="container">
            <!-- <div class="inner-left"><img src="assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
            <div class="inner-right"><img src="assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
            <div class="inner-top"><img src="assets/frontend/images/top.svg" alt="" class="img-fluid"></div>
            <div class="inner-animation"><img src="assets/frontend/images/page-header-shape-2.png" alt="" class="img-fluid"></div>
            <div class="inner-bottom"><img src="assets/frontend/images/bottom.svg" alt="" class="img-fluid"></div> -->
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="row justify-content-between align-items-center">
                        <div class="col-lg-6">
                            <div class="page_breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb mb-0">
                                        <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a>
                                        </li>
                                        <li class="breadcrumb-item active text-white" aria-current="page">
                                            {{ $contentMain->name }}</li>
                                    </ol>
                                </nav>
                            </div>
                            <h1 class="page_title mb-3">{{ $contentMain->name }}</h1>
                            <p class="text-white">Explore tally combo courses online with ICA Edu Skills. TallyPrime paired
                                with GST, Payroll, Business Accounting, MS Office, and Power BI. Live Hinglish classes, NSDC
                                certification, and placement assistance via 70,000+ employers. No prior knowledge required.
                            </p>
                            <ul class="banner-list mb-4">
                                <li>NSDC Certified</li>
                                <li>Live Classes</li>
                                <li>Placement Assist</li>
                                <li>27+ Years Brand</li>
                            </ul>

                        </div>

                        <div class="col-lg-5">
                            <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow"
                                id="banner-form">
                                <!-- <span class="hero-badge">Start earning while you learn</span> -->
                                <h4>No payment. No commitment <br>Book Your Free Tally Demo Class</h4>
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
        </div>
    </section>
    <section class="page-counter-wrapper">
        <div class="container">
            <div class="row row-cols-1 row-cols-md-4 g-2">
                <div class="col">
                    <div class="counter-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/businessman-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="text">
                            <h3 class="counter1 mb-0">70k</h3>
                            <p class="mb-0">Employer Network</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="counter-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/years-training-icon.webp')}}" alt="img"
                                class="image-fit">
                        </div>
                        <div class="text">
                            <h3 class="counter1 mb-0">27+</h3>
                            <p class="mb-0">Years Training</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="counter-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/review-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="text">
                            <h3 class="counter1 mb-0">4.8</h3>
                            <p class="mb-0">3,000+ google reviews</p>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="counter-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/certificate-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="text">
                            <h3 class="counter1 mb-0">NSDC</h3>
                            <p class="mb-0">Govt. Recognised</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 mt-5">
                    <div class="bottom-right text-center">
                        <a href="#banner-form" class="enroll-btn mt-3 mt-lg-0">Book Your Free Counselling Session</a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="section" id="courses-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 aos-init" data-aos="fade-up" data-aos-delay="">
                    <h3 class="title">Explore the <span class="curve-text">Best Online Tally</span> Courses</h3>
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('page-view', 'courses') }}" target="_blank"
                        class="thm-btn bg-thm-color-two thm-color-two-shadow mr-4 mb-4">View All <i
                            class="fal fa-chevron-right ml-2"></i></a>
                </div>
            </div>
            @include('common.courses')
        </div>
    </section>


    <section class="section-why-learn-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2>Why Learn an Online Tally Course from ICA?</h2>
                    <h3>What makes us different from Udemy, YouTube, or Tally Education</h3>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/certificate-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>ICA + NSDC Certified</h4>
                            <p>ICA is NSDC-approved. Your Tally certificate carries official government recognition.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/online-learning.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Live Hinglish Classes</h4>
                            <p>Live Hinglish classes with a real instructor. Ask questions, get answers, no recordings.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/businessman-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>70k+ Employer Network</h4>
                            <p>Largest employer base in India. Direct placement assistance included.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/placement-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Placement Assistance</h4>
                            <p>Resume help, interview prep, job referrals and employer connect included.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/online-learning-icon.webp')}}" alt="img"
                                class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Practical Training</h4>
                            <p>Real accounting scenarios, GST entries, payroll, and inventory. No dummy data, ever.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center why-learn-bar">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/images/calendar-icon.webp')}}" alt="img" class="image-fit">
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Flexible Schedules</h4>
                            <p>Morning, evening, weekend, or self-paced batches. Learn when it suits you best.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="bottom-right text-center">
                        <a href="#banner-form" class="enroll-btn bg-white text-dark mt-3 mt-lg-0">
                            Reserve Your Seat
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="section-working-professionals-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 text-center">
                    <h2>Who Is This Online Tally Course For?</h2>
                    <h3>To join this course, candidates must have completed Class 12 or be pursuing/completed graduation. A
                        desktop or laptop with stable internet is required for practical classes. All applicants must also
                        clear the ICA's Common Entry Test (CET) to confirm admission.</h3>
                </div>
                <div class="col-lg-4">
                    <div class="working-professionals-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/graduating-student.webp')}}" alt="..."
                                class="img-fluid">
                        </div>
                        <h3>Commerce Students</h3>
                        <p>Class 12/B.Com graduates who want job-ready accounting software skills before entering the
                            workforce.</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="working-professionals-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/working-professionals-icon.webp')}}" alt="..."
                                class="img-fluid">
                        </div>
                        <h3>Working Professionals</h3>
                        <p>Accountants, finance staff, or business owners who want to upskill with GST, TDS, and Payroll in
                            TallyPrime</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="working-professionals-bar">
                        <div class="icon-bar">
                            <img src="{{ url('assets/frontend/images/job-seekers.webp')}}" alt="..." class="img-fluid">
                        </div>
                        <h3>Job Seekers</h3>
                        <p>Candidates targeting accounts executive, Tally operator, or GST practitioner roles in SMEs and
                            corporates.</p>
                    </div>
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="bottom-right text-center">
                        <a href="#banner-form" class="enroll-btn mt-3 mt-lg-0">
                            Get Your Free Demo Class
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="section-certifications-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-4">
                    <h2>Online Tally Course Certification</h2>
                    <p>Get certified by the National Skill Development Corporation (NSDC) through ICA and unlock real
                        careers in accounting and finance. Our Tally combo courses build job-ready skills fast. Invest in
                        your future and enroll in ICA's Online Tally Course today. </p>
                </div>
                <div class="col-lg-8 col-md-6 mb-4">
                    <div class="certificate-bar">
                        <div class="certificate-img">
                            <img src="{{ url('/assets/frontend/images/accounting/cia-certificate-sample.jpg')}}" alt=""
                                class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- <section class="section-career-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2>Career After Online Tally Course</h2>
                    <h3 class="fs-6">Average starting salary: 2.5-5 LPA - Placement assistance via 70,000+ employer network</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    <div class="careers-wrapper">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                        <h4>Accounts Executive</h4>
                        <h5>2.5-4 LPA</h5>
                        <h6>Most common High demand</h6>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="careers-wrapper">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                        <h4>GST Practitioner</h4>
                        <h5>3-5 LPA</h5>
                        <h6>Post-GST-Growing fast</h6>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="careers-wrapper">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                        <h4>Payroll Manager</h4>
                        <h5>3.5-6 LPA</h5>
                        <h6>HR + Finance hybrid role</h6>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="careers-wrapper">
                        <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                        <h4>Tally Operator</h4>
                        <h5>2-3.5 LPA</h5>
                        <h6>Entry-level-High volume</h6>
                    </div>
                </div>
            </div>
        </div>
    </section> -->




    <section class="section-career-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8">
                    <h2>Career After Online Tally Course</h2>
                    <h3 class="career-subtitle">Tally runs 2 million+ Indian businesses. Combo-certified candidates get
                        hired faster, earn more, and stand out over standalone course holders.</h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('assets/frontend/images/accounts-executive-icon.webp')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Accounts Executive</h4>
                            <h5>2.5 - 4 LPA</h5>
                            <h6>Manage ledgers, vouchers, and daily financial entries.</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('assets/frontend/images/accounts-executive-icon.webp')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Payroll Executive</h4>
                            <h5>3 - 5 LPA</h5>
                            <h6>Process salaries, PF, ESI, and monthly payroll runs.</h6>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('assets/frontend/images/accounts-executive-icon.webp')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>GST Practitioner</h4>
                            <h5>3.5 - 6 LPA</h5>
                            <h6>File GST returns, reconcile GSTR, and handle compliance.</h6>
                        </div>

                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('assets/frontend/images/accounts-executive-icon.webp')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Tally Operator</h4>
                            <h5>2 - 3.5 LPA</h5>
                            <h6>Enter transactions, manage stock, and generate reports.</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="bottom-right text-center">
                        <a href="#courses-wrapper" class="enroll-btn mt-3 mt-lg-0">
                            Explore Tally Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Testimonials Start -->
    <section class="section section-bg relative z-1 about_bg"
        style="background-image: url({{ url('/assets/frontend/images/bg/bg_1.png')}});">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title left-align wow fadeInLeft">
                                <p class="subtitle mb-4">
                                    <i class="fal fa-book"></i>
                                    Our Testimonials
                                </p>
                                <h3 class="title mb-3">What’s Our Students Says<br> About Us</h3>
                                <p> We take pride in the success of our students. Hear directly from them as they share
                                    their experiences, growth, and how our programs have helped shape their journey. </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="testimonial_slider style_2">
                            @foreach(getTestimonials() as $testimonial)
                                <div class="slide-item col-12">
                                    <div class="testimonial_item">
                                        <div class="author">
                                            <div class="image bg-thm-color-two">
                                                <img src="{{ getSizedImage($testimonial->featured_image) }}" alt="img"
                                                    class="image-fit">
                                            </div>
                                            <div class="text">
                                                <h6 class="mb-0">{{ $testimonial->name }}</h6>
                                                <p class="mb-0 font-weight-bold thm-color-two">{{ $testimonial->dasignation }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="comment">
                                            {!! $testimonial->comment !!}
                                        </div>
                                        <div class="ratings">
                                            <i class="fal fa-star active"></i>
                                            <i class="fal fa-star active"></i>
                                            <i class="fal fa-star active"></i>
                                            <i class="fal fa-star active"></i>
                                            <i class="fal fa-star"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-cta-wrapper">
        <div class="container-fluid px-0">
            <div class="cta-main-area">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="cta-content">
                                <h2>Ready to start your Tally career?</h2>
                                <p>Seats are limited per batch. Book a free demo class no payment, no commitment needed.
                                    Talk to a counsellor within 30 minutes.</p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="cta-btn-group">
                                <a href="#banner-form" class="cta-btn primary-btn">
                                    Book Free Demo →
                                </a>
                                <a href="#banner-form" class="cta-btn secondary-btn">
                                    Download Brochure
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- BOTTOM STICKY BAR -->
    <div class="cta-bottom-bar">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="row align-items-center">
                        <div class="col-lg-9">
                            <div class="bottom-left">
                                <h4>Your next accounting job is one Tally course away</h4>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="bottom-right text-lg-start text-center">
                                <a href="#banner-form" class="enroll-btn mt-3 mt-lg-0">
                                    Enroll Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($contentMain->faqs)
        <section class="section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <p class="subtitle">
                                <i class="fal fa-book"></i>
                                Faqs
                            </p>
                            <h3 class="title">Frequently Asked Questions</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="accordion accordion-style accordion-style-2 style_2 mb-xl-30">
                        @foreach(getFaqsById($contentMain->faqs) as $key => $faq)
                            <div class="card">
                                <div class="card-header" data-bs-toggle="collapse" data-bs-target="#faq_item_{{ $key }}"
                                    aria-expanded="false" aria-controls="faq_item_{{ $key }}">
                                    <button class="btn btn-link" type="button">
                                        {{ $faq->question }} </button>
                                </div>
                                <div id="faq_item_{{ $key }}" class="collapse" aria-labelledby="faq_item_{{ $key }}">
                                    <div class="card-body">
                                        {!! $faq->answer !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection