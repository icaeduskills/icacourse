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


<section class="section about_inner">

    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                <div class="accordion" id="accordionExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <h3 class="help-title"><i class="fal fa-question"></i>Question 1: Does ICA always refer to ICA Edu Skills?</h3>
                        </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <p>Not always. The abbreviation &ldquo;ICA&rdquo; is used by different organizations, which is why sometimes when you search online, Google may show &ldquo;Institute of Chartered Accountant&rdquo; instead of ICA Edu Skills. To avoid this confusion, it is best to search with the full name &ldquo;ICA Edu Skills&rdquo;.</p> <p>ICA Edu Skills Online <a href="https://www.icacourse.in/" target="_blank">(www.icacourse.in)</a> is the online course vertical of ICA Edu Skills</p> <p>ICA Edu Skills Classroom <a href="https://www.icajobguaerantee.com" target="_blank">(www.icajobguarantee.com)</a> is the classroom course vertical of ICA Edu Skills.</p>
                        </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <h3 class="help-title"><i class="fal fa-question"></i>Question 2: Where can I find the classroom and online courses of ICA Edu Skills?</h3>
                        </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <p>You can find ICA Edu Skills' classroom courses at <a href="https://www.icajobguaerantee.com" target="_blank">https://www.icajobguaerantee.com</a> and their online courses at <a href="https://www.icacourse.in/" target="_blank">https://www.icacourse.in/</a>.</p>
                        </div>
                        </div>
                    </div>                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <h3 class="help-title"><i class="fal fa-question"></i>Question 3: What is Job Assurance?</h3>
                        </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            <p class="mb-0">The concept of a “Job Assurance” in education often raises questions about what it truly means. At ICA Edu Skills, this promise is designed to bridge the gap between learning and employability, but some students still find the idea of a "100% Job Assurance" misleading, and they struggle to find jobs through the placement support.</p>
                            <p>A student needs to understand that simply paying for a Job Assurance course doesn’t make a student employable anywhere in the world. To truly become job-ready, one must complete the structured and proven training process developed by ICA Edu Skills over 27 years. Employers, whether associated with us or not, look for candidates who possess the necessary operational skills to handle accounting tasks effectively.</p>

                            <h4 class="help-title-sub">List of ICA's Job Assurance Courses:</h4>
                            <p class="mb-2">Job Assurance applies only to the following career courses:</p>
                            <ul class="list-following">
                                <li><a href="">Certified Industrial Accountant</a></li>
                                <li><a href="">Certified Industrial Accountant Express</a></li>
                                <li><a href="">Certified Industrial Accountant Express with Zoho Books</a></li>
                                <li><a href="">Certified Industrial Accountant with SAP & Zoho Books</a></li>
                                <li><a href="">Certified Industrial Accountant with SAP</a></li>
                                <li><a href="">Certified Industrial Accountant with Zoho Books</a></li>
                                <li><a href="">Certificate in MIS Analytics</a></li>
                            </ul>
                            <p class="mt-3"><strong>N.B:</strong> - Students enrolled in other courses are not eligible for Job Assurance benefits or the placement support process tied to these programs.</p>

                            <h4 class="help-title-sub">Job Assurance Criteria:</h4>
                                <p>To qualify for placement opportunities under ICA Edu Skills’ Job Assurance, students must fulfill certain <strong>performance and discipline benchmarks</strong>. These standards reflect what the industry expects from fresh candidates entering the workforce.</p>
                                <p>The requirements are:</p>
                                <ul class="list-following">
                                    <li>Minimum 90% classroom attendance.</li>
                                    <li>At least 80% aggregate score across all internal tests.</li>
                                    <li>Mandatory participation in Personal Development Program (PDP) sessions designed to sharpen employability skills.</li>
                                    <li>Successful completion of the final assessment.</li>
                                </ul>
                                <p>The PDP includes:</p>
                                <ul class="list-following">
                                    <li>Monthly Mock Interviews (MMI)</li>
                                    <li>Group Discussions & Personal Interviews (GDPI) / Speak Out Bowled Out (SOBO)</li>
                                    <li>Resume Building Workshops</li>
                                    <li>Soft Skills Training</li>
                                </ul>
                                <p class="mt-3">Students who meet all of the above requirements are first placed into a 6-month internship with a Chartered Accountant or an organization, after which they get access to multiple interview opportunities through ICA’s placement network across India.</p>
                        </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <h3 class="help-title"><i class="fal fa-question"></i>Question 4: What makes Job Assurance different from Job Guarantee?</h3>
                        </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="table-responsive">
                                <table class="table table-responsive">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th><strong>Job Assurance</strong></th>
                                            <th><strong>Job Guarantee</strong></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>Available on</strong></td>
                                            <td>ICA Edu Skills Online Website<br /><a href="https://www.icacourse.in/" target="_blank">www.icacourse.in</a></td>
                                            <td>ICA Edu Skills Classroom Website<br /><a href="https://www.icajobguarantee.com/" target="_blank">www.icajobguarantee.com</a></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Applicability</strong></td>
                                            <td>On all <a href="https://www.icacourse.in/category/job-assurance-courses" target="_blank">Job Assurance Courses</a></td>
                                            <td>On all <a href="https://www.icajobguarantee.com/courses/accounting-course-cia" target="_blank">Job Guarantee Courses</a></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Job Card</strong></td>
                                            <td><strong>No Job Card</strong> is available</td>
                                            <td><strong>Anytime Job (ATJ) Card</strong> is available</td>
                                        </tr>                    
                                        <tr>
                                            <td><strong>Meaning</strong></td>
                                            <td>A Commitment to provide one time placement support to students however, securing placement cannot be guaranteed.</td>
                                            <td>A stronger promise that ensures continued job support (via Anytime Job Card) until the student is successfully placed.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection