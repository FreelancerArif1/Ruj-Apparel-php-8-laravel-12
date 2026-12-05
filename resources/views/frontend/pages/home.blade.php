@extends('frontend.layouts.app')
@section('title', 'Home | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')
<main id="homepage" style="background-image: url(/frontend/assets/img/footer/footer-bg-larged.jpg)">

  


 <!-- ========== HERO SECTION ========== -->
  <!-- <section id="home" class="hero-section">
    <div class="container">
      <div class="row align-items-center min-vh-75">
        <div class="col-lg-10">
          <h1 class="hero-title display-2 fw-bold mb-3">
            <span class="text-dark-changed"> 
              {!! Helper::getSettings('homepageheadline') !!}
            </span>
          </h1>
          <p class="hero-subtitle lead text-muted mb-4 col-lg-10">
          Shanghai Welly International Trading Ltd. is a professional international sourcing and trading company headquartered in Shanghai, China, conveniently located near Hongqiao Airport and Railway Station. We care about what our clients actually need and help them solve the issues, instead of just selling what we have.    
         
        </p>
          <div class="d-flex flex-wrap gap-3 home_banner_button">
            <a href="#services" class="btn btn-danger btn-lg px-4"> Solutions</a>
            <a href="/contact-us" class="btn btn-danger btn-lg px-4">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  
<section class="hero-section-2">
  <div class="container">
        <div class="hero-social d-none d-lg-flex">
      <div class="social_bar">
        <a href="{{ Helper::getSettings('facebook_link') ?: '#' }}" class="text-muted me-3"> <i class="fa fa-facebook" aria-hidden="true"></i></i> Facebook</a>
        <a href="{{ Helper::getSettings('linkedin_link') ?: '#' }}" class="text-muted me-3"> <i class="fa fa-linkedin" aria-hidden="true"></i> Linkedin </a>
        <a href="{{ Helper::getSettings('twitter_link') ?: '#' }}" class="text-muted me-3"> <i class="fa fa-twitter" aria-hidden="true"></i> Twitter</a>
        <a href="{{ Helper::getSettings('youtube_link') ?: '#' }}" class="text-muted me-3"> <i class="fa fa-youtube-play" aria-hidden="true"></i> Youtube</a>
      </div>
    </div>
  </div>
</section> -->


@php
    $slides = $slides ?? [
        [
            'video' => asset('/slider/1.mp4'),
            'poster' => asset('/slider/slider1.PNG'),
            'title' => 'Ruja Apparels',
            'description' => 'Ruja Apparels are an trading company in Bangladesh. We have good number of associated factory partners, where we produce any kind of garments in Knit, Woven and Sweaters for Men’s, Ladies and Children.',
            'primary_btn_text' => 'PRODUCTS',
            'primary_btn_url' => '#',
            'secondary_btn_text' => 'SERVICES',
            'secondary_btn_url' => '#',
            'stats' => [
                ['value' => '6+', 'label' => 'YEARS OF EXPERIENCE'],
                ['value' => '6+', 'label' => 'COUNTRIES SERVED'],
                ['value' => '36M+', 'label' => 'GARMENTS DELIVERED'],
                ['value' => '163+', 'label' => 'GLOBAL PARTNERS'],
            ],
        ],
        [
            'video' => asset('/slider/3.mp4'),
            'poster' => asset('/slider/slider2.PNG'),
            'title' => 'Kinder Collections',
            'description' => 'Ruja Apparels are an trading company in Bangladesh. We have good number of associated factory partners, where we produce any kind of garments in Knit, Woven and Sweaters for Men’s, Ladies and Children.',
            'primary_btn_text' => 'PRODUCTS',
            'primary_btn_url' => '#',
            'secondary_btn_text' => 'SERVICES',
            'secondary_btn_url' => '#',
            'stats' => [
                ['value' => '100%', 'label' => 'COMPLIANT FACILITIES'],
                ['value' => '250+', 'label' => 'SKILLED ARTISANS'],
                ['value' => '45+', 'label' => 'FABRIC INNOVATIONS'],
                ['value' => '24/7', 'label' => 'BUYER SUPPORT'],
            ],
        ],
    ];
