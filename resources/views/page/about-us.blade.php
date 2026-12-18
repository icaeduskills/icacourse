@extends('layouts.main')
@section('content')

<section class="banner-inner">
    <div class="container">
        <div class="inner-left"><img src="/assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
        <div class="inner-right"><img src="/assets/frontend/images/round-dot.png" alt="" class="img-fluid"></div>
        <div class="inner-top"><img src="/assets/frontend/images/top.svg" alt="" class="img-fluid"></div>
        <div class="inner-animation"><img src="/assets/frontend/images/page-header-shape-2.png" alt="" class="img-fluid"></div>
        <div class="inner-bottom"><img src="/assets/frontend/images/bottom.svg" alt="" class="img-fluid"></div>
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
            <div class="col-lg-5">
                <div class="image_box shadow_1 mb-md-80">                 
                    <img src="{{ url('/assets/frontend/images/icacourse-about.webp')}}" alt="img" class="image-fit">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-title left-align">
                    <p class="subtitle">
                        <i class="fal fa-book"></i>
                        About Us
                    </p>
                    <h3 class="title">26+ Years of Educational Excellence </h3>
                    <p><span style="font-weight: 400">ICA Edu Skills is India's premier institute for account, taxation, and MIS analysis training. Our online courses go beyond the classroom, offering hands-on, real-world projects and in-house simulation software to boost your employability and prepare you for immediate professional success.</span></p>
                </div>
                <ul class="about_list row">
                    <li class="col-md-6">

                        <div class="icon">                   

                            <img src="{{ url('/assets/frontend/images/tick.png')}}" alt="img" class="image-fit">

                        </div>

                        <div class="text">
                            <h6 class="mb-2">90% Practical &amp; 10% Theory</h6>
                            <ol>
                                <li>Virtual Office - BAP</li>
                                <li>GST and ITR Filings on Simulation</li>
                                <li>JET: Journal Entry Test (Over 200+)</li>
                            </ol>
                        </div>
                    </li>
                    <li class="col-md-6">
                        <div class="icon">    
                            <img src="assets/frontend/images/tick.png" alt="img" class="image-fit"> 
                        </div>
                        <div class="text">
                            <h6 class="mb-2">Learn From Anywhere, Anytime</h6>
                            <ul>
                                <li>Self-Paced (Recordings Only): Ideal for working professionals, those with rotational shifts, new parents, or aspiring entrepreneurs.</li>
                                <li>Live Classes Only: Students, Part Time workers, Own Business</li>
                            </ul>
                        </div>

                    </li>

                    <li class="col-md-6">

                        <div class="icon">
                            <img src="{{ url('/assets/frontend/images/tick.png')}}" alt="img" class="image-fit">                       
                        </div>
                        <div class="text">
                            <h6 class="mb-2">Internship Focused Training</h6>
                            <p class="mb-0">For all Job Assured Candidates, internship is strongly suggested which helps in building stronger CV and thereby confidence before stepping into corporate world.</p>
                        </div>
                    </li>

                    <li class="col-md-6">
                        <div class="icon">                      
                            <img src="{{ url('/assets/frontend/images/tick.png')}}" alt="img" class="image-fit">
                        </div>

                        <div class="text">
                            <h6 class="mb-2">900+ Vacancies Weekly Pan-India</h6>
                            <p class="mb-0">Make your resume strong with relevant skills and practice. Get discovered by recruiters and give your career a kickstart.</p>
                        </div>
                    </li>
                </ul>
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
                        <img src="{{ url('/assets/frontend/images/About-us-Advisor-icon.png')}}" alt="img" class="image-fit">
                    </div>
                    <div class="text">
                        <h3 class="counter1 mb-0">
                            <b data-to="26+">26+</b>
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
                        <img src="{{ url('/assets/frontend/images/About-us-Review-icon.png')}}" alt="img" class="image-fit">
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
                        <img src="{{ url('/assets/frontend/images/About-us-Advisor-icon.png')}}" alt="img" class="image-fit">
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
                        <img src="{{ url('/assets/frontend/images/About-us-coach-icon.png')}}" alt="img" class="image-fit">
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

<!-- Start Awards section -->

<section class="section about_inner">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="">
                    <img src="https://www.icajobguarantee.com/assets/img/awards-recognition.png" alt="ICA Edu Skills: Awards & Recognition" class="image-fit" />
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-title left-align">
                    <p class="subtitle">
                        <i class="fal fa-book"></i>
                        Awards
                    </p>
                    <h3 class="title"> Awards & Recognition </h3>
                </div>
                <p>When we call ICA Edu Skills Pvt. Ltd. the ‘No.1 Training Institute in Accounts and Finance’, it’s not just our own claim—it’s supported by numerous respected brands and organisations that have recognised our dedication and achievements over the years.</p>
				<p>Each year, ICA Edu Skills Pvt. Ltd. receives awards and accolades that we proudly consider our badges of honour. While there isn’t enough space to showcase every recognition at once, we’re delighted to share some of our most treasured honours here.</p>
                <div class="text-center">
                   <a href="https://www.icajobguarantee.com/awards-recognitions" target="_blank" class="thm-btn bg-thm-color-three thm-color-three-shadow btn-rectangle"> View Awards <i class="fal fa-chevron-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div>    
</section>
<!-- End Awards section -->


<!-- Start Awards section -->

<section class="section about_inner">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="d-flex justify-content-center sticky-top">
                    <img src="https://www.icajobguarantee.com/assets/images/ica-edu-skills-ISO-14001-2015.webp" alt="ICA Edu Skills: An ISO 14001:2015 Institution" class="img-fluid border rounded" />
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-title left-align">
                    <p class="subtitle">
                        <i class="fal fa-book"></i>
                        Institution
                    </p>
                    <h3 class="title"> An ISO 14001:2015 Institution </h3>
                </div>
						<p> ICA Edu Skills Pvt. Ltd., a prominent name in vocational training and skill development, has reinforced its commitment to environmental sustainability by securing the ISO 14001:2015 certification. This esteemed accreditation highlights the organization’s compliance with internationally recognized standards for environmental management. </p>
					    <p> By attaining ISO 14001:2015 certification, ICA Edu Skills positions itself as a pioneer in sustainable education, showcasing its dedication to academic excellence while actively working to reduce its environmental impact. </p>
					    <ul style="color: #333!important;">
					        <li><strong>Lower Environmental Impact:</strong> ICA Edu Skills reduces its ecological footprint through efficient resource utilization, waste minimization, and pollution prevention.</li>
                            <li><strong>Improved Operational Efficiency:</strong> The ISO 14001 framework streamlines processes and mitigates environmental risks.</li>
                            <li><strong>Stronger Social Responsibility:</strong> Emphasizing sustainability underlines ICA Edu Skills’ dedication to corporate social responsibility and fostering a healthier planet.</li>
					    </ul>
                <div class="mt-5">
                   <a href="https://www.icajobguarantee.com/assets/certificates/iso/ica-edu-skills-ISO-14001-2015.pdf" target="_blank" class="thm-btn bg-thm-color-three thm-color-three-shadow btn-rectangle"> View Certificate <i class="fal fa-chevron-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div>    
</section>
<!-- End Awards section -->	



<!-- Start Awards section -->

<section class="section about_inner">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="sticky-top">
                    <img src="https://www.icajobguarantee.com/assets/images/ica-edu-skills-nsdc-partnership-certificate.webp" alt="ICA Edu Skills: An ISO 14001:2015 Institution" class="image-fit" />
                </div>
            </div>
            <div class="col-lg-7">
                <div class="section-title left-align">
                    <p class="subtitle">
                        <i class="fal fa-book"></i>
                        Certification
                    </p>
                    <h3 class="title"> NSDC Skill Partnership Certification </h3>
                </div>
                						<p> ICA Edu Skills, in collaboration with the National Skill Development Corporation (NSDC), is driving the Government of India’s “Skill India” mission by empowering young people with industry-relevant, job-ready training. </p>
					    <p> As part of this skilling partnership, ICA Edu Skills offers government-recognised, industry-aligned programs that prepare students to meet the evolving demands of the workforce. </p>
					    <ul style="color: #333!important;">
					        <li><strong>Assured Quality:</strong> All training programs adhere to NSDC’s guidelines and are aligned with the National Skills Qualification Framework (NSQF).</li>
                            <li><strong>Greater Credibility:</strong> Learners are awarded a co-branded certificate from ICA Edu Skills and NSDC, widely recognised and valued by employers.</li>
                            <li><strong>Enhanced Employability:</strong> With a blend of practical training and dedicated placement support, ICA Edu Skills helps students secure rewarding career opportunities.</li>
					    </ul>
                <div class="text-center mt-5">
                   <a href="https://www.icajobguarantee.com/assets/certificates/nsdc/ica-edu-skills-nsdc-partnership-certificate.pdf" target="_blank" class="thm-btn bg-thm-color-three thm-color-three-shadow btn-rectangle"> View Certificate <i class="fal fa-chevron-right ml-2"></i></a>
                </div>
            </div>
        </div>
    </div>    
</section>
<!-- End Awards section -->
		
		
		


<!-- Start Team Management Section -->
<section  class="section">
	<div class="container">
		<div class="section-title mb35 headline text-left">
			<span class="subtitle ml42  text-uppercase">Team</span>
			<h3 class="title"> Management Team </h3>
		</div>
		<div class="row">
			<div class="col-xl-3 col-sm-6">
                <div class="team_card">
                    <div class="team_image">
                        <img src="{{ url('/assets/frontend/images/team/nks.webp')}}" alt="Dr.Narendra Shyamsukha">
                        <div class="team_card_hover">
                            <div class="instructor-card__info">
                                <h3 class="instructor-card__name">
                                    Dr.Narendra Shyamsukha
                                </h3>
                                <h6 class="instructor-card__designation">Chairman</h6>
                            </div>
                        </div>
                    </div>
                </div>
		    </div>

            <div class="col-xl-3 col-sm-6">
                <div class="team_card">
                    <div class="team_image">
                        <img src="{{ url('/assets/frontend/images/team/ankit.webp')}}" alt="Ankit Shyamsukha">
                        <div class="team_card_hover">
                            <div class="instructor-card__info">
                                <h3 class="instructor-card__name">
                                    Ankit Shyamsukha
                                </h3>
                                <h6 class="instructor-card__designation">CEO</h6>
                            </div>
                        </div>
                    </div>
                </div>
		    </div>

            <div class="col-xl-3 col-sm-6">
                <div class="team_card">
                    <div class="team_image">
                        <img src="{{ url('/assets/frontend/images/team/kanhaiya.webp')}}" alt="Kanhaiya Poddar">
                        <div class="team_card_hover">
                            <div class="instructor-card__info">
                                <h3 class="instructor-card__name">
                                    Kanhaiya Poddar
                                </h3>
                                <h6 class="instructor-card__designation">CFO</h6>
                            </div>
                        </div>
                    </div>
                </div>
		    </div>

            <div class="col-xl-3 col-sm-6">
                <div class="team_card">
                    <div class="team_image">
                        <img src="https://dummyimage.com/390x450" alt="Kanhaiya Poddar">
                        <div class="team_card_hover">
                            <div class="instructor-card__info">
                                <h3 class="instructor-card__name">
                                    Shreya Dugar Shyamsukha
                                </h3>
                                <h6 class="instructor-card__designation"> Team Leader</h6>
                            </div>
                        </div>
                    </div>
                </div>
		    </div>
		</div>
</section>
@endsection