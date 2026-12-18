@extends('layouts.main')
@section('content')
<section class="banner-inner">
    <div class="container">
        <div class="inner-left"><img src="{{ url('assets/frontend/images/round-dot.png')}}" alt="" class="img-fluid"></div>
        <div class="inner-right"><img src="{{ url('assets/frontend/images/round-dot.png')}}" alt="" class="img-fluid"></div>
        <div class="inner-top"><img src="{{ url('assets/frontend/images/top.svg')}}" alt="" class="img-fluid"></div>
        <div class="inner-animation"><img src="{{ url('assets/frontend/images/page-header-shape-2.png')}}" alt="" class="img-fluid"></div>
        <div class="inner-bottom"><img src="{{ url('assets/frontend/images/bottom.svg')}}" alt="" class="img-fluid"></div>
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
<div class="section-padding">
    <div class="container">
        <div class="row mb-5">
            <ul class="category-widget">
                <li>
                    @foreach(getAllShobhitCategories() as $category)
                    <a href="{{ route('shobhit-online-category', $category->slug) }}"> {{ $category->name }} </a>
                    @endforeach
                </li>
            </ul>
        </div>
        <div class="row">
            <!-- post -->
            @foreach (getAllShobhitBlogs() as $value)
            <div class="col-xl-4 col-md-6">
                <article class="post style_2 wow fadeInDown" data-wow-delay=".10ms" style="visibility: visible; animation-delay: 0.1ms; animation-name: fadeInDown;">
                    <div class="post_img">
                        <img src="{{ getSizedImage($value->featured_image) }}" alt="Image" class="image-fit">
                    </div>
                    <div class="post_caption">
                        <ul class="post_meta">
                            <li>
                                <i class="fal fa-calendar-alt"></i>
                                {{ date('d M, Y',strtotime($value->created_at)) }}          
                            </li>
                            <li>
                                <i class="fal fa-eye"></i>
                                {{ $value->views }} Views         
                            </li>
                        </ul>
                        <h4 class="post_title">
                            <a href="{{ route('shobhit-online-view', $value->slug) }}">{{ $value->name }}</a>
                        </h4>
                        <p class="post_text">
                            {{ Str::limit($value->excerpt, 100) }}
                        </p>
                        <a href="{{ route('shobhit-online-view', $value->slug) }}" class="thm-btn bg-thm-color-white thm-color-one btn-rectangle">Read More <i class="fal fa-chevron-right ml-2"></i></a>
                    </div>
                </article>
            </div>
            @endforeach
            <!-- post -->
        </div>   
    </div>    
</div>

@endsection