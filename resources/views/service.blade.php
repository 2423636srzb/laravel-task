@extends('layouts.app')

@section('title', 'Area Rug Cleaning')

@section('content')

    <section class="hero-section text-center d-flex align-items-center justify-content-center">
    <img src="{{ asset('asset/images/OSK.jpeg') }}" 
             alt="Professional Rug Cleaning Banner" 
             class="hero-banner-img" 
             loading="eager">
        <div class="hero-overlay"></div>
        <div class="container position-relative" style="z-index: 10;">
            <h1 class="display-4 text-light mb-3">Professional <span class="text-primary-blue">Area Rug Cleaning</span></h1>
            <p class="lead text-light mb-4">Expert Area Rug Cleaning to Revive Your Rug's Beauty. Brooklyn's Most Trusted Rug Cleaning Service.</p>
            <a href="#" class="btn btn-outline-primary-custom btn-lg me-2">Book a Cleaner</a>
            <button id="callNowBtn" class="btn btn-primary-custom btn-lg">Call Now</button>
        </div>
    </section>

    <section class="p-3 section-title-bg text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8">
                    <h4 class="m-0 text-light fw-bold">Get 20% Off On Our Commercial Services | Limited Time Offer!</h4>
                </div>
            </div>
        </div>
    </section>

    <section>
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="p-4 why-essential-content">
                    
                    <!-- Subtitle and Line (Matching Image: About Us ---) -->
                    <div class="section-subtitle mb-4">
                        <small class="text-dark fw-bold">About Us</small>
                    </div>

                    <!-- Main Heading: Note the use of <span class="text-primary-blue"> -->
                    <h2 class="mt-2 mb-4">
                        Why <span class="text-primary-blue">Professional</span> Area Rug Cleaning is Essential?
                    </h2>
                    
                    <!-- Highlighted Quote (Matching Image: Blue vertical line) -->
                    <div class="highlighted-quote mb-4">
                        <p class="mb-0">Your area rugs are more than just floor coverings, they are investments that add warmth and style to your home. Professional care ensures their longevity and aesthetic value.</p>
                    </div>

                    <!-- Second Paragraph -->
                    <p class="mb-4">Your area rugs are more than just floor coverings, they are investments that your area rugs are more than just floor coverings, they are investments that they are.</p>
                    
                    <!-- Button and List Side-by-Side (New Layout) -->
                    <div class="d-flex align-items-center gap-4">
                        <button id="getQuoteBtn" class="btn btn-primary-custom">Get a Quote</button>
                        
                        <!-- List Items (Styled as bullets in CSS) -->
                        <ul class="list-unstyled why-us-list mb-0">
                            <li>Professional Care</li>
                            <li>Eco-Friendly Environment</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Modified col-lg-6 to use custom styles for full coverage -->
            <div class="col-lg-6 image-fill-container">
                {{-- IMAGE 1: Cleaner in action for "Why Essential" section --}}
                <!-- Added 'full-cover-img' class to the image -->
                <img src="{{ asset('asset/images/rug.jpg') }}" class="img-fluid rounded shadow-lg full-cover-img" alt="Professional rug cleaning machine in use" loading="lazy">
            </div>
        </div>
    </div>
</section>



    <hr class="my-5">

    <section class="py-5 process-section" style="background-color: var(--secondary-bg, #f7fbff);">
  <div class="container text-center">
    <div class="position-relative process-wrapper">

      <div class="process-step step-01">
        <div class="step-number badge-blue">01</div>
        <div class="step-box light-box shape-bl">
          <h5>Fiber Identification</h5>
          <p>We carefully inspect your rug and identify the fiber type.</p>
        </div>
      </div>

      <div class="process-step step-02">
        <div class="step-number badge-white">02</div>
        <div class="step-box blue-box shape-bl">
          <h5>Fiber Identification</h5>
          <p>We carefully inspect your rug and identify the fiber type.</p>
        </div>
      </div>

      <div class="process-center-img" aria-hidden="true">
        <img src="asset/images/rug.jpg"
              class="img-fluid" alt="Rug Center Image" />
      </div>

      <div class="process-step step-03">
        <div class="step-number badge-white">03</div>
        <div class="step-box blue-box shape-bl">
          <h5>Fiber Identification</h5>
          <p>We carefully inspect your rug and identify the fiber type.</p>
        </div>
      </div>

      <div class="process-step step-04">
        <div class="step-number badge-blue">04</div>
        <div class="step-box light-box shape-bl">
          <h5>Fiber Identification</h5>
          <p>We carefully inspect your rug and identify the fiber type.</p>
        </div>
      </div>

    </div>
  </div>
</section>


