@extends('layouts.main')
@section('content')
    <section class="banner-inner">
        <div class="container">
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
                                            <a href="{{ url('/training') }}" class="text-white">Training</a>
                                        </li>
                                        <li class="breadcrumb-item active text-white" aria-current="page">
                                            {{ $contentMain->name }}
                                        </li>
                                    </ol>
                                </nav>
                            </div>
                            <h1 class="page_title mb-3">{{ $contentMain->name }}</h1>
                            <p class="text-white">{{ $contentMain->excerpt }}</p>
                            <!-- <ul class="banner-list mt-4 mb-4">
                                                                                                <li>NSDC Certified</li>
                                                                                                <li>Live Classes</li>
                                                                                                <li>Placement Assistance</li>
                                                                                                <li>27+ Years Brand</li>
                                                                                            </ul> -->
                            <h3 class="text-white fs-5 mb-2">Our Skill Partners</h3>
                            <ul class="banner-partners">
                                <li><img src="{{ url('assets/frontend/images/nsdc-certification.webp')}}"
                                        alt="NSDC Certification" class="img-fluid"></li>
                                <li><img src="{{ url('assets/frontend/images/ms-office-certification.webp')}}"
                                        alt="Microsoft Certification" class="img-fluid"></li>
                                <li><img src="{{ url('assets/frontend/images/sap-certification.webp')}}"
                                        alt="SAP Certification" class="img-fluid"></li>
                                <li><img src="{{ url('assets/frontend/images/zoho-certification.webp')}}"
                                        alt="ZOHO Certification" class="img-fluid"></li>
                            </ul>
                            <hr class="text-white">
                            <div class="row align-items-center">
                                <div class="col-lg-7">
                                    <ul class="banner-features-wrapper">
                                        <li>
                                            <h4 class="counter1 mb-0">70k</h4>
                                            <p>Employer Network</p>
                                        </li>
                                        <li>
                                            <h4 class="counter1 mb-0">27+</h4>
                                            <p>Years Training</p>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-lg-5">
                                    <div class="banner-reviews">
                                        <ul>
                                            <li><i class="fal fa-star active"></i></li>
                                            <li><i class="fal fa-star active"></i></li>
                                            <li><i class="fal fa-star active"></i></li>
                                            <li><i class="fal fa-star active"></i></li>
                                            <li><i class="fal fa-star"></i></li>
                                        </ul>
                                        <h4>4.8 | 3,000+ google reviews</h4>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="col-lg-5">
                            <div class="banner-form text-center bg-white px-4 py-5 border rounded-4 shadow"
                                id="banner-form">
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
    <!-- <section class="page-counter-wrapper">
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
                                                                    </section> -->

    <section class="learn-online">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="learn-header">
                        <h2>{{  $contentMain->learning_outcome_heading }}</h2>
                        <p>{{  $contentMain->learning_outcome_sub_heading }}</p>
                    </div>
                </div>
                <div class="col-lg-12">
                    {!! $contentMain->learning_outcome_description !!}
                </div>
            </div>
        </div>
    </section>



    <section class="ica-tally-compare bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 aos-init" data-aos="fade-up" data-aos-delay="">
                    <h2 class="title fs-1">Explore the Best <span class="curve-text">{{ $contentMain->name }}</span> </h2>
                </div>
                <div class="col-md-4 text-right">
                    <a href="{{ route('page-view', 'courses') }}" target="_blank"
                        class="thm-btn bg-thm-color-two thm-color-two-shadow mr-4 mb-4">View All <i
                            class="fal fa-chevron-right ml-2"></i></a>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="tbl-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">Course</th>
                                    <th scope="col">Modules</th>
                                    <th scope="col">Duration</th>
                                    <th scope="col">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $testimonialsArr = []; @endphp
                                @foreach ($tagCourses as $courseKey => $course)
                                    @php $testimonialsArr[$courseKey] = getTestimonials($course->id); @endphp
                                    <tr>
                                        <td data-label="Course">
                                            <a class="cname"
                                                href="{{ route('view-courses', $course->slug) }}">{{ $course->name }}</a>
                                            <div class="total-rating">
                                                <a href="javascript:void(0)" style="color: #ffbd3f;">
                                                    {{ $course->rating_ratio }} </a>
                                                <div class="ratings " style="display: inline;margin: 0 6px;">
                                                    <i class="fal fa-star active"></i>
                                                    <i class="fal fa-star active"></i>
                                                    <i class="fal fa-star active"></i>
                                                    <i class="fal fa-star active"></i>
                                                    <i class="fal fa-star"></i>
                                                </div>
                                                <a href="javascript:void(0)" class="text-dark"
                                                    style="cursor: auto;margin: 0 6px;"> ({{ $course->number_of_rating }}
                                                    Reviews )</a>
                                            </div>
                                            <span class="total-enroll"> {{ $course->number_of_enrolled }} students </span>
                                        </td>
                                        <td data-label="Modules" class="modules">{{ $course->no_of_module }}</td>
                                        <td data-label="Duration" class="duration">{{ $course->duration }}</td>
                                        <td data-label="Price" class="price">&#8377;{{ number_format($course->price) }}/-</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="tally-demand">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="tally-heading">
                        <h2>{{ $contentMain->hiring_title }}</h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="tally-container">
                        {!! $contentMain->hiring_description !!}
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="{{ url('/public/custom-fields/images/' . $contentMain->hiring_image) }}" alt=""
                        class="img-fluid section-demand-img">
                </div>
            </div>
        </div>
    </section>


    <!-- <section class="section" id="courses-wrapper">
                                                                        <div class="container">
                                                                            <div class="row justify-content-center">
                                                                                <div class="col-lg-8 aos-init" data-aos="fade-up" data-aos-delay="">
                                                                                    <h2 class="title fs-1">Explore the <span class="curve-text">Best Online Tally</span> Courses</h2>
                                                                                </div>
                                                                                <div class="col-md-4 text-right">
                                                                                    <a href="{{ route('page-view', 'courses') }}" target="_blank" class="thm-btn bg-thm-color-two thm-color-two-shadow mr-4 mb-4">View All <i class="fal fa-chevron-right ml-2"></i></a>
                                                                                </div>
                                                                            </div>
                                                                            <div class="course_slider"> 
                                                                            @foreach ($tagCourses as $course)
                                                                            <div class="slide-item col-12">
                                                                                <div class="coach_block course-item">
                                                                                    <div class="coach_img">
                                                                                        <a href="{{ route('view-courses', $course->slug) }}" class="">
                                                                                            <img src="{{ url('/assets/frontend/images/course/' . $course->slug . '.webp') }}" alt="Image"
                                                                                                class="w-100">
                                                                                        </a>
                                                                                    </div>
                                                                                    <div class="coach_caption">
                                                                                        <div class="course_tag">
                                                                                            <span class="tag py-1"><i class="fal fa-book"></i> {{ $course->no_of_module }} Modules</span>
                                                                                            <span class="tag py-1"><i class="fal fa-clock"></i> {{ $course->duration }}</span>
                                                                                        </div>

                                                                                        <h5><a href="{{ route('view-courses', $course->slug) }}"> {{ $course->name }} </a></h5>
                                                                                        <div class="course_tag">
                                                                                            <div class="total-rating">
                                                                                                <div class="ratings " style="display: inline;margin: 0 6px;">
                                                                                                    <i class="fal fa-star active"></i>
                                                                                                    <i class="fal fa-star active"></i>
                                                                                                    <i class="fal fa-star active"></i>
                                                                                                    <i class="fal fa-star active"></i>
                                                                                                    <i class="fal fa-star active"></i>
                                                                                                </div>
                                                                                                ({{ $course->number_of_rating }}) Ratings
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="coach_meta">
                                                                                            <div class="price_wrap">
                                                                                                <div class="sell_price">
                                                                                                    ₹{{ number_format($course->price) }}/-
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="course_price_box">
                                                                                            <div class="coach_meta">
                                                                                                <div class="text-center">
                                                                                                    <a href="#lead-generate-popup"
                                                                                                        class=" btn btn-small talk-to-expert text-white bg-thm-color-two thm-color-two-shadow btn-rectangle open-popup-link"><i
                                                                                                            class="fal fa-download"></i> Get Brochure </a>
                                                                                                </div>
                                                                                            </div>

                                                                                            <div class="author">
                                                                                                <form method="post" id="add_course_to_cart_{{ $course->id }}" class="add_course_to_cart"
                                                                                                    data-id="{{ $course->id }}">
                                                                                                    @csrf
                                                                                                    <input type="hidden" name="course_fee_id"
                                                                                                        value="{{ getOneTimePayFee($course->erp_course_id)->FeeID }},{{ getOneTimePayFee($course->erp_course_id)->Down_Payment }}">
                                                                                                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                                                                    @php    
                                                                                                        $props = (array_key_exists($course->id, $cartItems)) ? "disabled" : ""
                                                                                                    @endphp

                                                                                                    <button type="submit" class="{{$props}} add_to_cart_btn_{{ $course->id }} btn btn-small add-to-cart text-white bg-thm-color-two thm-color-two-shadow btn-rectangle" {{$props}}> 
                                                                                                        <i class="fal fa-shopping-bag"></i> {{ ($props == "disabled") ? "Added to cart" : "Add to cart" }}
                                                                                                    </button>
                                                                                                </form>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @endforeach
                                                                            </div>
                                                                        </div>
                                                                    </section> -->



    <!-- <section class="new-placements-wrapper">
                                                                        <div class="new-placements-container">
                                                                            <h2>Our Recent Placements</h2>
                                                                            <ul>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                                <li>
                                                                                    <img src="https://placehold.co/600x400" alt="Student">
                                                                                    <h3>Devraj Sinha</h3>
                                                                                    <p><strong>Designation:</strong> Accountant</p>
                                                                                    <p><strong>Placed At:</strong> Kalpataru Group of Companies</p>
                                                                                </li>
                                                                            </ul>
                                                                        </div>
                                                                    </section> -->





    <section class="section-why-learn-bar">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>{{ $contentMain->why_learn_title }}</h2>
                    <p>{{ $contentMain->why_learn_subtitle }}</p>
                    {!! $contentMain->why_learn_description !!}
                    <a href="#banner-form" class="enroll-btn"> Reserve Your Seat </a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-working-professionals-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <h2>{{ $contentMain->course_for_title }}</h2>
                    <p>
                        {{ $contentMain->course_for_sub_title }}
                    </p>
                </div>
                <div class="col-lg-12">
                    {!! $contentMain->course_for_description !!}
                    <div class="text-center">
                        <a href="#banner-form" class="enroll-btn">Get Your Free Demo Class</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-certifications-wrapper py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-4">
                    <h2>{{ $contentMain->certification_title }}</h2>
                    <p>{{ $contentMain->certification_sub_title }}</p>
                </div>
                <div class="col-lg-8 col-md-6 mb-4">
                    <div class="certificate-bar">
                        <div class="certificate-img">
                            <img src="{{ url('/assets/frontend/images/certificates/' . $contentMain->certificate_image) }}"
                                alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-career-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2>{{ $contentMain->career_title }}</h2>
                    <p>
                        {{ $contentMain->career_sub_title }}
                    </p>
                </div>

                <div class="col-lg-12">
                    {!! $contentMain->career_description !!}
                    <div class="text-center">
                        <a href="#courses-wrapper" class="enroll-btn">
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
                            @foreach($testimonialsArr as $testimonials)
                                @foreach($testimonials as $testimonial)
                                    <div class="slide-item col-12">
                                        <div class="testimonial_item">
                                            <div class="author">
                                                <div class="image bg-thm-color-two">
                                                    <img src="{{ getSizedImage($testimonial->featured_image) }}" alt="img"
                                                        class="image-fit">
                                                </div>
                                                <div class="text">
                                                    <h6 class="mb-0">{{ $testimonial->name }}</h6>
                                                    <p class="mb-0 font-weight-bold thm-color-two">Job Role :
                                                        {{ $testimonial->dasignation }}
                                                    </p>
                                                    <p class="mb-0 font-weight-bold thm-color-two">Placed At :
                                                        {{ $testimonial->placed_at }}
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
                                                <i class="fal fa-star active"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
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
        @include('common.faqs')
    @endif
@endsection