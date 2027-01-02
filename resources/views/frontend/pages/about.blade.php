@extends('frontend.layouts.app')
@section('title', 'About Us | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')
    <main id="about_page">
    <style>
        .trusted_by-section {
            background: #F5F1E8;
        }
        .trusted_by-heading{
            text-align: center;
            font-size: 25px;
            text-transform: capitalize;
            padding-bottom: 20px;
        }
        .trusted_by-eyebrow{
            margin: 0 auto;
            display: grid;
            line-height: 40px;
                text-align: center;
        }
        .about_page_approch_card p{
            font-size: 12px;
        }
    </style>



    @php
        $bannerImage = '/uploads/about/img.png';
    @endphp
    <!-- ======Banner Start====== -->
    <section class="about_page_banner_section position-relative overflow-hidden">
        <img src="{{ $about->values_image }}" alt="" class="about_page_banner_bg_media">
        <div class="about_page_banner_overlay"></div>

        <div class="container position-relative about_page_banner_container">
            <div class="row align-items-center about_page_banner_row">
                <div class="col-lg-6 col-md-8 col-12 about_page_banner_content">
                    <div class="about_page_banner_eyebrow_wrap d-flex align-items-center">
                        <span class="about_page_banner_line"></span>
                        <span class="about_page_banner_eyebrow">
                            Ruja Apparels
                        </span>
                    </div>

                    <h1 class="about_page_banner_title">
                        <span class="about_page_banner_title_bold">
                              {!! $about->values_title !!}
                        </span>
                    </h1>

                    <p class="about_page_banner_description">
                        {!!  $about->baner_description !!}
                    </p>

                    <div class="mt-2 about_page_banner_actions d-flex flex-wrap align-items-center">
                        <a href="/contact-us"
                        class="btn about_page_banner_btn about_page_banner_btn_primary">
                            WORK WITH US
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ======Banner End====== -->

    <!-- ======Our Story Start====== -->
    <section class="about_page_banner_section position-relative overflow-hidden bg-light">
        <div class="container position-relative about_page_banner_container">
            <div class="row align-items-center about_page_banner_row">
                <div class="col-lg-6 col-md-8 col-12">
                    <div class="about_page_banner_eyebrow_wrap d-flex align-items-center">
                        <span class="about_page_banner_line"></span>
                        <span class="about_page_banner_eyebrow">
                           Our Story
                        </span>
                    </div>

                    <h1 class="about_page_banner_title">
                        <span class="about_page_banner_title_bold">
                            {!! $about->story_title !!}
                        </span>
                    </h1>

                    <p class="about_page_banner_description">
                        {!!  $about->baner_description !!}
                    </p>

                    <div class="mt-2 about_page_banner_actions d-flex flex-wrap align-items-center">
                        <a href="/contact-us"
                        class="btn about_page_banner_btn about_page_banner_btn_primary">
                            WORK WITH US
                        </a>

                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    <div class="aboutpage_gallery_slider_section justify-content-center">
                        <div class="aboutpage_gallery_slider_wrapper">
                            <div class="swiper aboutpage_gallery_slider_main">
                                <div class="swiper-wrapper">
                                    @foreach ($storygallerys as $index => $storygallery)
                                        <div class="swiper-slide aboutpage_gallery_slider_main_slide">
                                            <img src="{{ $storygallery->image }}"
                                                alt="Gallery Image {{ $index + 1 }}"
                                                class="aboutpage_gallery_slider_main_img">
                                        </div>
                                    @endforeach
                                </div>
                                <div class="aboutpage_gallery_slider_counter">
                                    <span class="aboutpage_gallery_slider_current">1</span>/{{ $storygallery_count }}
                                </div>
                            </div>
                            <div class="swiper aboutpage_gallery_slider_thumbs mt-3">
                                <div class="swiper-wrapper">
                                    @foreach ($storygallerys as $index => $storygallery)
                                        <div class="swiper-slide aboutpage_gallery_slider_thumb_slide">
                                            <div class="aboutpage_gallery_slider_thumb_box">
                                                <img src="{{ $storygallery->image }}"
                                                    alt="Thumbnail {{ $index + 1 }}"
                                                    class="aboutpage_gallery_slider_thumb_img">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!-- ======Our Story End====== -->



    <!-- ======Our Mission Vission Start====== -->
    <section class="mission_vision_section">
        <div class="mission_vision_pattern"></div>
        <div class="container position-relative mission_vision_container">
            <div class="row gy-5 gx-lg-5 mission_vision_row">
                <div class="col-12 col-md-6 mission_vision_col">
                    <div class="mission_vision_block">
                        <span class="mission_vision_line"></span>
                        <div class="mission_vision_eyebrow">
                            OUR MISSION
                        </div>
                        <h2 class="mission_vision_title">
                            {{ $about->mission_title  }}
                        </h2>
                        <p class="mission_vision_desc mb-0">
                            {!! $about->mission_description !!}
                        </p>
                    </div>
                </div>

                {{-- Vision Column --}}
                <div class="col-12 col-md-6 mission_vision_col">
                    <div class="mission_vision_block">
                        <span class="mission_vision_line"></span>
                        <div class="mission_vision_eyebrow">
                            OUR VISION
                        </div>
                        <h2 class="mission_vision_title">
                            {{ $about->vision_title}}
                        </h2>
                        <p class="mission_vision_desc mb-0">
                            {!! $about->vision_description !!}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- ======Our Mission Vission End====== -->

    <!-- ======Approch Start====== -->
        @php
            $approachItems = $about->approach_items ?? [
                [
                    'title' => 'Integrity',
                    'description' => 'Setting ethical business standards through honest communication and responsible practices.',
                    'icon' => 'balance',
                ],
                [
                    'title' => 'Quality',
                    'description' => 'Pattern precision via Lectra system and in-house lab testing on every single order.',
                    'icon' => 'award',
                ],
                [
                    'title' => 'Innovation',
                    'description' => 'Multi-sourcing network exploring new fabrics, washes and techniques for each season.',
                    'icon' => 'bulb',
                ],
                [
                    'title' => 'Partnership',
                    'description' => 'Long-term relationships built on trust, transparency, and shared ambition.',
                    'icon' => 'handshake',
                ],
                [
                    'title' => 'Compliance',
                    'description' => 'Factories aligned with BSCI, Accord, WRAP and ILO codes — no compromise.',
                    'icon' => 'leaf',
                ],
            ];
        @endphp

        <section class="about_page_approch_section">
            <div class="container about_page_approch_container">
                <div class="about_page_approch_header text-center">
                    <div class="about_page_approch_eyebrow">
                        OUR APPROACH
                    </div>

                    <h2 class="about_page_approch_heading">
                        Guided by Values. Driven by Purpose
                    </h2>

                    <span class="about_page_approch_divider"></span>
                </div>


                <div class="row g-3 g-xl-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 about_page_approch_grid">
                    
                    @if (!empty($approachs) && is_iterable($approachs))
                        @foreach ($approachs as $item)
                        <div class="col about_page_approch_col">
                            <div class="about_page_approch_card h-100 text-center">
                                <div class="about_page_approch_icon_circle mx-auto">
                                    @if ($loop->iteration === 1)
                                        {{-- Balance Scales SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M12 3v18"></path>
                                            <path d="M5 7h14"></path>
                                            <path d="M7 7l-3 7h6l-3-7z"></path>
                                            <path d="M17 7l-3 7h6l-3-7z"></path>
                                            <path d="M8 21h8"></path>
                                        </svg>
                                    @elseif ($loop->iteration === 2)
                                        {{-- Medal / Quality Badge SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <circle cx="12" cy="9" r="4.5"></circle>
                                            <path d="M9.5 13.2L8 20l4-2 4 2-1.5-6.8"></path>
                                        </svg>
                                    @elseif ($loop->iteration === 3)
                                        {{-- Lightbulb / Innovation SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M9 18h6"></path>
                                            <path d="M10 21h4"></path>
                                            <path d="M12 3a6 6 0 0 0-4 10.5c.8.7 1.5 1.7 1.8 2.5h4.4c.3-.8 1-1.8 1.8-2.5A6 6 0 0 0 12 3z"></path>
                                        </svg>
                                    @elseif ($loop->iteration === 4)
                                        {{-- Handshake / Partnership SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M11 17l-2 2a2 2 0 0 1-2.8 0l-2.2-2.2a2 2 0 0 1 0-2.8L8 10"></path>
                                            <path d="M13 17l2 2a2 2 0 0 0 2.8 0l2.2-2.2a2 2 0 0 0 0-2.8L16 10"></path>
                                            <path d="M8 10l3.5 3.5a1.5 1.5 0 0 0 2.1 0L16 11"></path>
                                            <path d="M4.5 9.5L8 6h4l3 2.5"></path>
                                        </svg>
                                    @else
                                        {{-- Leaf / Compliance SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"></path>
                                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"></path>
                                        </svg>
                                    @endif
                                </div>

                                <h3 class="about_page_approch_title">{!! $item->title !!}</h3>

                                <p class="about_page_approch_desc mb-0">{!! $item->description !!}</p>
                            </div>
                        </div>
                        @endforeach
                        @endif

                </div>

            </div>
        </section>
    <!-- ======Approch End====== -->


<!-- ========== Product Start============ -->

<section id="about_page_what_we_do" class="product-section section_top_bottom">
    <div class="container">
        <div class="row">

            <div class="col-12 col-lg-6 product-intro">
                <div class="product-eyebrow">
                    <span class="product-eyebrow-line" aria-hidden="true"></span>
                    <span>What We Do</span>
                </div>

                <h2 class="product-heading">
                    <span class="d-block">{!! $Whatwedo->title !!}</span>
                </h2>

                <div class="product-divider" aria-hidden="true"></div>

                <div class="product-description about_page_product_description">
                    {!! $Whatwedo->description !!}
                </div>
            </div>

            <div class="col-12 col-lg-6">
                <div class="row g-3 product-collage">
                    <div class="col-12 col-sm-6 col-md-6">
                            <a href="#" class="product-card product-card-compact">
                                <img src="{{ $Whatwedo->image_1 }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"> <span class="numbering">01</span> <br> {{ $Whatwedo->image_1_title }} </h3>
                                    <p class="product-card-subtitle">{{ $Whatwedo->image_1_slogan }}</p>
                                </div>
                            </a>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6">
                            <a href="#" class="product-card product-card-compact">
                                <img src="{{ $Whatwedo->image_2 }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"> <span class="numbering">01</span> <br> {{ $Whatwedo->image_2_title }} </h3>
                                    <p class="product-card-subtitle">{{ $Whatwedo->image_2_slogan }}</p>
                                </div>
                            </a>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6">
                            <a href="#" class="product-card product-card-compact">
                                <img src="{{ $Whatwedo->image_3 }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"> <span class="numbering">01</span> <br> {{ $Whatwedo->image_3_title }} </h3>
                                    <p class="product-card-subtitle">{{ $Whatwedo->image_3_slogan }}</p>
                                </div>
                            </a>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6">
                            <a href="#" class="product-card product-card-compact">
                                <img src="{{ $Whatwedo->image_4 }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"> <span class="numbering">01</span> <br> {{ $Whatwedo->image_4_title }} </h3>
                                    <p class="product-card-subtitle">{{ $Whatwedo->image_4_slogan }}</p>
                                </div>
                            </a>
                    </div>
                </div>

               
            </div>

        </div>
    </div>
</section>
<!-- ========== Product End============ -->



<!-- ========== Count Down Start ============ -->

<section class="about_page_countdown_section">
    <div class="container about_page_countdown_container">
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-5 justify-content-center about_page_countdown_row">
            @php
                $icon = 0;
            @endphp
            @foreach ($aboutcounts as $index => $item)
               @php
                    $icon++;
                @endphp
                <div class="col about_page_countdown_col">
                    <div class="about_page_countdown_item text-center">
                        <div class="about_page_countdown_icon_wrap mx-auto">
                            @if ($icon === 1)
                                {{-- Globe with latitude/longitude --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <ellipse cx="12" cy="12" rx="4" ry="9"></ellipse>
                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                </svg>
                            @elseif ($icon === 2)
                                {{-- Two people / Global Partners --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <circle cx="9" cy="8" r="3"></circle>
                                    <path d="M3.5 18.5a5.5 5.5 0 0 1 11 0"></path>
                                    <circle cx="16.5" cy="9.5" r="2.3"></circle>
                                    <path d="M15 18.5a4.5 4.5 0 0 1 6 0"></path>
                                </svg>
                            @elseif ($icon === 3)
                                {{-- T-Shirt / Garments Delivered --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <path d="M8.5 4.5L12 7l3.5-2.5L20 7l-2.2 4.2-2.3-1.2V19.5h-7V10l-2.3 1.2L4 7l4.5-2.5z"></path>
                                </svg>
                            @elseif ($icon === 4)
                                {{-- Handshake / Clients Served --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <path d="M11 17l-2 2a1.8 1.8 0 0 1-2.5 0l-2-2a1.8 1.8 0 0 1 0-2.5L8 10"></path>
                                    <path d="M13 17l2 2a1.8 1.8 0 0 0 2.5 0l2-2a1.8 1.8 0 0 0 0-2.5L16 10"></path>
                                    <path d="M8 10l3.2 3.2a1.5 1.5 0 0 0 2.1 0L16 10.5"></path>
                                    <path d="M4.5 9.5L7.8 6.5h4l2.7 2.2"></path>
                                </svg>
                            @else
                                {{-- World / Continents Reached --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <path d="M7.5 5.5c1.2 1.2 1 2.8-.2 3.8-1 .8-.8 2.3.5 2.7 1.3.4 1.6 1.9.7 2.9-.7.8-.5 2.1.5 2.6"></path>
                                    <path d="M15.5 6.5c-.8 1-.5 2.4.7 2.9 1.4.6 2.3 1.9 1.7 3.4-.4 1-.2 2.2.6 2.9"></path>
                                </svg>
                            @endif
                        </div>

                        <div class="about_page_countdown_number"
                             data-target="{{  $item->count }}"
                             data-prefix=""
                             data-suffix="{{ $item->suffix }}">
                            {{ $item->count }}  <span>{{ $item->suffix }} </span>
                        </div>

                        <div class="about_page_countdown_label">
                            {{ $item->title }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- ========== Count Down End ============ -->



<!-- ========== TRUSTED BY Start============ -->
@php
    $baseRowOne = [
        ['name' => 'LPP', 'image' => '/uploads/trustedby/1.jpg'],
        ['name' => 'ASOS', 'image' => '/uploads/trustedby/2.jpg'],
        ['name' => 'MATALAN', 'image' => '/uploads/trustedby/3.jpg'],
        ['name' => 'KAPORAL', 'image' => '/uploads/trustedby/4.jpg'],
        ['name' => 'babyshop', 'image' => '/uploads/trustedby/5.jpg'],
        ['name' => 'Bonmarché', 'image' => '/uploads/trustedby/6.jpg'],
        ['name' => 'ZARA', 'image' => '/uploads/trustedby/7.jpg'],
    ];
    $trustedByRowOne = array_merge($baseRowOne, $baseRowOne);
@endphp

<section class="trusted_by-section">
    <div class="container trusted_by-container">

        <!-- Header -->
         <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="trusted_by-header">
                    <div class="trusted_by-eyebrow">
                        <span>TRUSTED BY</span>
                    </div>
                    <h2 class="trusted_by-heading">World-Class Partners</h2>
                </div>
            </div>
            <div class="col-md-4"></div>
         </div>


        <!-- Slider 1: Moves Left -->
        @php
            $partnersList = collect($worldclasspartners ?? [])->values();

            // Duplicate items so continuous/loop sliding always has enough slides
            $slidePartners = $partnersList->isNotEmpty()
                ? ($partnersList->count() < 10
                    ? $partnersList->concat($partnersList)
                    : $partnersList)
                : collect();
        @endphp

        @if($slidePartners->isNotEmpty())
            <div class="swiper trusted_by-swiper trusted_by-swiper-left">
                <div class="swiper-wrapper trusted_by-wrapper">
                    @foreach($slidePartners as $worldclasspartner)
                        @php
                            $imgSrc = !empty($worldclasspartner->image)
                                ? (\Illuminate\Support\Str::startsWith($worldclasspartner->image, ['http://', 'https://'])
                                    ? $worldclasspartner->image
                                    : asset(ltrim($worldclasspartner->image, '/')))
                                : '';
                        @endphp

                        <div class="swiper-slide trusted_by-slide">
                            @if(!empty($worldclasspartner->link))
                                <a href="{{ $worldclasspartner->link }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="trusted_by-link">
                            @endif

                                <div class="trusted_by-logo-box" title="{{ $worldclasspartner->title }}">
                                    @if($imgSrc)
                                        <img src="{{ $imgSrc }}"
                                            alt="{{ $worldclasspartner->title }}"
                                            class="trusted_by-logo-img"
                                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                                    @endif
                                    <span class="trusted_by-logo-fallback" style="{{ $imgSrc ? 'display: none;' : 'display: inline-block;' }}">
                                        {{ $worldclasspartner->title }}
                                    </span>
                                </div>

                            @if(!empty($worldclasspartner->link))
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif


    </div>
</section>
<!-- ========== TRUSTED BY End============ -->

<!-- ========== Fashion Vission Start============ -->
 <section class="fashion_vision_section">
    {{-- Subtle Dot Pattern Layer --}}
    <div class="fashion_vision_pattern"></div>

    <div class="container position-relative fashion_vision_container">
        <div class="row justify-content-center text-center">
            <div class="col-12 col-lg-10 col-xl-9 fashion_vision_content">

                <div class="fashion_vision_eyebrow">
                    {{ $about->leadership_title  }}
                </div>

                <h2 class="fashion_vision_heading">
                    <span class="fashion_vision_heading_line1">
                        {!! $about->leadership_description !!}
                    </span>
                    <span class="fashion_vision_heading_line2">
                        {!! $about->leadership_subtile !!}
                    </span>
                </h2>

                <div class="fashion_vision_action">
                    <a href="/contact-us"
                       class="btn fashion_vision_btn">
                        CONNECT WITH US
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- ========== Fashion Vission End============ -->



<script>
document.addEventListener('DOMContentLoaded', function () {
    const currentCounter = document.querySelector('.aboutpage_gallery_slider_current');

    const thumbsSwiper = new Swiper('.aboutpage_gallery_slider_thumbs', {
        spaceBetween: 10,
        slidesPerView: 5,
        freeMode: true,
        watchSlidesProgress: true,
        breakpoints: {
            0: {
                slidesPerView: 4,
                spaceBetween: 8,
            },
            576: {
                slidesPerView: 5,
                spaceBetween: 10,
            }
        }
    });

    const mainSwiper = new Swiper('.aboutpage_gallery_slider_main', {
        spaceBetween: 10,
        loop: false,
        thumbs: {
            swiper: thumbsSwiper,
        },
        on: {
            init: function () {
                if (currentCounter) {
                    currentCounter.textContent = this.realIndex + 1;
                }
            },
            slideChange: function () {
                if (currentCounter) {
                    currentCounter.textContent = this.realIndex + 1;
                }
            }
        }
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.about_page_countdown_number');
    if (!counters.length) return;

    function animateCounter(el) {
        if (el.dataset.animated === 'true') return;
        el.dataset.animated = 'true';

        const target = parseFloat(el.dataset.target || '0');
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        const isDecimal = String(el.dataset.target || '').includes('.');
        const decimals = isDecimal ? (String(el.dataset.target).split('.')[1] || '').length : 0;
        const duration = 1200;
        const startTime = performance.now();

        function update(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = target * eased;

            const formatted = isDecimal
                ? current.toFixed(decimals)
                : Math.round(current).toString();

            el.textContent = `${prefix}${formatted}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                const finalFormatted = isDecimal
                    ? target.toFixed(decimals)
                    : Math.round(target).toString();
                el.textContent = `${prefix}${finalFormatted}${suffix}`;
            }
        }

        requestAnimationFrame(update);
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.25 }
        );

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    } else {
        counters.forEach(animateCounter);
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') {
        console.warn('trusted_by: Swiper is not loaded. Include swiper-bundle.min.js before trusted-by.js.');
        return;
    }

    const baseOptions = {
        slidesPerView: 2,
        slidesPerGroup: 1,
        spaceBetween: 20,
        loop: true,
        speed: 1200,
        grabCursor: true,
        breakpoints: {
            480: {
                slidesPerView: 3,
                spaceBetween: 24,
            },
            768: {
                slidesPerView: 4,
                spaceBetween: 32,
            },
            1024: {
                slidesPerView: 6,
                spaceBetween: 40,
            },
            1280: {
                slidesPerView: 7,
                spaceBetween: 48,
            }
        }
    };

    const leftEl = document.querySelector('.trusted_by-swiper-left');
    if (leftEl) {
        new Swiper(leftEl, {
            ...baseOptions,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
                reverseDirection: false,
            },
        });
    }
});
</script>
    </main>
@endsection