@endphp

<section class="ruja-hero-section position-relative overflow-hidden">
    <div class="swiper rujaHeroSwiper h-100">
        <div class="swiper-wrapper">
            @foreach($slides as $index => $slide)
                <div class="swiper-slide ruja-hero-slide position-relative">
                    {{-- Background Video --}}
                    <video
                        class="ruja-hero-video"
                        muted
                        loop
                        playsinline
                        preload="{{ $index === 0 ? 'auto' : 'metadata' }}"
                        poster="{{ $slide['poster'] ?? '' }}"
                    >
                        <source src="{{ $slide['video'] }}" type="video/mp4">
                    </video>

                    {{-- Soft Light Overlay for Readability --}}
                    <div class="ruja-hero-overlay"></div>

                    {{-- Slide Content --}}
                    <div class="container h-100 position-relative z-2 d-flex flex-column justify-content-between py-5">
                        <div class="row my-auto pt-3">
                            <div class="col-12 col-lg-7 col-xl-6">
                                <h1 class="ruja-hero-title mb-3">
                                    {{ $slide['title'] }}
                                </h1>

                                <p class="ruja-hero-desc mb-4">
                                    {{ $slide['description'] }}
                                </p>

                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    @if(!empty($slide['primary_btn_text']))
                                        <a href="{{ $slide['primary_btn_url'] ?? '#' }}" class="btn ruja-btn-primary">
                                            <span>{{ $slide['primary_btn_text'] }}</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                                <polyline points="7 7 17 7 17 17"></polyline>
                                            </svg>
                                        </a>
                                    @endif

                                    @if(!empty($slide['secondary_btn_text']))
                                        <a href="{{ $slide['secondary_btn_url'] ?? '#' }}" class="btn ruja-btn-outline">
                                            {{ $slide['secondary_btn_text'] }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Bottom Stats Row --}}
                        @if(!empty($slide['stats']))
                            <div class="row g-4 pt-4 mt-2 border-top border-dark border-opacity-10">
                                @foreach($slide['stats'] as $stat)
                                    <div class="col-2 col-md-2">
                                        <div class="ruja-stat-number">{{ $stat['value'] }}</div>
                                        <div class="ruja-stat-label">{{ $stat['label'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    <div class="swiper-button-prev ruja-swiper-nav" aria-label="Previous slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="36" viewBox="0 0 22 36" fill="none" aria-hidden="true">
            <path d="M18 3L4 18L18 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>

    <div class="swiper-button-next ruja-swiper-nav" aria-label="Next slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="36" viewBox="0 0 22 36" fill="none" aria-hidden="true">
            <path d="M4 3L18 18L4 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    </div>
</section>


@php
    $capabilities = $capabilities ?? [
        'Ensure Compliance & Safety Team',
        'Design & Product Development',
        'Merchandising Team',
        'QC, QA Team',
        'Shipping & Logistics',
        'Lab Testing',
        'Inspection',
    ];
@endphp

<section class="capability-ticker-wrapper w-100 overflow-hidden" aria-label="Capabilities">
    <div class="container-fluid px-0">
        <div class="swiper capability-ticker-swiper">
            <div class="swiper-wrapper align-items-center">
                @foreach (array_merge($capabilities, $capabilities) as $label)
                    <div class="swiper-slide w-auto d-flex align-items-center">
                        <span class="capability-dot" aria-hidden="true">&bull;</span>
                        <span class="capability-label text-uppercase text-white fw-semibold">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>





<!-- ======About Us Start====== -->
 <section id="about_us_ruja">
    
<div class="container">
    <div class="about_us_container"> 
  <div class="contentLeft">
    <div class="row">
        <div class="imgWrapper">
            <img src="/uploads/about/2.png" alt="">
        </div>
        <div class="imgWrapper">
             <img src="/uploads/about/1.png" alt="">
        </div>
        <div class="imgWrapper">
             <img src="/uploads/about/3.png" alt="">
        </div>
        <div class="imgWrapper">
             <img src="/uploads/about/4.png" alt="">
        </div>
    </div>
  </div>
  <div class="contentRight">
    <div class="content about_us_content">
      <h2>About Us</h2>
      <p>
            Ruja Apparels company established by some energetic, enthusiasm group of people who has Textile education background and more than 15 years working experience in factories as well as buying and liaison office.
             
            We are always ready to take the challenge of meeting buyers demand for all sort of high quality garments as per buyer’s requirement. We welcome customers from all over the world, and in return allow us to prove to you that Ruja Apparels can be your best source of buying. We always keep our promises to keep a good and long term business relationship to our customers all over the world.
      </p>
        <a href="#" class="btn ruja-btn-primary">
            <span>Read More</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="7" y1="17" x2="17" y2="7"></line>
                <polyline points="7 7 17 7 17 17"></polyline>
            </svg>
        </a>
    </div>
  </div>
</div>
</div>
 </section>
<!-- ======About Us End====== -->













    <!-- ========== Company Introduction ========== -->
  <!-- <section id="about-us" class="bg-light">
    <div class="about_overlay">
    <div class="container py-4">
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3"> Company <br> Introduction</h2>
        <p class="text-muted col-lg-10 mx-auto company_introduction">
        {{ Helper::getSettings('application_toll_free') ?: '#' }}</p>
      </div>
    </div>
    </div>
  </section> -->



  <!-- ========== CORE SOLUTIONS ========== -->
  <!-- <section id="services" class="py-5 bg-light">
    <div class="container py-4">
      <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3"> Our Specialities</h2>
        <p class="text-muted col-lg-8 mx-auto">
          Choose a partner that covers the full stack—fixtures, dispensing, and MRO—so you spend less time coordinating vendors and more time hitting yield, takt, and budget. We standardize what should be standard, and custom-engineer what must be bespoke.
        </p>
      </div>

      <div class="row g-4" id="solutionsGrid2">
              
      @foreach($services as $service)
      <div class="col-6 col-md-4 col-lg-4 col-xl-2 service_single">
       
      <a href="/service/{{ $service->slug }}">
        <div class="solution-item">
          <div class="icon-wrap">
           {!! $service->icon !!}
          </div>
          <h6>{{ $service->title }}</h6>
        </div>
        </a>


      </div>
      @endforeach


      </div>
    </div>
  </section> -->




  <!-- ========== TESTIMONIALS ========== -->
  <!-- <section class="py-5">
    <div class="container py-4">
      <div class="text-center mb-5">
        <p class="text-uppercase text-danger fw-semibold small letter-spacing mb-2">Testimonial</p>
        <h2 class="display-5 fw-bold mb-3">What Our Clients Say</h2>
        
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="testimonial-card card border-0 shadow-sm h-100">
            <div class="card-body p-4">
              <div class="mb-3 text-warning">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="card-text text-muted mb-4">"Their attention to detail and commitment to quality set them apart in the industry."</p>
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <div class="avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">NA</div>
                </div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Nguyễn Minh Anh</h6>
                  <small class="text-muted">Operations Director · Client</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card card border-0 shadow-sm h-100">
            <div class="card-body p-4">
              <div class="mb-3 text-warning">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="card-text text-muted mb-4">"Impressed by their dedication to excellence. Would not hesitate to work with them again."</p>
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <div class="avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">AL</div>
                </div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Adrian Lim</h6>
                  <small class="text-muted">Production Manager · Partner</small>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial-card card border-0 shadow-sm h-100">
            <div class="card-body p-4">
              <div class="mb-3 text-warning">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
              </div>
              <p class="card-text text-muted mb-4">"Outstanding craftsmanship and reliability define this company. Thank you!"</p>
              <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                  <div class="avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;">PC</div>
                </div>
                <div class="ms-3">
                  <h6 class="mb-0 fw-bold">Paula Carson</h6>
                  <small class="text-muted">Client</small>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section> -->



 <!-- ========== GALLERY ========== -->
<!-- <section id="introduction" class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Our Gallery</h2>
            
            
            <div class="row gallery_images">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center gap-2" id="category-filters">
                        <button type="button" 
                                class="btn btn-outline-primary active filter-btn" 
                                data-filter="all">
                            All
                        </button>

                        @foreach($categories as $category)
                            <button type="button" 
                                    class="btn btn-outline-primary filter-btn" 
                                    data-filter="{{ Str::slug($category->id) }}">
                                {{ $category->title }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="row g-4" id="gallery">
                @forelse($images as $image)
                    <div class="col-4 col-sm-6 col-md-4 col-lg-3 gallery-item" 
                         data-category="{{ Str::slug($image->slier_for) }}">
                        <div class="card h-100 border-0 shadow-sm overflow-hidden img-popup-card">
                            <div class="ratio ratio-4x3 img-popup-trigger" style="cursor: pointer;">
                                <img src="{{ $image->image }}" 
                                     class="card-img-top object-fit-cover img-popup-target" 
                                     alt="{{ $image->title }}"
                                     loading="lazy">
                                <div class="img-popup-overlay">
                                    <span class="img-popup-zoom-icon">&#128065;</span>
                                </div>
                            </div>
                            <div class="card-body text-start">
                                <h6 class="card-title mb-1 img-popup-title">{{ $image->title }}</h6>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">No images found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</section> -->

<!-- Unique Popup Slider Modal -->
<!-- <div class="img-slider-modal-overlay" id="imgSliderModal">
    <button type="button" class="img-slider-btn img-slider-close" id="imgSliderClose">&times;</button>
    
    <button type="button" class="img-slider-btn img-slider-prev" id="imgSliderPrev">&#10094;</button>
    
    <div class="img-slider-modal-content">
        <img id="imgSliderActiveImg" src="" alt="Popup Image">
        <div class="img-slider-caption" id="imgSliderCaption"></div>
        <div class="img-slider-counter" id="imgSliderCounter">1 / 1</div>
    </div>

    <button type="button" class="img-slider-btn img-slider-next" id="imgSliderNext">&#10095;</button>
</div> -->





    <!-- ========== Our team ========== -->
    <!-- <section class="our-team-section">
        <div class="container">

          <div class="row">
            <div class="text-center mb-5">
              <h2 class="display-5 fw-bold mb-3"> Company  <br> Members </h2>
            </div>
          </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="/uploads/team/KageiHua.png">
                        </div>
                        <div class="team-content">
                            <h3 class="title">Kagei Hua</h3>
                            <span class="post">Chairman</span>
                        </div>
                        <ul class="social">
                            <li>
                                <a href="#"  target="_blank"class="fa fa-facebook"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-twitter"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-instagram"></a>
                                
                            </li>
                            <li>
                                <a href="#" class="fa fa-linkedin"></a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="/uploads/team/ChrisWang.png">
                        </div>
                        <div class="team-content">
                            <h3 class="title">Chris Wang</h3>
                            <span class="post">Chief Executive Officer (CEO)</span>
                        </div>
                        <ul class="social">
                            <li>
                                <a href="#" class="fa fa-facebook"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-twitter"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-instagram"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-linkedin"></a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="/uploads/team/VincentLiu.png">
                        </div>
                        <div class="team-content">
                            <h3 class="title">Vincent Liu</h3>
                            <span class="post">Chief Operational Officer (COO) </span>
                        </div>
                        <ul class="social">
                            <li>
                                <a href="#" class="fa fa-facebook"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-twitter"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-instagram"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-linkedin"></a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="our-team">
                        <div class="pic">
                            <img src="/uploads/team/RosaHua.png">
                        </div>
                        <div class="team-content">
                            <h3 class="title">Rosa Hua</h3>
                            <span class="post">Executive Consultant (EC) </span>
                        </div>
                        <ul class="social">
                            <li>
                                <a href="#" class="fa fa-facebook"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-twitter"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-instagram"></a>
                            </li>
                            <li>
                                <a href="#" class="fa fa-linkedin"></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section> -->










  <!-- ========== CONTACT / CTA ========== -->
  <!-- <section id="contact" class="py-5 bg-danger text-white bg-welly2">
    <div class="container py-5 text-center">
       <h2 class="display-4 fw-bold mb-3">Get in touch!</h2>
      <p class="lead mb-4 col-lg-6 mx-auto opacity-90">
        Ready to improve your production line? Reach out for a consultation or request a quote today.
      </p>
      <a href="https://mail.google.com/mail/?view=cm&fs=1&to={{ Helper::getSettings('application_email') }}"
   target="_blank"
   class="btn btn-light btn-lg px-5 me-2 mb-2">
    Email Us
</a>
      <a href="#contact-form" class="btn btn-outline-light btn-lg px-5 mb-2" data-bs-toggle="collapse" data-bs-target="#contactForm">Send Message</a>
      
      <div class="collapse mt-5" id="contactForm">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <form action="{{ route('contact.submit') }}" method="POST" id="contactFormEl" class="text-start bg-white text-dark p-4 p-md-5 rounded-3 shadow">
              @csrf  
            <div class="row g-3">
                <div class="col-md-6">
                  <label for="name" class="form-label">Your Name</label>
                  <input type="text" class="form-control" id="name" name="name" required placeholder="Your Name">
                </div>
                <div class="col-md-6">
                  <label for="name" class="form-label">Your Phone</label>
                  <input type="text" class="form-control" id="name" name="phone" required placeholder="Your Name">
                </div>


                <div class="col-md-6">
                  <label for="email" class="form-label">Email Address</label>
                  <input type="email" class="form-control" id="email" name="email" required placeholder="Your Email">
                </div>
                <div class="col-6">
                  <label for="subject" class="form-label">Subject</label>
                  <input type="text" class="form-control" id="subject" name="subject" required placeholder="Subject">
                </div>
                <div class="col-12">
                  <label for="message" class="form-label">Message</label>
                  <textarea class="form-control" id="message" rows="4"  name="message" required placeholder="Write Message"></textarea>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-danger w-100 py-2">Send Message</button>
                </div>


                <div class="row">
                    <div class="col-md-12">
                        @if (Session::has('success'))
                            <div class="alert alert-success">{{ Session::get('success') }}</div>
                        @endif

                        @if (Session::has('error'))
                            <div class="alert alert-danger">{{ Session::get('error') }}</div>
                        @endif
                    </div>
                </div>



              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section> -->



<script>
  document.addEventListener('DOMContentLoaded', () => {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Remove active class from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            button.classList.add('active');

            const selectedFilter = button.getAttribute('data-filter');

            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');

                if (selectedFilter === 'all' || selectedFilter === itemCategory) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});






















document.addEventListener('DOMContentLoaded', () => {
    // Dynamic Modal Elements
    const modal = document.getElementById('imgSliderModal');
    const modalImg = document.getElementById('imgSliderActiveImg');
    const modalCaption = document.getElementById('imgSliderCaption');
    const modalCounter = document.getElementById('imgSliderCounter');
    const btnClose = document.getElementById('imgSliderClose');
    const btnPrev = document.getElementById('imgSliderPrev');
    const btnNext = document.getElementById('imgSliderNext');

    let visibleItems = [];
    let currentIndex = 0;

    // Helper: Refresh list of currently visible gallery items (handles category filtering automatically)
    function updateVisibleGallery() {
        visibleItems = Array.from(document.querySelectorAll('.gallery-item'))
            .filter(item => item.style.display !== 'none');
    }

    // Function to render the popup content at current index
    function showImage(index) {
        if (visibleItems.length === 0) return;

        // Wrap around limits
        if (index < 0) currentIndex = visibleItems.length - 1;
        else if (index >= visibleItems.length) currentIndex = 0;
        else currentIndex = index;

        const currentItem = visibleItems[currentIndex];
        const imgEl = currentItem.querySelector('.img-popup-target');
        const titleEl = currentItem.querySelector('.img-popup-title');

        modalImg.src = imgEl ? imgEl.src : '';
        modalCaption.textContent = titleEl ? titleEl.textContent : '';
        modalCounter.textContent = `${currentIndex + 1} / ${visibleItems.length}`;
    }

    // Open Modal Function
    function openModal(itemElement) {
        updateVisibleGallery();
        currentIndex = visibleItems.indexOf(itemElement);
        if (currentIndex === -1) currentIndex = 0;

        showImage(currentIndex);
        modal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent page scroll
    }

    // Close Modal Function
    function closeModal() {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }

    // Bind Click Listener on Gallery Items
    document.querySelectorAll('.gallery-item').forEach(item => {
        const trigger = item.querySelector('.img-popup-trigger');
        if (trigger) {
            trigger.addEventListener('click', () => openModal(item));
        }
    });

    // Control Event Listeners
    btnClose.addEventListener('click', closeModal);
    btnNext.addEventListener('click', () => showImage(currentIndex + 1));
    btnPrev.addEventListener('click', () => showImage(currentIndex - 1));

    // Close Modal when clicking background overlay
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    // Keyboard Navigation (Esc, Left Arrow, Right Arrow)
    document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('active')) return;
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowRight') showImage(currentIndex + 1);
        if (e.key === 'ArrowLeft') showImage(currentIndex - 1);
    });

    // Category Filtering Logic
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');

    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getAttribute('data-filter');

            galleryItems.forEach(item => {
                const category = item.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });

            // Update visible list for popup slider
            updateVisibleGallery();
        });
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiperEl = document.querySelector('.rujaHeroSwiper');
        if (!swiperEl || typeof Swiper === 'undefined') return;

        function syncSlideVideos(swiperInstance) {
            swiperInstance.slides.forEach((slide) => {
                const video = slide.querySelector('video.ruja-hero-video');
                if (!video) return;
                video.pause();
            });

            const activeSlide = swiperInstance.slides[swiperInstance.activeIndex];
            if (!activeSlide) return;

            const activeVideo = activeSlide.querySelector('video.ruja-hero-video');
            if (activeVideo) {
                activeVideo.currentTime = 0;
                const playPromise = activeVideo.play();
                if (playPromise !== undefined) {
                    playPromise.catch(() => {
                        // Autoplay blocked by browser policy; poster remains visible
                    });
                }
            }
        }

        const heroSwiper = new Swiper('.rujaHeroSwiper', {
            loop: true,
            speed: 700,
            effect: 'fade',
            fadeEffect: {
                crossFade: true,
            },
            autoplay: {
                delay: 7000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.ruja-swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            on: {
                init: function () {
                    syncSlideVideos(this);
                },
                slideChangeTransitionStart: function () {
                    syncSlideVideos(this);
                },
            },
        });
    });
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    const tickerEl = document.querySelector('.capability-ticker-swiper');
    if (!tickerEl || typeof Swiper === 'undefined') return;

    new Swiper(tickerEl, {
        slidesPerView: 'auto',
        spaceBetween: 0,
        loop: true,
        speed: 5500,
        allowTouchMove: false,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
    });
});
</script>

</main>
@endsection

