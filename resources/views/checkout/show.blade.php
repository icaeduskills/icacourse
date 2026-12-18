@extends('layouts.main')
@section('content')
<!-- Coach Grid Start -->
<section class="section-padding">
    <div class="container">
        <form method="post" action="{{ route('lead-capture-from-checkout')}}" id="leal-capture-form">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <h3> Checkout </h3>
                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                    <div class="checkout_information mb-2 active">
                        <h5>01. Registration Infomation </h5>
                        <div class="checkout_form_info">
                            <div class="row">
                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="full_name" id="full_name" placeholder="Full Name" autocomplete="off" required="">
                                        <label for="full_name">Full Name</label>
                                    </div>
                                </div>

                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Mobile Number" value="{{ isset($student['mobile'])?$student['mobile']:''}}" autocomplete="off" required readonly>
                                        <label for="mobile">Mobile Number</label>
                                        <a href="{{ route('validate') }}" class="change_mobile_no"> Change </a>
                                    </div>
                                </div>

                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <input type="email" class="form-control" name="email" id="email" placeholder="Enter email" autocomplete="off" required="">
                                        <label for="email">Email Address</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <select class="form-control" name="state" id="state" onChange="getCitiesByStateId(this);" required>
                                            <option value="">  Select your state</option>
                                            @foreach(getStates() as $value)
                                            <option value="{{ $value->Id }}" {{ (isset($student['state']) && $student['state'] == $value->Id )?'selected':''}}> {{ $value->name }} </option>
                                            @endforeach
                                        </select>
                                        <label for="state" >State</label>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <select class="form-control" name="city" id="city" required="">
                                            <option value="">  Select City</option>
                                            @if(isset($student['state']))
                                                @foreach(getCitiesByStateName($student['state']) as $value)
                                                <option value="{{ $value->id }}" {{ (isset($student['city']) && $student['city'] == $value->id )?'selected':''}}> {{ $value->name }} </option>
                                                @endforeach
                                            @endif
                                        </select>
                                        <label for="city">City</label>
                                    </div>
                                </div>

                                <div class="col-lg-4 mb-2">
                                    <div class="form-floating">
                                        <input type="number" class="form-control" name="pincode" id="pincode" placeholder="Enter Pincode" autocomplete="off" required="">
                                        <label for="pincode">Pincode</label>
                                    </div>
                                </div>
                                
                                <div class="col-12 text-right">
                                    <div class="my-3">
                                        <button type="submit" class="thm-btn bg-thm-color-two thm-color-two-shadow btn-rectangle"> Next <i class="fal fa-chevron-right ml-2"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="checkout_information mb-2">
                        <h5>02. Admission Infomation </h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <h3> Your order </h3>
                    <div class="sidebar">
                        <div class="sidebar_widget recent_widgets wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                            <h5 class="widget_title">Course{{ (count($cartItems) >1)?'s ':'' }} added to cart</h5>
                            <ul class="cart-course-list">
                                @foreach($cartItems as $key => $item)
                                @php 
                                    $course = getCourseById($key);
                                @endphp               
                                <li>
                                    <div class="image">
                                        <img src="{{ url('/assets/frontend/images/course/'.$course->slug.'.webp') }}" alt="img" class="image-fit">
                                    </div>
                                    <div class="text">
                                        <h6 class="mb-0">
                                            <a href="{{ route('view-courses',$course->slug) }}">{{ $course->name }}</a>
                                        </h6>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="sidebar_widget info_widgets wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                            <ul>
                                <li>
                                    <div class="left-side">
                                        <i class="fal fa-rupee-sign"></i>
                                        <h6 class="mb-0">Subtotal</h6>
                                    </div>
                                    <div class="right-side">
                                        {{ number_format(totalCartAmount()) }}/-
                                    </div>
                                </li>
                                <li class="coupon_discount" style="display:none;">
                                    <div class="left-side">
                                        <i class="fal fa-rupee-sign"></i>
                                        <h6 class="mb-0">Discount</h6>
                                    </div>
                                    <div class="right-side">
                                        <span class="display_coupon_discount"> </span>
                                    </div>
                                </li>
                                <li>
                                    <div class="left-side">
                                        <i class="fal fa-rupee-sign"></i>
                                        <h6 class="mb-0">Total Payable</h6>
                                    </div>
                                    <div class="right-side total_payble_amount">
                                        {{ number_format(totalCartAmount()) }}/-
                                    </div>
                                </li>
                            </ul>
                            <hr>
                        </div>
                    </div>
                </div>
            </div>    
        </form>

    </div>

</section>
<div id="coupon-offer-popup" class="white-popup mfp-hide">
    <div class="text-center">
        <img class="mr-2" src="{{ url('/assets/frontend/images/accept.png')}}">
    </div>
    <h5 class="text-center mb-2">
        <img class="mr-2" src="{{ url('/assets/frontend/images/confetti.png')}}">Congratulation
    </h2>
    <div class="coupon_offer_message text-center"></div>
    <div class="text-center mt-2">
        <button class="mfp-close-btn thm-btn bg-thm-color-two thm-color-two-shadow btn-rectangle"> ACCEPT OFFER </button>
    </div>
</div>
<!-- Coach Grid End -->
@endsection