@extends('layouts.main')
@section('content')
    <section class="section-emi-wrapper">
        <div class="container">
            <form id="loanEligibilityForm" class="" action="{{ route('submit-loan-eligibility') }}" method="post">
                @csrf
                <div class="row">
                    <div class="col-md-7">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th colspan="5" class="table-title">Easy Loan for Student</th>
                                    </tr>
                                    <tr>
                                        <th>Particulars</th>
                                        <th>Scheme 1</th>
                                        <th>Scheme 2</th>
                                        <th>Scheme 3</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Course fee/Loan Amount</td>
                                        <td>₹1,53,500</td>
                                        <td>₹1,53,500</td>
                                        <td>₹1,53,500</td>
                                    </tr>
                                    <tr>
                                        <td>Tenure (Months)</td>
                                        <td>10 Months</td>
                                        <td>12 Months</td>
                                        <td>18 Months</td>
                                    </tr>
                                    <tr>
                                        <td>EMI/ month</td>
                                        <td>₹15,350</td>
                                        <td>₹12,792</td>
                                        <td>₹8,528</td>
                                    </tr>
                                    <tr>
                                        <td>Adv EMI (in months)</td>
                                        <td>2 Month</td>
                                        <td>3 Month</td>
                                        <td>4 Month</td>
                                    </tr>
                                    <tr>
                                        <td>Total Adv EMI to be collected from students</td>
                                        <td>₹30,700</td>
                                        <td>₹38,375</td>
                                        <td>₹34,111</td>
                                    </tr>
                                    <tr>
                                        <td>Other charges (Processing Charge+approx card charge)</td>
                                        <td>₹1,037</td>
                                        <td>₹1,037</td>
                                        <td>₹1,037</td>
                                    </tr>
                                    <tr>
                                        <td>Approx DP To be collected from students</td>
                                        <td style="font-weight: 800;font-size: 20px;">₹31,737</td>
                                        <td style="font-weight: 800;font-size: 20px;">₹39,412</td>
                                        <td style="font-weight: 800;font-size: 20px;">₹35,148</td>
                                    </tr>
                                    <tr>
                                        <td>Choose Your Plan</td>
                                        <td><input type="radio" id="loan_scheme_1" name="loan_scheme" value="schema_1" {{ old('loan_scheme') == 'schema_1' ? 'checked' : '' }}data-amount="31737" checked></td>
                                        <td><input type="radio" id="loan_scheme_2" name="loan_scheme" value="schema_2" {{ old('loan_scheme') == 'schema_2' ? 'checked' : '' }} data-amount="39412"></td>
                                        <td><input type="radio" id="loan_scheme_3" name="loan_scheme" value="schema_3" {{ old('loan_scheme') == 'schema_3' ? 'checked' : '' }} data-amount="35148"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <h3 class="heading-eligibility">For Loan Eligibility</h3>
                        <div class="row">
                            <div class="col-lg-6 my-2">
                                <div class="d-flex align-items-center chat-box">
                                    <div class="flex-shrink-0">
                                        <img src="/assets/frontend/images/whatsapp-icon.webp" alt="..." class="img-fluid">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h3>9147247208</h3>
                                        <a href="https://api.whatsapp.com/send?phone=9147247208">Chat with us</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 my-2">
                                <div class="d-flex align-items-center chat-box">
                                    <div class="flex-shrink-0">
                                        <img src="/assets/frontend/images/email-icon.webp" alt="..." class="img-fluid">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h3>online@icacourse.in</h3>
                                        <a href="mailto:online@icacourse.in">Mail with us</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-md-5">
                        <div class="banner-form" id="banner-form">
                            <h5 class="fw-bold mb-3">Book your Seat</h5>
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
                                <div class="alert alert-success text-center" style="font-size: 13px;">
                                    {!! session()->get('message') !!}
                                </div>
                            @endif
                            <div class="lead_steps step_1 active">
                                <div class="text-left">
                                    <h6 style="margin: 0;"> Student Information </h6>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="full_name" id="full_name"
                                                placeholder="Full Name" value="{{ old('full_name') }}" autocomplete="off"
                                                required>
                                            <label id="full_name-error" class="error" for="full_name"
                                                style="display:none"></label>
                                            <label for="full_name">Student's Name</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" name="date_of_birth" id="date_of_birth"
                                                placeholder="Select Date of Birth" value="{{ old('date_of_birth') }}"
                                                autocomplete="off" required>
                                            <label id="date_of_birth-error" class="error" for="date_of_birth"
                                                style="display:none"></label>
                                            <label for="date_of_birth">Date of Birth</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" name="email" id="email"
                                                placeholder="Enter email" value="{{ old('email') }}" autocomplete="off"
                                                required>
                                            <label id="email-error" class="error" for="email" style="display:none"></label>
                                            <label for="email">Email Address</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="number" class="form-control" name="mobile" id="mobile"
                                                placeholder="Mobile Number" value="{{ old('mobile') }}" autocomplete="off"
                                                required min="6000000000" max="9999999999">
                                            <label id="mobile-error" class="error" for="mobile"
                                                style="display:none"></label>
                                            <label for="mobile">Adhar Linked Mobile No.</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <select class="form-control" name="gender" id="gender" required="">
                                                <option value="">  Select Gender</option>
                                                <option value="M" {{ old('gender') == 'M' ? 'selected' : '' }}> Male </option>
                                                <option value="F" {{ old('gender') == 'F' ? 'selected' : '' }}> Female </option>
                                                <option value="O" {{ old('gender') == 'O' ? 'selected' : '' }}> Other </option> 
                                            </select>
                                            <label for="gender">Gender</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <select class="form-control valid" name="qualification" id="qualification" required>
                                                <option value="">Select Qualification</option>
                                                <option value="2" {{ old('qualification') == '2' ? 'selected' : '' }}>  10+2 (Science)</option>
                                                <option value="20" {{ old('qualification') == '20' ? 'selected' : '' }}>  10+2 (Arts)</option>
                                                <option value="21" {{ old('qualification') == '21' ? 'selected' : '' }}>  10+2 (Commerce)</option>
                                            </select>
                                            <label for="qualification">Highest Qualification</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control adhar" name="adhar_number" id="adhar_number"
                                                placeholder="0000-0000-0000" value="{{ old('adhar_number') }}"
                                                autocomplete="off" required>
                                            <label id="adhar_number-error" class="error" for="adhar_number"
                                                style="display:none"></label>
                                            <label for="adhar_number">Adhar Number</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="pan_number" id="pan_number"
                                                placeholder="ABCDE1234F" value="{{ old('pan_number') }}" autocomplete="off"
                                                required>
                                            <label id="pan_number-error" class="error" for="pan_number"
                                                style="display:none"></label>
                                            <label for="pan_number">Pan Number</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mb-2">
                                        <div class="form-floating">
                                            <textarea class="form-control" name="address" id="address" placeholder="Address"
                                                autocomplete="off" required>{{ old('address') }}</textarea>
                                            <label id="address-error" class="error" for="address"
                                                style="display:none"></label>
                                            <label for="address">Parmanent Address</label>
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
                                            <input type="number" class="form-control" name="pincode" id="pincode" value="{{ old('pincode') }}" placeholder="Enter Pincode" autocomplete="off" required>
                                            <label for="pincode">Pincode</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <h6 style="margin: 0;"> Guardian Information </h6>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="guardian_name" id="guardian_name"
                                                placeholder="Guardian's Name" value="{{ old('guardian_name') }}"
                                                autocomplete="off" required="">
                                            <label id="guardian_name-error" class="error" for="guardian_name"
                                                style="display:none"></label>
                                            <label for="guardian_name">Guardian's Name</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="number" class="form-control" name="guardian_mobile"
                                                id="guardian_mobile" placeholder="Mobile Number"
                                                value="{{ old('guardian_mobile') }}" autocomplete="off" required
                                                min="6000000000" max="9999999999">
                                            <label id="guardian_mobile-error" class="error" for="guardian_mobile"
                                                style="display:none"></label>
                                            <label for="guardian_mobile">Adhar Linked Mobile No</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control adhar" name="guardian_adhar_number"
                                                id="guardian_adhar_number" placeholder="0000-0000-0000"
                                                value="{{ old('guardian_adhar_number') }}" autocomplete="off" required>
                                            <label id="guardian_adhar_number-error" class="error"
                                                for="guardian_adhar_number" style="display:none"></label>
                                            <label for="guardian_adhar_number">Guardian's Adhar Number</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-2">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" name="guardian_pan_number"
                                                id="guardian_pan_number" placeholder="ABCDE1234F"
                                                value="{{ old('guardian_pan_number') }}" autocomplete="off" required>
                                            <label id="guardian_pan_number-error" class="error" for="guardian_pan_number"
                                                style="display:none"></label>
                                            <label for="guardian_pan_number">Guardian's Pan Number</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12 mb-2">
                                        <div class="form-floating">
                                            <input type="file" class="form-control" name="bank_passbook" id="bank_passbook"
                                                placeholder="Bank passbook" value="{{ old('bank_passbook') }}"
                                                autocomplete="off" required>
                                            <label id="bank_passbook-error" class="error" for="bank_passbook"
                                                style="display:none"></label>
                                            <label for="bank_passbook">Bank Passbook (F. Page) / Cancelled Cheque</label>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group disclaimer">
                                            <p style="margin:0"><input type="checkbox" class="" checked> I agree to
                                                receive updates on <i class="fab fa-whatsapp" style="color: green;"></i>
                                                whatsapp.
                                            </p>
                                            <p><input type="checkbox" class="" checked> I agree to <a target="_blank"
                                                    href="/privacy-policy">Privacy Policy</a> &
                                                overriding DNC/NDNC request for Call/SMS.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h3> ₹<span class="loan_payable_amount">31737</span> </h3>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="submit"
                                            class="thm-btn bg-thm-color-three thm-color-three-shadow btn-rectangle">
                                            Continue
                                            <i class="fal fa-chevron-right ml-2"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>     
                </div>
                <input type="hidden" id="amount" name="amount" value="<?php echo base64_encode(31737); ?>">
                <input type="hidden" name="course_id" value="37">
                <input type="hidden" name="fee_id" value="15360">
                <input type="hidden" name="utm_campaign"
                    value="{{ getUtmCampaign(isset($contentMain->utm_campaign) ? $contentMain->utm_campaign : null) }}">
                <input type="hidden" name="utm_source"
                    value="{{ get_theme_setting('utm_source') }}">
                <input type="hidden" name="lead_type"
                    value="{{ getCommunicationMedium(isset($contentMain->lead_type) ? $contentMain->lead_type : null) }}">
            </form>
        </div>
    </section>
@endsection