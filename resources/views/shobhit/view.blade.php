@extends('layouts.main')
@section('content')
    {{ updateCountShobhitViews($contentMain->id) }}
    <div class="category-header">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page_breadcrumb">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('website') }}" class="text-white">Home</a>
                                </li>
                                <li class="breadcrumb-item active text-white" aria-current="page"><a
                                        href="{{ route('page-view', 'shobhit-online') }}" class="text-white">Shobhit
                                        Online</a></li>
                                <li class="breadcrumb-item active text-white" aria-current="page">{{ $contentMain->name }}
                                </li>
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
                            <a href="{{ route('shobhit-online-category', $category->slug) }}"> {{ $category->name }} </a>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8 mb-md-80">
                    <!-- post details -->
                    <article class="post post_list style_2 post_details mb-0 wow fadeInDown">
                        <div class="post_img">
                            <img src="{{ getSizedImage($contentMain->featured_image) }}" alt="{{ $contentMain->name }}">
                        </div>
                        <div class="post_caption">
                            <ul class="post_meta">
                                <li>
                                    <i class="fal fa-calendar-alt"></i>
                                    {{  date('d M, Y', strtotime($contentMain->created_at)) }}
                                </li>
                                <li>
                                    <i class="fal fa-eye"></i>
                                    {{ $contentMain->views }} Views
                                </li>
                            </ul>
                            <h1 class="post_title">
                                {{ $contentMain->name }}
                            </h1>
                            <div id="post_content">
                                {!! $contentMain->description !!}
                            </div>
                        </div>

                    </article>
                </div>
            </div>
        </div>
    </div>
@endsection