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
<section class="section" >
    <div class="container">
        <div class="row">
            @foreach(getPlacements(1000) as $student)
            <div class="col-lg-4 col-md-6 mb-1">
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
    </div>
</section>
@endsection