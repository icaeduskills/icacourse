@extends('layouts.main')
    @section('content')
    <div class="category-header">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page_breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('website') }}" class="text-white">Home</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page"><a href="{{ route('page-view','shobhit-online') }}" class="text-white">Shobhit Online</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">{{ $contentMain->name }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-padding">
        <div class="container">
            <div class="row mb-5">
                <ul class="category-widget">
                    @foreach($shobhitCategory as $category)
                    <li>
                        <a href="{{ route('shobhit-online-category',$category->slug) }}"> {{ $category->name }} </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="row">
                <!-- post -->
                @foreach ($shobhits as $value)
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
                                    <i class="fal fa-calendar-alt"></i>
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