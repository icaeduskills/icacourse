@extends('layouts.main')
@section('content')

<section class="banner-inner">
    <div class="container">
        <div class="inner-left"><img src="assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
        <div class="inner-right"><img src="assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
        <div class="inner-top"><img src="assets/frontend/images/top.svg" alt="" class="img-fluid"></div>
        <div class="inner-animation"><img src="assets/frontend/images/page-header-shape-2.png" alt="" class="img-fluid"></div>
        <div class="inner-bottom"><img src="assets/frontend/images/bottom.svg" alt="" class="img-fluid"></div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row justify-content-between align-items-center">
                    <div class="col-lg-4">
                        <div class="page_breadcrumb">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white">Home</a></li>
                                    <li class="breadcrumb-item active text-white" aria-current="page">{{ $contentMain->name }}</li>
                                </ol>
                            </nav>
                        </div>
                        <h1 class="page_title">{{ $contentMain->name }}</h1>
                    </div>
                    <div class="col-lg-6">
                        <p class="text-white">
                            {{ $contentMain->excerpt }}                     
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
                <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                    <h3 class="title">Our Top <span class="curve-text">Recruiters</span></h3>
                    <p>Our program offers a robust placement assurance that goes far beyond a simple job board. We've built strong, lasting relationships with leading companies and top-tier recruiters in the industry.</p>
                </div><!-- /.sec-title -->
            </div>
            <div class="col-md-8">
                <ul class="recruiters ">
                    @foreach(getRecruiters() as $key => $recruiter)
                    <div class="placement-redious-grid">
                        <span class="placement-grid-img">
                            <img src="{{ getSizedImage($recruiter->featured_image) }}" alt="{{ $recruiter->name }}" class="width-100">
                        </span>
                    </div>
                    @endforeach
                </ul> <strong>& many more</strong>
            </div>
        </div>
    </div>
</section>
<!-- End Team Management Section -->
<section class="section" >
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <p class="subtitle">
                        <i class="fal fa-book"></i>
                        Placed Students 
                    </p>
                    <h3 class="title">Meet Our Stars</h3>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach(getPlacements() as $student)
            <div class="col-lg-4 col-md-6">
                <div class="placed-student-container my-2">
                    <div class="placed-student-content text-white margin-20px-right">
                        <h6 class="margin-10px-bottom"> <strong>{{ $student->name }}</strong> </h6>
                        <p> Designation: <strong> {{ $student->dasignation }}</strong></p>
                        <p> Placed At: <strong>{{ $student->placed_at }}</strong></p>
                        <!-- <p> Joining Salary : <strong>{{ $student->joining_salary }}</strong></p> -->
                    </div>
                    <div class="student-image">                     
                        <img src="{{ getSizedImage($student->featured_image, 'thumb') }}" alt="{{ $student->name }}" data-no-retina="">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="row mt-4">
            <div class="text-center z-2 position-relative">
                <a href="{{ route('page-view','all-placement-students') }}" class="thm-btn bg-thm-color-two thm-color-two-shadow">View All Students</a>
            </div>
        </div>
    </div>
</section>
<div class="section-padding pt-0">
    <div class="container">
        <div class="row">
            <!-- Box -->
            <div class="col-lg-3 col-md-6">
                <div class="counter_box">
                    <div class="icon">                     
                        <img src="{{ url('assets/frontend/images/About-us-Advisor-icon.png')}}" alt="img" class="image-fit">
                    </div>
                    <div class="text">
                        <h3 class="counter1 mb-0">
                            <b data-to="27+">27+</b>
                        </h3>
                        <p class="mb-0">Years of Excellence</p>
                    </div>
                </div>
            </div> 
            <!-- Box -->
            <!-- Box -->

            <div class="col-lg-3 col-md-6">
                <div class="counter_box">
                    <div class="icon">                   
                        <img src="{{ url('assets/frontend/images/About-us-Review-icon.png')}}" alt="img" class="image-fit">
                    </div>
                    <div class="text">
                        <h3 class="counter1 mb-0">
                            <b data-to="70K">70K</b>
                        </h3>
                        <p class="mb-0">Registered Employers</p>
                    </div>
                </div>
            </div>  
            <!-- Box -->
            <!-- Box -->
            <div class="col-lg-3 col-md-6">
                <div class="counter_box">
                    <div class="icon">                  
                        <img src="{{ url('assets/frontend/images/About-us-Advisor-icon.png')}}" alt="img" class="image-fit">
                    </div>
                    <div class="text">
                        <h3 class="counter1 mb-0">
                            <b data-to="30">30</b>
                        </h3>
                        <p class="mb-0">Placement Offices in India</p>
                    </div>
                </div>
            </div>  
            <!-- Box -->

            <!-- Box -->
            <div class="col-lg-3 col-md-6">
                <div class="counter_box">
                    <div class="icon">                     
                        <img src="{{ url('assets/frontend/images/About-us-coach-icon.png')}}" alt="img" class="image-fit">
                    </div>

                    <div class="text">
                        <h3 class="counter1 mb-0">
                            <b data-to="400+">400+</b>
                        </h3>
                        <p class="mb-0">Satisfied Students</p>
                    </div>
                </div>
            </div>  
            <!-- Box -->
        </div>
    </div>
</div>
<section class="section section-bg relative z-1 about_bg" style="background-image: url({{ url('assets/frontend/images/bg/bg_1.png')}});">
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
                            <p> We take pride in the success of our students. Hear directly from them as they share their experiences, growth, and how our programs have helped shape their journey. </p>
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
                                        <img src="{{ getSizedImage($testimonial->featured_image) }}" alt="img" class="image-fit">
                                    </div>
                                    <div class="text">
                                        <h6 class="mb-0">{{ $testimonial->name }}</h6>
                                        <p class="mb-0 font-weight-bold thm-color-two">{{ $testimonial->dasignation }}</p>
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
<!-- Testimonials End -->
@endsection