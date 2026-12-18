@extends('layouts.main')
    @section('content')

<section class="section about_inner"style="background: #f7fef2;">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <img src="{{ url('assets/frontend/images/404.webp') }}">
                <h3> Opps ! 404 Page not found </h3>
                <a href="{{ route('page-view','courses') }}" class="thm-btn bg-thm-color-two thm-color-two-shadow btn-rectangle"> Follow your Dreams </a>
            </div>
           
        </div>
    </div>
</section>
@endsection 