<hr class="my-5">
<section>
    <div class="container-fluid">
        <div class="row align-items-center">

        <div class="col-lg-6 image-fill-container">
                {{-- IMAGE 1: Cleaner in action for "Why Essential" section --}}
                <!-- Added 'full-cover-img' class to the image -->
                <img src="{{ asset('asset/images/rug.jpg') }}" class="img-fluid rounded shadow-lg full-cover-img" alt="Professional rug cleaning machine in use" loading="lazy">
            </div>
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="p-4 why-essential-content">
                    
                    <!-- Subtitle and Line (Matching Image: About Us ---) -->
                    <div class="section-subtitle mb-4">
                        <small class="text-dark fw-bold">About Us</small>
                    </div>

                    <!-- Main Heading: Note the use of <span class="text-primary-blue"> -->
                    <h2 class="mt-2 mb-4">
                        Why <span class="text-primary-blue">Professional</span> Area Rug Cleaning is Essential?
                    </h2>
                    
                    <!-- Highlighted Quote (Matching Image: Blue vertical line) -->
                    <div class="highlighted-quote mb-4">
                        <p class="mb-0">Your area rugs are more than just floor coverings, they are investments that add warmth and style to your home. Professional care ensures their longevity and aesthetic value.</p>
                    </div>

                    <!-- Second Paragraph -->
                    <p class="mb-4">Your area rugs are more than just floor coverings, they are investments that your area rugs are more than just floor coverings, they are investments that they are.</p>
                    
                    <!-- Button and List Side-by-Side (New Layout) -->
                    <div class="d-flex align-items-center gap-4">
                        <button id="getQuoteBtn" class="btn btn-primary-custom">Get a Quote</button>
                        
                        <!-- List Items (Styled as bullets in CSS) -->
                        <ul class="list-unstyled why-us-list mb-0">
                            <li>Professional Care</li>
                            <li>Eco-Friendly Environment</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- Modified col-lg-6 to use custom styles for full coverage -->
          
        </div>
    </div>
</section>
<hr class="my-5">

    <section class="section-title-bg">
        <div class="container text-center">
            <small class="text-light our-text">Our Work</small>
            <h2 class="text-light mb-0">Our Recent Projects</h2>
        </div>
    </section>
    
    <section class="py-5 before-after-section">
    <div class="container">
        <div class="row text-center justify-content-center">
            
            <div class="col-md-5 mb-4">
                <h3 class="before-after-title">Before</h3>
                <div class="img-portrait-wrapper">
                    {{-- IMAGE 3: Before Rug --}}
                    <img src="{{ asset('asset/images/rug.jpg') }}" class="img-fluid border shadow-sm" alt="Rug before cleaning" loading="lazy">
                </div>
            </div>
            
            <div class="col-md-5 mb-4">
                <h3 class="before-after-title">After</h3>
                <div class="img-portrait-wrapper">
                    {{-- IMAGE 4: After Rug --}}
                    <img src="{{ asset('asset/images/rug.jpg') }}" class="img-fluid border shadow-sm" alt="Rug after cleaning" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="py-5" style="background: url('{{ asset('asset/images/OSK.jpeg') }}') no-repeat center center/cover;">
        <div class="container text-center text-light py-5">
            <small>Feel Free to Contact Us</small>
            <h2 class="display-5 mb-4 text-light fw-bold">Give Your Heirloom Rugs the Care They Deserve</h2>
            <a href="#" class="btn btn-primary-custom btn-lg me-3">Get Our Service</a>
            <a href="#" class="btn btn-primary-custom btn-lg">Contact Us</a>
        </div>
    </section>

    <section class="secondary-bg-section">
        <div class="container">
            <div class="text-center mb-5">
                <small class="text-muted faq-header">FAQ's</small>
                <h2 class="text-dark">Get <span class="text-blue-main"> Every Answers </span> From Here.</h2>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                    1. Can you remove old, set-in stains from my area rug?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. Our multi-step process is specifically designed to tackle tough, set-in stains. We use specialized solutions and techniques to break down and lift away stubborn spots like **wine, pet, and coffee stains** without damaging the fibers.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    2. Is your cleaning process safe for delicate or antique area rugs?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Absolutely. We begin with **Fiber Identification** (Step 01 of our process) to ensure we use only the gentlest, non-abrasive methods and pH-balanced cleaners appropriate for **wool, silk, and antique fibers**. Your valuable rugs are safe with us.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    3. How do you remove pet odors from area rugs?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We use a deep, soaking process and specialized **enzyme-based treatments** that break down the odor-causing bacteria at the molecular level, completely eliminating the scent rather than just masking it.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    4. How long does the area rug cleaning process take?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    The full in-house cleaning process (from wash to final drying) typically takes **7 to 10 days**. This duration ensures your rug is properly dried in a climate-controlled environment, which is crucial to prevent mold and mildew.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    5. Do you offer pickup and delivery for area rug cleaning services?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we provide **complimentary pickup and delivery** services within the Brooklyn area for your convenience. Simply schedule your service, and we'll handle the logistics!
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection