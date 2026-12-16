@extends('frontend.layouts.app')
@section('title', 'Home | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')
<main id="homepage" style="background-image: url(/frontend/assets/img/footer/footer-bg-larged.jpg)">

  
<!-- ======Slider Start====== -->
@php
$slides = $slides ?? [
[
'video' => asset('/slider/1.mp4'),
'poster' => asset('/slider/slider1.PNG'),
'title' => 'Ruja Apparels',
'description' => 'Ruja Apparels are an trading company in Bangladesh.',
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
'description' => 'Ruja Apparels are an trading company in Bangladesh',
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

        {{-- Background Image --}}
        <img src="{{ $slide['poster'] ?? '' }}" class="ruja-hero-image" alt="{{ $slide['title'] ?? 'Ruja Apparels' }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" fetchpriority="{{ $index === 0 ? 'high' : 'auto' }}">

        <div class="ruja-hero-overlay"></div>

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
        <path d="M18 3L4 18L18 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </div>

    <div class="swiper-button-next ruja-swiper-nav" aria-label="Next slide">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="36" viewBox="0 0 22 36" fill="none" aria-hidden="true">
        <path d="M4 3L18 18L4 33" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </div>
  </div>
</section>
<!-- ======Slider End====== -->



<!-- ======Mini Slider Start====== -->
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
<!-- ======Mini Slider End====== -->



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
          <h2 class="all_title">About Us</h2>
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



<!-- ========== Our Services Start========== -->
<section id="services" class="section_top_bottom bg-light">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="all_title mb-3">Our Services </h2>
      <p class="text-muted col-lg-5 mx-auto">
        From concept development and fabric sourcing to sampling, production, quality control, and global delivery, DSL manages every stage with precision turning ideas into reliable apparel solutions for brands worldwide.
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

    <div class="row g-4" id="solutionsGrid3">
      @foreach($services as $service)
      <div class="col-6 col-md-4 col-lg-4 col-xl-2 service_single">
        <div class="service_single2" data-bs-toggle="modal" data-bs-target="#serviceModal{{ $service->id }}" style="cursor: pointer;">
          <img src="{{ $service->image }}" alt="{{ $service->title }}">
          <span class="service_title">{{ $service->title }}</span>
        </div>
      </div>
      <!-- Dynamic Bootstrap Modal start-->
      <div class="modal fade" id="serviceModal{{ $service->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="row">
                <div class="col-md-7 popup_image">
                  <img src="{{ $service->image }}" alt="{{ $service->title }}" class="img-fluid w-100 rounded">
                </div>
                <div class="col-md-5">
                  <h4>{{ $service->title }}</h4>
                  <p>{!! $service->description !!}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Dynamic Bootstrap Modal End-->
      @endforeach
    </div>

  </div>
</section>
<!-- ======== Our Services End======= -->



<!-- ========== Order Start========== -->
@php
$sampleOrder = (object) [
'code' => '21045',
'status' => 'In Production',
'product' => 'Hoodie (Fleece)',
'fabric' => '100% Cotton Fleece',
'color' => 'Black',
'size' => 'S, M, L, XL, XXL',
'delivery_date' => 'May 22, 2026',
'stage_index' => 4, // 0 = Confirmed, 1 = Cutting, 2 = Stitching, 3 = Finishing, 4 = QC Check, 5 = Packing, 6 = Shipped
'progress_percent' => 65,
'updated_label' => 'May 22, 2025',
'thumbnail' => asset('/uploads/order/1.jpg'),
'track_url' => '#',
];

$sampleFeedImages = collect([
(object) ['id'=> '1', 'image' => asset('/uploads/order/7.jpg'), 'caption' => 'Production feed 1', 'description' => 'description description description A'],
(object) ['id'=> '2', 'image' => asset('/uploads/order/2.jpg'), 'caption' => 'Production feed 2', 'description' => 'description description description B'],
(object) ['id'=> '3', 'image' => asset('/uploads/order/3.jpg'), 'caption' => 'Production feed 3', 'description' => 'description description description C'],
(object) ['id'=> '4', 'image' => asset('/uploads/order/4.jpg'), 'caption' => 'Production feed 4', 'description' => 'description description description D'],
(object) ['id'=> '5', 'image' => asset('/uploads/order/5.jpg'), 'caption' => 'Production feed 5', 'description' => 'description description description E'],
(object) ['id'=> '6', 'image' => asset('/uploads/order/6.jpg'), 'caption' => 'Production feed 6', 'description' => 'description description description F'],
]);

$currentOrder = $order ?? $sampleOrder;
$currentFeed = $feedImages ?? $sampleFeedImages;

$stages = ['Confirmed', 'Cutting', 'Stitching', 'Finishing', 'QC Check', 'Packing', 'Shipped'];
$currentStageIndex = $currentOrder->stage_index ?? 4;
$progressPercent = $currentOrder->progress_percent ?? 65;
@endphp
@php
    $sampleHighlights = collect([
        (object) [
            'icon' => 'fa-eye',
            'title' => 'COMPLETE VISIBILITY',
            'subtitle' => 'Real-time updates, complete transparency.',
        ],
        (object) [
            'icon' => 'fa-shield',
            'title' => 'TOTAL TRANSPARENCY',
            'subtitle' => 'No surprises, just trusted partnerships.',
        ],
        (object) [
            'icon' => 'fa-clock-o',
            'title' => 'ON-TIME DELIVERY',
            'subtitle' => 'Reliable timelines, every time.',
        ],
        (object) [
            'icon' => 'fa-lock',
            'title' => 'DATA SECURITY',
            'subtitle' => 'Your data is safe with us.',
        ],
        (object) [
            'icon' => 'fa-bolt',
            'title' => 'SMART INTEGRATION',
            'subtitle' => 'Seamless systems, smarter business.',
        ],
    ]);

    $currentHighlights = $highlights ?? $sampleHighlights;
@endphp
<section id="order_section" class="order-section section_top_bottom">
  <div class="container">
    <div class="row align-items-start">
      <div class="col-12 col-lg-4 order-hero">
        <div class="order-eyebrow">
          <span class="order-eyebrow-line"></span>
          <span>LIVE TRACKING</span>
        </div>
        <h2 class="all_title">
          REAL-TIME<br>
          VISIBILITY.<br>
          <i><span class="all_title-accent">TOTAL CONTROL.</span> </i>
        </h2>
        <p class="order-description">
          Track every stage of your order with clear updates, live progress insights, and complete transparency from sampling to shipment.
        </p>
        <a href="#" class="btn ruja-btn-primary">
          <span>TRACK YOUR ORDER</span>
          <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="7" y1="17" x2="17" y2="7"></line>
            <polyline points="7 7 17 7 17 17"></polyline>
          </svg>
        </a>
      </div>

      <div class="col-12 col-lg-4">
        <div class="order-card">
          <div class="order-card-header d-flex justify-content-between align-items-start gap-3">
            <div>
              <h3 class="order-number">ORDER #{{ $currentOrder->code }}</h3>
              <span class="order-status-badge">
                <span class="order-status-dot"></span>
                {{ $currentOrder->status }}
              </span>
            </div>
            <img src="{{ $currentOrder->thumbnail }}" alt="{{ $currentOrder->product }}" class="order-product-thumb">
          </div>

          <div class="order-meta-list mt-4">
            <div class="order-meta-row">
              <span class="order-meta-label">Product</span>
              <span class="order-meta-value">{{ $currentOrder->product }}</span>
            </div>
            <div class="order-meta-row">
              <span class="order-meta-label">Fabric</span>
              <span class="order-meta-value">{{ $currentOrder->fabric }}</span>
            </div>
            <div class="order-meta-row">
              <span class="order-meta-label">Color</span>
              <span class="order-meta-value">{{ $currentOrder->color }}</span>
            </div>
            <div class="order-meta-row">
              <span class="order-meta-label">Size</span>
              <span class="order-meta-value">{{ $currentOrder->size }}</span>
            </div>
            <div class="order-meta-row">
              <span class="order-meta-label">Delivery</span>
              <span class="order-meta-value">{{ $currentOrder->delivery_date }}</span>
            </div>
          </div>

          {{-- Stage Stepper & Progress Bar --}}
          <div class="order-progress-wrap mt-4">
            <div class="order-stages">
              @foreach($stages as $index => $stage)
              <div class="order-stage {{ $index <= $currentStageIndex ? 'is-done' : '' }} {{ $index === $currentStageIndex ? 'is-current' : '' }}">
                <span class="order-stage-label">{{ $stage }}</span>
                <span class="order-stage-dot"></span>
              </div>
              @endforeach
            </div>

            <div class="order-progress-track">
              <div class="order-progress-fill" style="width: {{ $progressPercent }}%;"></div>
            </div>

            <div class="order-progress-footer d-flex justify-content-between align-items-center mt-2">
              <span class="order-percent-text">{{ $progressPercent }}% Completed</span>
              <span class="order-updated-text">Updated: {{ $currentOrder->updated_label }}</span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-12 col-lg-4 order-feed">
        <div class="order-feed-header d-flex justify-content-between align-items-center mb-3">
          <h4 class="order-feed-title m-0">LIVE PRODUCTION FEED</h4>
          <a href="#" class="order-feed-link">
            View All <span aria-hidden="true">&#8599;</span>
          </a>
        </div>

        <div class="row g-2">
          @foreach($currentFeed as $feed)
          <div class="col-4">
            <div class="order-feed-item" data-bs-toggle="modal" data-bs-target="#feedModal{{ $feed->id }}" style="cursor: pointer;">

              <img src="{{ $feed->image }}" alt="{{ $feed->caption }}">
            </div>
          </div>
          <!-- Dynamic Bootstrap Modal Start -->
          <div class="modal fade" id="feedModal{{ $feed->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                  </button>
                </div>
                <div class="modal-body">
                  <div class="row">
                    <div class="col-md-7 popup_image">
                      <img src="{{ $feed->image }}" alt="{{ $feed->caption }}" class="img-fluid w-100 rounded">
                    </div>
                    <div class="col-md-5">
                      <h4>{{ $feed->caption }}</h4>
                      <p>{!! $feed->description ?? '' !!}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Dynamic Bootstrap Modal End -->
          @endforeach
        </div>

      </div>
    </div>
  </div>

<section class="order-highlights-section complete_visibility">
    <div class="container">
        <div class="order-highlights-divider mb-3"></div>

        <div class="row g-4 justify-content-center">
            @foreach($currentHighlights as $item)
                <div class="col-12 col-sm-6 col-md-4 order-highlights-col">
                    <div class="order-highlights-item text-center">
                        <div class="order-highlights-icon-wrap" aria-hidden="true">
                            <i class="fa {{ $item->icon }}"></i>
                        </div>
                        <h3 class="order-highlights-title">{{ $item->title }}</h3>
                        <p class="order-highlights-subtitle">{{ $item->subtitle }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
</section>
<!-- ========== Order End============ -->




<!-- ========== Strengths Start========== -->
@php
    $strengthsItems = [
        [
            'title' => 'Quality',
            'subtitle' => 'OUR STRENGTHS',
            'description' => 'Precision in every stitch, from pattern to production. We maintain high standards throughout every stage of manufacturing.',
            'image' => asset('/uploads/strengths/1.jpg'),
            'icon' => 'bi-patch-check',
            'button' => 'LEARN MORE',
            'link' => '#quality',
        ],
        [
            'title' => 'Innovation',
            'subtitle' => 'OUR STRENGTHS',
            'description' => 'We constantly explore new fabrics, washes, and techniques through our multi-sourcing network. By placing our Design and Graphics teams in Dhaka, we stay close to production—pushing innovation in real-time. Our customers especially value our expertise in denim.',
            'image' => asset('/uploads/strengths/2.jpg'),
            'icon' => 'bi-lightbulb',
            'button' => 'LEARN MORE',
            'link' => '#innovation',
        ],
        [
            'title' => 'Compliance',
            'subtitle' => 'OUR STRENGTHS',
            'description' => 'Upholding ethical practices and global standards to protect people and build lasting trust. We ensure responsible manufacturing across our supply chain.',
            'image' => asset('/uploads/strengths/3.jpg'),
            'icon' => 'bi-shield-check',
            'button' => 'LEARN MORE',
            'link' => '#compliance',
        ],
        [
            'title' => 'Sustainability',
            'subtitle' => 'OUR STRENGTHS',
            'description' => 'We believe in responsible production, sustainable materials, and building a better future for the apparel industry.',
            'image' => asset('/uploads/strengths/11.jpg'),
            'icon' => 'bi-globe',
            'button' => 'LEARN MORE',
            'link' => '#sustainability',
        ],
    ];
@endphp

@php
    $sampleStrengthHeader = (object) [
        'eyebrow' => 'OUR STRENGTHS',
        'title_start' => 'Quality.',
        'title_highlight' => 'Innovation.',
        'title_end' => 'Compliance.',
        'description' => 'At DSL, our strengths are built on a commitment to dependable quality, continuous innovation, and responsible compliance. From precise product development to ethical sourcing and global production standards, we ensure every garment is created with care, consistency, and confidence.',
    ];

    $headerData = $strengthHeader ?? $sampleStrengthHeader;
@endphp
<section class="strengths-section section_top_bottom bg-light">

    <div class="container">
      <div class="row">
          <div class="row strengths-header-section">
              <div class="col-12 col-lg-10 col-xl-9">
                  <div class="strengths-eyebrow">
                      <span class="strengths-eyebrow-line" aria-hidden="true"></span>
                      <span>{{ $headerData->eyebrow }}</span>
                  </div>

                  <h2 class="strengths-title">
                      {{ $headerData->title_start }}
                      <span class="strengths-title-italic">{{ $headerData->title_highlight }}</span>
                      {{ $headerData->title_end }}
                  </h2>

                  <p class="strengths-description mb-5">
                      {{ $headerData->description }}
                  </p>
              </div>
          </div>
      </div>

      <div class="row"> 
        <div class="strengths-layout">
            {{-- LEFT CARD --}}
            <div class="strengths-peek" data-position="left">
                <img src="" alt="">
                <div class="strengths-peek-overlay"></div>
                <div class="strengths-peek-content">
                    <h4></h4>
                    <p></p>
                    <a href="#" class="strengths-peek-link">
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>

            {{-- CENTER CARD --}}
            <div class="strengths-feature">

                <div class="strengths-feature-image">
                    <img id="strengths-image" src="" alt="">
                </div>

                <div class="strengths-feature-content">

                    <div class="strengths-icon">
                        <i id="strengths-icon"></i>
                    </div>

                    <span class="strengths-subtitle">OUR STRENGTHS</span>

                    <h2 id="strengths-title"></h2>

                    <div class="strengths-line"></div>

                    <p id="strengths-description"></p>

                    <a id="strengths-link" href="#" class="strengths-button">
                        LEARN MORE
                        <i class="bi bi-arrow-up-right"></i>
                    </a>

                </div>
            </div>

            {{-- RIGHT CARD --}}
            <div class="strengths-peek" data-position="right">
                <img src="" alt="">
                <div class="strengths-peek-overlay"></div>
                <div class="strengths-peek-content">
                    <h4></h4>
                    <p></p>
                    <a href="#" class="strengths-peek-link">
                        <i class="bi bi-arrow-up-right"></i>
                    </a>
                </div>
            </div>

        </div>
        <div class="strengths-controls">

            <button type="button" class="strengths-prev">
                <i class="bi bi-chevron-left"></i>
            </button>

            <div class="strengths-pagination"></div>

            <button type="button" class="strengths-next">
                <i class="bi bi-chevron-right"></i>
            </button>

        </div>
      </div>

    </div>
</section>
<!-- ========== Strengths End========== -->




<!-- ========== Product Start============ -->
@php
    $sampleSection = (object) [
        'eyebrow' => 'OUR PRODUCTS',
        'line_1' => 'Timeless',
        'line_2' => 'Styles.',
        'line_3_italic' => 'Limitless',
        'line_4' => 'Possibilities.',
        'description' => 'Designed for every season, crafted for every possibility. Our versatile collections blend timeless styles with modern innovation offering wardrobe essentials that adapt to your life, your way.',
        'cta_text' => 'EXPLORE COLLECTION',
        'cta_url' => '#collections',
    ];

    $sampleProducts = collect([
        (object) [
            'title' => 'WOMENSWEAR',
            'subtitle' => 'Elegance for every moment. Refined silhouettes. Effortless confidence.',
            'image' => asset('/uploads/products/1.jpg'),
            'url' => '#womenswear',
            'layout' => 'left-top',
        ],
        (object) [
            'title' => 'BOYSWEAR',
            'subtitle' => 'Play-ready essentials made for comfort and movement.',
            'image' => asset('/uploads/products/2.jpg'),
            'url' => '#boyswear',
            'layout' => 'left-bottom',
        ],
        (object) [
            'title' => 'MENSWEAR',
            'subtitle' => 'Modern looks. Timeless quality.',
            'image' => asset('/uploads/products/6.jpg'),
            'url' => '#menswear',
            'layout' => 'center-tall',
        ],
        (object) [
            'title' => 'GIRLSWEAR',
            'subtitle' => 'Comfort made adorable.',
            'image' => asset('/uploads/products/3.jpg'),
            'url' => '#girlswear',
            'layout' => 'right-top',
        ],
        (object) [
            'title' => 'LOUNGEWEAR',
            'subtitle' => 'Soft comfort. Everyday ease.',
            'image' => asset('/uploads/products/4.jpg'),
            'url' => '#loungewear',
            'layout' => 'right-bottom',
        ],
    ]);

    $sectionData = $productSection ?? $sampleSection;
    $items = collect($products ?? $sampleProducts)->values();

    $leftTop = $items->get(0);
    $leftBottom = $items->get(1);
    $centerTall = $items->get(2);
    $rightTop = $items->get(3);
    $rightBottom = $items->get(4);
    $extraItems = $items->slice(5);
@endphp

<section class="product-section section_top_bottom">
    <div class="container">
        <div class="row g-4 align-items-center">

            {{-- Left Column: Editorial Intro & CTA --}}
            <div class="col-12 col-lg-4 product-intro">
                <div class="product-eyebrow">
                    <span class="product-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $sectionData->eyebrow }}</span>
                </div>

                <h2 class="product-heading">
                    <span class="d-block">{{ $sectionData->line_1 }}</span>
                    <span class="d-block">{{ $sectionData->line_2 }}</span>
                    <span class="d-block product-heading-italic">{{ $sectionData->line_3_italic }}</span>
                    <span class="d-block">{{ $sectionData->line_4 }}</span>
                </h2>

                <div class="product-divider" aria-hidden="true"></div>

                <p class="product-description">
                    {{ $sectionData->description }}
                </p>

                <a href="{{ $sectionData->cta_url }}" class="product-cta-btn">
                    <span>{{ $sectionData->cta_text }}</span>
                    <span aria-hidden="true">&#8599;</span>
                </a>
            </div>

            {{-- Right Area: Asymmetric Bento Collage --}}
            <div class="col-12 col-lg-8">
                <div class="row g-3 product-collage">

                    {{-- Sub-column 1: 2 Stacked Cards --}}
                    <div class="col-12 col-sm-6 col-md-4 d-flex flex-column gap-3">
                        @if($leftTop)
                            <a href="{{ $leftTop->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $leftTop->image }}" alt="{{ $leftTop->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title">{{ $leftTop->title }}</h3>
                                    @if(!empty($leftTop->subtitle))
                                        <p class="product-card-subtitle">{{ $leftTop->subtitle }}</p>
                                    @endif
                                </div>
                                <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                            </a>
                        @endif

                        @if($leftBottom)
                            <a href="{{ $leftBottom->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $leftBottom->image }}" alt="{{ $leftBottom->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title">{{ $leftBottom->title }}</h3>
                                    @if(!empty($leftBottom->subtitle))
                                        <p class="product-card-subtitle">{{ $leftBottom->subtitle }}</p>
                                    @endif
                                </div>
                                <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                            </a>
                        @endif
                    </div>

                    {{-- Sub-column 2: Tall Feature Card --}}
                    @if($centerTall)
                        <div class="col-12 col-sm-6 col-md-4">
                            <a href="{{ $centerTall->url ?? '#' }}" class="product-card product-card-tall">
                                <img src="{{ $centerTall->image }}" alt="{{ $centerTall->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title">{{ $centerTall->title }}</h3>
                                    @if(!empty($centerTall->subtitle))
                                        <p class="product-card-subtitle">{{ $centerTall->subtitle }}</p>
                                    @endif
                                </div>
                                <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                            </a>
                        </div>
                    @endif

                    {{-- Sub-column 3: 2 Stacked Cards --}}
                    <div class="col-12 col-sm-12 col-md-4 d-flex flex-column gap-3">
                        @if($rightTop)
                            <a href="{{ $rightTop->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $rightTop->image }}" alt="{{ $rightTop->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title">{{ $rightTop->title }}</h3>
                                    @if(!empty($rightTop->subtitle))
                                        <p class="product-card-subtitle">{{ $rightTop->subtitle }}</p>
                                    @endif
                                </div>
                                <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                            </a>
                        @endif

                        @if($rightBottom)
                            <a href="{{ $rightBottom->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $rightBottom->image }}" alt="{{ $rightBottom->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title">{{ $rightBottom->title }}</h3>
                                    @if(!empty($rightBottom->subtitle))
                                        <p class="product-card-subtitle">{{ $rightBottom->subtitle }}</p>
                                    @endif
                                </div>
                                <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                            </a>
                        @endif
                    </div>

                </div>

                {{-- Optional Additional Dynamic Products Row if > 5 items are passed --}}
                @if($extraItems->isNotEmpty())
                    <div class="row g-3 mt-1">
                        @foreach($extraItems as $extra)
                            <div class="col-12 col-sm-6 col-md-4">
                                <a href="{{ $extra->url ?? '#' }}" class="product-card product-card-compact">
                                    <img src="{{ $extra->image }}" alt="{{ $extra->title }}" class="product-card-img">
                                    <div class="product-card-scrim"></div>
                                    <div class="product-card-content">
                                        <h3 class="product-card-title">{{ $extra->title }}</h3>
                                        @if(!empty($extra->subtitle))
                                            <p class="product-card-subtitle">{{ $extra->subtitle }}</p>
                                        @endif
                                    </div>
                                    <span class="product-card-arrow" aria-hidden="true">&#8599;</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
<!-- ========== Product End============ -->



<!-- ========== Sample Development Start ========== -->
@php
    $sampleSection = (object) [
        'eyebrow' => 'SAMPLE DEVELOPMENT',
        'title_start' => 'From Concept',
        'title_connector' => 'to',
        'title_accent' => 'Confidence.',
        'description' => 'Our in-house sample room transforms ideas into real, production-ready samples with precision, speed, and craftsmanship.',
        'cta_text' => 'EXPLORE SAMPLE DEVELOPMENT',
        'cta_url' => '#sample-development',
    ];

    $sampleSlides = collect([
        (object) [
            'icon' => 'fa-scissors',
            'title' => 'Crafted for Production',
            'subtitle' => 'Sample-to-bulk consistency',
            'image' => asset('/uploads/sample/101.jpg'),
        ],
        (object) [
            'icon' => 'fa-cutlery',
            'title' => 'Precision Pattern & Fit',
            'subtitle' => 'Accurate measurements across every size',
            'image' => asset('/uploads/sample/102.jpg'),
        ],
        (object) [
            'icon' => 'fa-check-circle-o',
            'title' => 'Rapid Approval Cycles',
            'subtitle' => 'Fast revisions from proto to PP sample',
            'image' => asset('/uploads/sample/101.jpg'),
        ],
    ]);

    $sampleSideCards = collect([
        (object) [
            'title' => 'Pattern & Prototype',
            'subtitle' => 'Turning ideas into perfect fits.',
            'image' => asset('/uploads/sample/104.jpg'),
            'url' => '#pattern-prototype',
        ],
        (object) [
            'title' => 'Detail. Refined.',
            'subtitle' => 'Craftsmanship in every detail.',
            'image' => asset('/uploads/sample/103.jpg'),
            'url' => '#detail-refined',
        ],
    ]);

    $sampleMetrics = (object) [
        'turnaround_label' => 'TURNAROUND TIME',
        'turnaround_value' => '3–7 Days',
        'turnaround_sub' => 'Fast, reliable sampling to keep your timeline on track.',
        'approval_label' => 'FIRST SAMPLE APPROVAL',
        'approval_value' => '96%+',
        'approval_sub' => 'High first-time approval rate built on precision & expertise.',
        'categories_label' => 'SAMPLE CATEGORIES',
        'categories' => [
            ['Fit Samples', 'Proto Samples'],
            ['PP Samples', 'Size Sets'],
            ['TOP Samples', 'Pre-Production'],
        ],
    ];

    $sectionData = $sampleSection ?? $sampleSection;
    $slides = collect($sampleSlidesData ?? $sampleSlides);
    $sideCards = collect($sampleSideCardsData ?? $sampleSideCards);
    $metrics = $sampleMetricsData ?? $sampleMetrics;
@endphp
@php
    $sampleFeatures = collect([
        (object) [
            'icon' => 'fa-bolt',
            'title' => 'FAST TURNAROUND',
            'description' => '3–7 day sampling to keep your development agile.',
        ],
        (object) [
            'icon' => 'fa-shield',
            'title' => 'QUALITY ASSURED',
            'description' => 'Meticulous craftsmanship and multi-point inspection.',
        ],
        (object) [
            'icon' => 'fa-shopping-bag',
            'title' => 'PRODUCTION READY',
            'description' => 'Samples built to match real production standards.',
        ],
    ]);

    $sampleProcess = (object) [
        'label' => 'OUR SAMPLE PROCESS',
        'steps' => [
            (object) ['number' => '01', 'title' => "Concept\n& Brief"],
            (object) ['number' => '02', 'title' => "Develop\n& Refine"],
            (object) ['number' => '03', 'title' => "Approve\n& Produce"],
        ],
    ];

    $features = collect($sampleFeaturesData ?? $sampleFeatures);
    $process = $sampleProcessData ?? $sampleProcess;
@endphp
<section class="sample-section section_top_bottom bg-light">
    <div class="container">
        <div class="row g-3 align-items-stretch">
            <div class="col-12 col-lg-3">
                <div class="sample-intro-card h-100">
                    <div class="sample-eyebrow">
                        <span>{{ $sectionData->eyebrow }}</span>
                        <span class="sample-eyebrow-line" aria-hidden="true"></span>
                    </div>

                    <h2 class="sample-heading">
                        {{ $sectionData->title_start }}<br>
                        <span class="sample-heading-light">{{ $sectionData->title_connector }}</span>
                        <span class="sample-heading-italic">{{ $sectionData->title_accent }}</span>
                    </h2>

                    <p class="sample-description">
                        {{ $sectionData->description }}
                    </p>

                    <a href="{{ $sectionData->cta_url }}" class="sample-cta-btn">
                        <span>{{ $sectionData->cta_text }}</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="sample-slider-box h-100">
                    <div class="swiper sample-swiper h-100" id="sampleSwiper">
                        <div class="swiper-wrapper">
                            @foreach($slides as $slide)
                                <div class="swiper-slide sample-slide">
                                    <img src="{{ $slide->image }}" alt="{{ $slide->title }}" class="sample-slide-img">
                                    <div class="sample-slide-scrim"></div>

                                    <div class="sample-slide-caption">
                                        <span class="sample-slide-icon" aria-hidden="true">
                                            <i class="fa {{ $slide->icon ?? 'fa-scissors' }}"></i>
                                        </span>
                                        <div>
                                            <h3 class="sample-slide-title">{{ $slide->title }}</h3>
                                            <p class="sample-slide-subtitle">{{ $slide->subtitle }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="sample-nav-btn sample-prev-btn" aria-label="Previous slide">
                            &#8249;
                        </button>
                        <button type="button" class="sample-nav-btn sample-next-btn" aria-label="Next slide">
                            &#8250;
                        </button>
                        <div class="swiper-pagination sample-pagination"></div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <div class="sample-side-stack h-100">
                    @foreach($sideCards as $card)
                        <a href="{{ $card->url ?? '#' }}" class="sample-side-card">
                            <img src="{{ $card->image }}" alt="{{ $card->title }}" class="sample-side-img">
                            <div class="sample-side-scrim"></div>
                            <div class="sample-side-content">
                                <h3 class="sample-side-title">{{ $card->title }}</h3>
                                <p class="sample-side-subtitle">{{ $card->subtitle }}</p>
                            </div>
                            <span class="sample-side-arrow" aria-hidden="true">&#8599;</span>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
        <div class="row g-3 mt-1">
            <div class="col-12 col-md-4">
                <div class="sample-metric-card h-100">
                    <div class="sample-metric-label">{{ $metrics->turnaround_label }}</div>
                    <div class="sample-metric-main">
                        <span class="sample-metric-icon" aria-hidden="true">
                            <i class="fa fa-clock-o"></i>
                        </span>
                        <span class="sample-metric-value">{{ $metrics->turnaround_value }}</span>
                    </div>
                    <p class="sample-metric-sub">{{ $metrics->turnaround_sub }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="sample-metric-card h-100">
                    <div class="sample-metric-label">{{ $metrics->approval_label }}</div>
                    <div class="sample-metric-main">
                        <span class="sample-metric-icon" aria-hidden="true">
                            <i class="fa fa-certificate"></i>
                        </span>
                        <span class="sample-metric-value">{{ $metrics->approval_value }}</span>
                    </div>
                    <p class="sample-metric-sub">{{ $metrics->approval_sub }}</p>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="sample-metric-card h-100">
                    <div class="sample-metric-label">{{ $metrics->categories_label }}</div>
                    <div class="row g-2 sample-categories-grid">
                        @foreach($metrics->categories as $pair)
                            <div class="col-6">
                                <div class="sample-category-item">
                                    <span class="sample-category-dot" aria-hidden="true"></span>
                                    <span>{{ $pair[0] }}</span>
                                </div>
                            </div>
                            @if(isset($pair[1]))
                                <div class="col-6">
                                    <div class="sample-category-item">
                                        <span class="sample-category-dot" aria-hidden="true"></span>
                                        <span>{{ $pair[1] }}</span>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="sample-strip-panel mt-3">
            <div class="row g-0 align-items-stretch">

                {{-- First 3 Feature Blocks --}}
                @foreach($features as $feature)
                    <div class="col-12 col-md-6 col-xl-3 sample-strip-cell">
                        <div class="sample-feature-box">
                            <span class="sample-feature-ring" aria-hidden="true">
                                <i class="fa {{ $feature->icon }}"></i>
                            </span>
                            <div class="sample-feature-text">
                                <h3 class="sample-feature-title">{{ $feature->title }}</h3>
                                <p class="sample-feature-desc">{{ $feature->description }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- 4th Block: Our Sample Process Stepper --}}
                <div class="col-12 col-md-6 col-xl-3 sample-strip-cell">
                    <div class="sample-process-box">
                        <div class="sample-process-heading">{{ $process->label }}</div>

                        <div class="sample-process-steps">
                            @foreach($process->steps as $index => $step)
                                <div class="sample-process-step">
                                    <span class="sample-process-circle">{{ $step->number }}</span>
                                    <span class="sample-process-caption">{!! nl2br(e($step->title)) !!}</span>
                                </div>

                                @if(!$loop->last)
                                    <span class="sample-process-connector" aria-hidden="true"></span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- ========== Sample Development End ========== -->

<!-- ================ GALLERY Start============== -->
 @php
    $sampleGalleryHeader = (object) [
        'eyebrow' => 'OFFICE GALLERY',
        'title_line_1_start' => 'Spaces That',
        'title_line_1_italic' => 'Inspire.',
        'title_line_2_start' => 'Teams That',
        'title_line_2_italic' => 'Deliver.',
        'description' => 'Explore our global offices in Dhaka, Delhi, Leicester — designed to foster creativity, collaboration, and excellence across every thread.',
        'cta_text' => 'EXPLORE OUR OFFICES',
        'cta_url' => '#offices',
    ];

    $samplePillars = collect([
        (object) [
            'icon' => 'fa-globe',
            'title' => 'GLOBAL PRESENCE',
            'subtitle' => 'Strategically located to serve worldwide.',
        ],
        (object) [
            'icon' => 'fa-users',
            'title' => 'PEOPLE FIRST',
            'subtitle' => 'Empowering teams to do their best work.',
        ],
        (object) [
            'icon' => 'fa-lightbulb-o',
            'title' => 'INSPIRED SPACES',
            'subtitle' => 'Thoughtfully designed to spark innovation.',
        ],
    ]);

    $sampleLocations = collect([
        (object) ['slug' => 'dsl-bd', 'name' => 'DSL BD', 'icon' => 'fa-building'],
        (object) ['slug' => 'dsl-india', 'name' => 'DSL INDIA', 'icon' => 'fa-building-o'],
        (object) ['slug' => 'dsl-uk', 'name' => 'DSL UK', 'icon' => 'fa-industry'],
    ]);

    $samplePhotos = collect([
        (object) [
            'location' => 'dsl-bd',
            'location_label' => 'DSL BD',
            'title' => 'Recreation & Lounge Area',
            'image' => asset('/uploads/gallery/1.jpg'),
            'slot' => 'left-top',
        ],
        (object) [
            'location' => 'dsl-bd',
            'location_label' => 'DSL BD',
            'title' => 'Showroom Display Floor',
            'image' => asset('/uploads/gallery/2.jpg'),
            'slot' => 'left-bottom',
        ],
        (object) [
            'location' => 'dsl-bd',
            'location_label' => 'DSL BD',
            'title' => 'Main Reception & Brand Wall',
            'image' => asset('/uploads/gallery/3.jpg'),
            'slot' => 'center-main',
        ],
        (object) [
            'location' => 'dsl-bd',
            'location_label' => 'DSL BD',
            'title' => 'Studio & Design Space',
            'image' => asset('/uploads/gallery/4.jpg'),
            'slot' => 'right-top',
        ],
        (object) [
            'location' => 'dsl-bd',
            'location_label' => 'DSL BD',
            'title' => 'Garment Sample Racks',
            'image' => asset('/uploads/gallery/5.jpg'),
            'slot' => 'right-bottom',
        ],
        (object) [
            'location' => 'dsl-india',
            'location_label' => 'DSL INDIA',
            'title' => 'Delhi Sourcing & Merchandising Hub',
            'image' => asset('/uploads/gallery/3.jpg'),
            'slot' => 'center-main',
        ],
        (object) [
            'location' => 'dsl-india',
            'location_label' => 'DSL INDIA',
            'title' => 'Fabric & Trim Library',
            'image' => asset('/uploads/gallery/1.jpg'),
            'slot' => 'left-top',
        ],
        (object) [
            'location' => 'dsl-uk',
            'location_label' => 'DSL UK',
            'title' => 'Leicester Design & Client Studio',
            'image' => asset('/uploads/gallery/2.jpg'),
            'slot' => 'center-main',
        ],
        (object) [
            'location' => 'dsl-uk',
            'location_label' => 'DSL UK',
            'title' => 'Sample Review Room',
            'image' => asset('/uploads/gallery/4.jpg'),
            'slot' => 'left-top',
        ],
    ]);

    $sampleStats = collect([
        (object) [
            'icon' => 'fa-building-o',
            'value' => '6',
            'label' => 'GLOBAL OFFICES',
            'subtext' => 'Bangladesh, UK, India',
        ],
        (object) [
            'icon' => 'fa-users',
            'value' => '220+',
            'label' => 'TEAM MEMBERS',
            'subtext' => 'Across all locations',
        ],
        (object) [
            'icon' => 'fa-map-marker',
            'value' => '5+',
            'label' => 'SHOWROOMS & LABS',
            'subtext' => 'Design, Sample, Development',
        ],
        (object) [
            'icon' => 'fa-compass',
            'value' => '1',
            'label' => 'PURPOSE',
            'subtext' => 'Deliver excellence in every thread',
        ],
    ]);

    $headerData = $galleryHeader ?? $sampleGalleryHeader;
    $pillars = collect($galleryPillars ?? $samplePillars);
    $locations = collect($galleryLocations ?? $sampleLocations);
    $photos = collect($galleryPhotos ?? $samplePhotos);
    $stats = collect($galleryStats ?? $sampleStats);
    $defaultLocation = $locations->first()->slug ?? 'dsl-bd';
@endphp

<section class="gallery-section section_top_bottom" id="gallerySection">
    <div class="container">

        {{-- Top Row: Headline & 3 Pillars --}}
        <div class="row g-4 align-items-start mb-4">
            <div class="col-12 col-lg-6">
                <div class="gallery-eyebrow">
                    <span class="gallery-eyebrow-line" aria-hidden="true"></span>
                    <span>{{ $headerData->eyebrow }}</span>
                </div>

                <h2 class="gallery-heading">
                    {{ $headerData->title_line_1_start }}
                    <span class="gallery-heading-italic">{{ $headerData->title_line_1_italic }}</span><br>
                    {{ $headerData->title_line_2_start }}
                    <span class="gallery-heading-italic">{{ $headerData->title_line_2_italic }}</span>
                </h2>

                <p class="gallery-description mb-0">
                    {{ $headerData->description }}
                </p>
            </div>

            <div class="col-12 col-lg-6">
                <div class="d-flex justify-content-lg-end mb-4">
                    <a href="{{ $headerData->cta_url }}" class="gallery-cta-btn">
                        <span>{{ $headerData->cta_text }}</span>
                        <span aria-hidden="true">&#8599;</span>
                    </a>
                </div>

                <div class="row g-3 text-center">
                    @foreach($pillars as $pillar)
                        <div class="col-4">
                            <div class="gallery-pillar-item">
                                <span class="gallery-pillar-icon" aria-hidden="true">
                                    <i class="fa {{ $pillar->icon }}"></i>
                                </span>
                                <h3 class="gallery-pillar-title">{{ $pillar->title }}</h3>
                                <p class="gallery-pillar-sub">{{ $pillar->subtitle }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Location Filter Tabs --}}
        <div class="gallery-tabs d-flex flex-wrap gap-2 mb-4" id="galleryLocationTabs" role="tablist">
            @foreach($locations as $loc)
                <button type="button"
                        class="gallery-tab-btn {{ $loc->slug === $defaultLocation ? 'is-active' : '' }}"
                        data-gallery-location="{{ $loc->slug }}">
                    <i class="fa {{ $loc->icon ?? 'fa-building' }}" aria-hidden="true"></i>
                    <span>{{ $loc->name }}</span>
                </button>
            @endforeach
        </div>

        {{-- Dynamic Collage Grid (Populated & Filtered via JS from $photos) --}}
        <div class="gallery-collage-wrap mb-4" id="galleryCollageGrid"></div>

        {{-- Bottom Stats Bar --}}
        <div class="gallery-stats-bar">
            <div class="row g-3 align-items-center">
                @foreach($stats as $stat)
                    <div class="col-6 col-lg-3">
                        <div class="gallery-stat-item">
                            <span class="gallery-stat-icon" aria-hidden="true">
                                <i class="fa {{ $stat->icon }}"></i>
                            </span>
                            <div>
                                <div class="gallery-stat-top">
                                    <span class="gallery-stat-value">{{ $stat->value }}</span>
                                    <span class="gallery-stat-label">{{ $stat->label }}</span>
                                </div>
                                <div class="gallery-stat-sub">{{ $stat->subtext }}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
<div class="gallery-modal-overlay" id="galleryModal" aria-hidden="true">
    <button type="button" class="gallery-modal-btn gallery-modal-close" id="galleryModalClose" aria-label="Close">&times;</button>
    <button type="button" class="gallery-modal-btn gallery-modal-prev" id="galleryModalPrev" aria-label="Previous">&#8249;</button>

    <div class="gallery-modal-box">
        <img id="galleryModalImg" src="" alt="">
        <div class="gallery-modal-caption" id="galleryModalCaption"></div>
        <div class="gallery-modal-counter" id="galleryModalCounter">1 / 1</div>
    </div>

    <button type="button" class="gallery-modal-btn gallery-modal-next" id="galleryModalNext" aria-label="Next">&#8250;</button>
</div>
<!-- ================ GALLERY End================ -->

<!-- ================ Sustainability Start================ -->
 @php
    $sustainabilityPillars = [
        [
            'title' => 'SUSTAINABLE MATERIALS',
            'description' => 'Eco-friendly fabrics and responsible sources.',
            'icon' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>'
        ],
        [
            'title' => 'REDUCING IMPACT',
            'description' => 'Lowering carbon emissions at every step.',
            'icon' => '<path d="M7 19H4.815a1.83 1.83 0 0 1-1.57-.881 1.785 1.785 0 0 1-.004-1.784L7.196 9.5"/><path d="M11 19h8.203a1.83 1.83 0 0 0 1.556-.89 1.784 1.784 0 0 0 0-1.775l-1.226-2.12"/><path d="m14 16-3 3 3 3"/><path d="M8.293 13.596 7.196 9.5 3.1 10.598"/><path d="m9.344 5.811 1.093-1.892A1.83 1.83 0 0 1 11.985 3a1.784 1.784 0 0 1 1.546.888l3.943 6.843"/><path d="m13.378 9.633 4.096 1.098 1.097-4.096"/>'
        ],
        [
            'title' => 'ETHICAL WORKPLACES',
            'description' => 'Safe, fair & inclusive environments.',
            'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'
        ],
        [
            'title' => 'CIRCULAR INITIATIVES',
            'description' => 'Recycling, reusing & reducing waste.',
            'icon' => '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>'
        ]
    ];

    $certifications = ['BCI', 'GLOBAL RECYCLED STANDARD', 'SEDEX', 'HIGG INDEX'];
@endphp

<section class="sustainability-section" style="background-image: url('{{ asset('/uploads/background.jpg') }}');">
    <!-- Soft misty overlay to ensure text readability -->
    <div class="sustainability-overlay"></div>

    <div class="container sustainability-container position-relative">
        <div class="row align-items-center gy-5">
            
            <!-- Left Column: Eyebrow, Heading, Description & CTA -->
            <div class="col-lg-4">
                <div class="sustainability-eyebrow">
                    <span class="sustainability-eyebrow-line"></span>
                    <span>SUSTAINABILITY</span>
                </div>

                <h2 class="sustainability-heading">
                    For People.<br>
                    For Planet.<br>
                    For Tomorrow.
                </h2>

                <p class="sustainability-description">
                    We are committed to building a sustainable future through responsible practices and continuous innovation.
                </p>

                <a href="{{ url('/sustainability') }}" class="sustainability-cta-btn">
                    <span>OUR SUSTAINABILITY JOURNEY</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a>
            </div>

            <!-- Center Column: Circular Video Trigger -->
            <div class="col-lg-4 d-flex justify-content-center">
                <div class="sustainability-video-circle" 
                     role="button" 
                     tabindex="0"
                     data-bs-toggle="modal" 
                     data-bs-target="#sustainabilityVideoModal"
                     data-video-src="/uploads/video.mp4">
                    
                    <img src="{{ asset('/uploads/bg.jpg') }}" 
                         alt="A Greener Future Together" 
                         class="sustainability-video-thumb">
                    
                    <div class="sustainability-video-tint"></div>

                    <div class="sustainability-video-content">
                        <h3 class="sustainability-video-title">
                            A GREENER FUTURE<br>TOGETHER
                        </h3>
                        <span class="sustainability-play-btn" aria-label="Play Video">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="currentColor">
                                <polygon points="6 3 20 12 6 21 6 3"/>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Right Column: 2x2 Feature Cards & Certifications -->
            <div class="col-lg-4">
                <div class="row g-3">
                    @foreach($sustainabilityPillars as $pillar)
                        <div class="col-sm-6">
                            <div class="sustainability-card">
                                <div class="sustainability-card-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        {!! $pillar['icon'] !!}
                                    </svg>
                                </div>
                                <h4 class="sustainability-card-title">{{ $pillar['title'] }}</h4>
                                <p class="sustainability-card-text">{{ $pillar['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Certifications Footer -->
                <div class="sustainability-cert-wrapper mt-4">
                    <div class="sustainability-cert-label">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#f69520" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                        </svg>
                        <span>Proud members of global sustainability initiatives</span>
                    </div>
                    <div class="sustainability-cert-list">
                        @foreach($certifications as $cert)
                            <span class="sustainability-cert-item">{{ $cert }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Video Popup Modal (Bootstrap 5) -->
<div class="modal fade sustainability-modal" id="sustainabilityVideoModal" tabindex="-1" aria-labelledby="sustainabilityVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content sustainability-modal-content">
            <button type="button" class="btn-close btn-close-white sustainability-modal-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <video id="sustainabilityVideoPlayer" class="w-100 h-100" controls playsinline preload="metadata">
                        <source id="sustainabilityVideoSource" src="" type="video/mp4">
                        Your browser does not support the MP4 video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ================ Sustainability End================ -->


<!-- ================Certification Start================ -->
 @php
    $certificationPillars = [
        [
            'title' => 'GLOBAL COMPLIANCE',
            'description' => 'Aligned with leading international standards.',
            'icon' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>'
        ],
        [
            'title' => 'RESPONSIBLE SOURCING',
            'description' => 'Ethical practices from source to shelf.',
            'icon' => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>'
        ],
        [
            'title' => 'VERIFIED PARTNER NETWORK',
            'description' => 'Rigorous audits and ongoing monitoring.',
            'icon' => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>'
        ]
    ];
@endphp

<section id="certification" class="section_top_bottom bg-light">
<section class="certification_text-section">
    <div class="container certification_text-container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="certification_text-eyebrow">
                    <span class="certification_text-eyebrow-line"></span>
                    <span>CERTIFICATIONS &amp; COMPLIANCE</span>
                </div>

                <h2 class="certification_text-heading">
                    Certified Standards.<br>
                    Trusted <span class="certification_text-heading-italic">Partnerships.</span>
                </h2>

                <p class="certification_text-subtitle">
                    Our manufacturing partners are compliant with international standards and code of conduct.
                </p>

                <!-- <a href="{{ url('/standards') }}" class="certification_text-btn">
                    <span>EXPLORE OUR STANDARDS</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                    </svg>
                </a> -->
            </div>
            <div class="col-lg-6">
                <div class="row g-4 text-center">
                    @foreach($certificationPillars as $pillar)
                        <div class="col-sm-4">
                            <div class="certification_text-pillar">
                                <div class="certification_text-icon-ring">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        {!! $pillar['icon'] !!}
                                    </svg>
                                </div>
                                <h3 class="certification_text-pillar-title">{{ $pillar['title'] }}</h3>
                                <p class="certification_text-pillar-desc">{{ $pillar['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

@php
    $certificationsList = [
        [
            'title' => 'OEKO-TEX® STANDARD 100',
            'description' => 'Tested for harmful substances.',
            'image' => '/uploads/partner/1.jpg',
            'badge_label' => 'OEKO-TEX STANDARD 100'
        ],
        [
            'title' => 'HIGG INDEX',
            'description' => 'Driving transparency and sustainability.',
            'image' => '/uploads/partner/2.jpg',
            'badge_label' => 'Higg Index'
        ],
        [
            'title' => 'OEKO-TEX® MADE IN GREEN',
            'description' => 'Responsibly produced and traceable.',
            'image' => '/uploads/partner/3.jpg',
            'badge_label' => 'OEKO-TEX MADE IN GREEN'
        ],
        [
            'title' => 'GOTS',
            'description' => 'Organic textiles with strict social criteria.',
            'image' => '/uploads/partner/4.jpg',
            'badge_label' => 'GOTS'
        ],
        [
            'title' => 'ISO 9001:2015',
            'description' => 'Quality management you can trust.',
            'image' => '/uploads/partner/5.jpg',
            'badge_label' => 'ISO 9001:2015'
        ],
        [
            'title' => 'GLOBAL RECYCLED STANDARD',
            'description' => 'Supporting a circular future.',
            'image' => '/uploads/partner/6.jpg',
            'badge_label' => 'Global Recycled Standard'
        ],
        [
            'title' => 'BSCI',
            'description' => 'Business social compliance initiative.',
            'image' => '/uploads/partner/3.jpg',
            'badge_label' => 'BSCI'
        ],
        [
            'title' => 'HIGG INDEX',
            'description' => 'Driving transparency and sustainability.',
            'image' => '/uploads/partner/2.jpg',
            'badge_label' => 'Higg Index'
        ],
        [
            'title' => 'OEKO-TEX® MADE IN GREEN',
            'description' => 'Responsibly produced and traceable.',
            'image' => '/uploads/partner/3.jpg',
            'badge_label' => 'OEKO-TEX MADE IN GREEN'
        ],
        [
            'title' => 'GOTS',
            'description' => 'Organic textiles with strict social criteria.',
            'image' => '/uploads/partner/4.jpg',
            'badge_label' => 'GOTS'
        ],
    ];
@endphp

<section class="certification_slider-section">
    <div class="container certification_slider-container">
        <div class="certification_slider-box">
            <button type="button" class="certification_slider-nav certification_slider-prev" aria-label="Previous certification">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"/>
                </svg>
            </button>

            <button type="button" class="certification_slider-nav certification_slider-next" aria-label="Next certification">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6"/>
                </svg>
            </button>
            <div class="swiper certification_slider-swiper">
                <div class="swiper-wrapper">
                    @foreach($certificationsList as $cert)
                        <div class="swiper-slide certification_slider-slide">
                            <div class="certification_slider-item">
                                <div class="certification_slider-thumb">
                                    <img src="{{ asset($cert['image']) }}"
                                         alt="{{ $cert['badge_label'] }}"
                                         class="certification_slider-img"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="certification_slider-fallback" style="display: none;">
                                        <span>{{ $cert['badge_label'] }}</span>
                                    </div>
                                </div>

                                <h3 class="certification_slider-title">{{ $cert['title'] }}</h3>
                                <span class="certification_slider-divider"></span>
                                <p class="certification_slider-desc">{{ $cert['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="certification_slider-pagination"></div>
            </div>
        </div>
        <div class="certification_slider-banner">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="certification_slider-shield">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="certification_slider-banner-title">
                                Every partner. Every process. Every product.
                            </div>
                            <p class="certification_slider-banner-sub">
                                Built on integrity, verified by globally recognised standards.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <a href="{{ url('/approach') }}" class="certification_slider-banner-link">
                        <span>LEARN MORE ABOUT OUR APPROACH</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 17 17 7"/><path d="M7 7h10v10"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
</section>
<!-- ================Certification End================ -->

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

    $baseRowTwo = [
        ['name' => 'Biedronka', 'image' => '/uploads/trustedby/3.jpg'],
        ['name' => 'MLSE', 'image' => '/uploads/trustedby/6.jpg'],
        ['name' => 'SixLabel', 'image' => '/uploads/trustedby/4.jpg'],
        ['name' => 'next', 'image' => '/uploads/trustedby/1.jpg'],
        ['name' => 'INDITEX', 'image' => '/uploads/trustedby/7.jpg'],
        ['name' => 'JOHN LEWIS & PARTNERS', 'image' => '/uploads/trustedby/5.jpg'],
        ['name' => 'LPP', 'image' => '/uploads/trustedby/2.jpg'],
    ];

    $trustedByRowOne = array_merge($baseRowOne, $baseRowOne);
    $trustedByRowTwo = array_merge($baseRowTwo, $baseRowTwo);
@endphp

<section class="trusted_by-section">
    <div class="container trusted_by-container">

        <!-- Header -->
        <div class="trusted_by-header">
            <div class="trusted_by-eyebrow">
                <span class="trusted_by-eyebrow-line"></span>
                <span>TRUSTED BY</span>
            </div>
            <h2 class="trusted_by-heading">GLOBAL GIANTS</h2>
        </div>

        <!-- Slider 1: Moves Left -->
        <div class="swiper trusted_by-swiper trusted_by-swiper-left">
            <div class="swiper-wrapper trusted_by-wrapper">
                @foreach($trustedByRowOne as $brand)
                    <div class="swiper-slide trusted_by-slide">
                        <div class="trusted_by-logo-box" title="{{ $brand['name'] }}">
                            <img src="{{ asset($brand['image']) }}"
                                 alt="{{ $brand['name'] }}"
                                 class="trusted_by-logo-img"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                            <span class="trusted_by-logo-fallback" style="display: none;">{{ $brand['name'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Slider 2: Moves Right -->
        <div class="swiper trusted_by-swiper trusted_by-swiper-right mt-4">
            <div class="swiper-wrapper trusted_by-wrapper">
                @foreach($trustedByRowTwo as $brand)
                    <div class="swiper-slide trusted_by-slide">
                        <div class="trusted_by-logo-box" title="{{ $brand['name'] }}">
                            <img src="{{ asset($brand['image']) }}"
                                 alt="{{ $brand['name'] }}"
                                 class="trusted_by-logo-img"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';">
                            <span class="trusted_by-logo-fallback" style="display: none;">{{ $brand['name'] }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
<!-- ========== TRUSTED BY End============ -->

<!-- ========== partner's  Start============ -->
 @php
    $quoteData = [
        'quote' => "Customer's and business partner's satisfaction is one of the central aspects of our organizational culture.",
        'author' => 'MOHAMMAD MOFAZZAL HOSEN PABEL, CEO & MANAGING DIRECTOR',
        'company' => 'DSL',
    ];

    $partnerMetrics = [
        [
            'value' => 95,
            'decimals' => 0,
            'prefix' => '',
            'suffix' => '%',
            'label' => 'ON-TIME DELIVERY',
        ],
        [
            'value' => 99.93,
            'decimals' => 2,
            'prefix' => '',
            'suffix' => '%',
            'label' => 'QUALITY ACCEPTANCE',
        ],
        [
            'value' => 163,
            'decimals' => 0,
            'prefix' => '',
            'suffix' => '+',
            'label' => 'HAPPY PARTNERS',
        ],
        [
            'value' => 36,
            'decimals' => 0,
            'prefix' => '',
            'suffix' => 'M+',
            'label' => 'GARMENTS DELIVERED',
        ],
    ];
@endphp

<section class="partner_stats-section">
    <div class="container partner_stats-container">
        <div class="row align-items-center gy-5">

            <!-- Left Column: Quote & Attribution -->
            <div class="col-lg-6">
                <div class="partner_stats-quote-wrap">
                    <span class="partner_stats-accent-bar"></span>

                    <blockquote class="partner_stats-quote">
                        &ldquo;{{ $quoteData['quote'] }}&rdquo;
                    </blockquote>

                    <div class="partner_stats-attribution">
                        &minus; {{ $quoteData['author'] }} &minus;
                        <strong class="partner_stats-company">{{ $quoteData['company'] }}</strong>
                    </div>
                </div>
            </div>

            <!-- Right Column: 2x2 Metrics Grid -->
            <div class="col-lg-6">
                <div class="row g-5 text-center">
                    @foreach($partnerMetrics as $metric)
                        <div class="col-6">
                            <div class="partner_stats-metric">
                                <span class="partner_stats-metric-bar"></span>
                                <div class="partner_stats-metric-value"
                                     data-target="{{ $metric['value'] }}"
                                     data-decimals="{{ $metric['decimals'] }}"
                                     data-prefix="{{ $metric['prefix'] }}"
                                     data-suffix="{{ $metric['suffix'] }}">
                                    {{ $metric['prefix'] }}{{ number_format($metric['value'], $metric['decimals']) }}{{ $metric['suffix'] }}
                                </div>
                                <div class="partner_stats-metric-label">
                                    {{ $metric['label'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ========== partner's  End============ -->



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

<script>
document.addEventListener('DOMContentLoaded', function () {

    const items = @json($strengthsItems);

    let currentIndex = 1;

    const centerImage = document.getElementById('strengths-image');
    const centerTitle = document.getElementById('strengths-title');
    const centerDescription = document.getElementById('strengths-description');
    const centerIcon = document.getElementById('strengths-icon');
    const centerLink = document.getElementById('strengths-link');

    const leftCard = document.querySelector(
        '.strengths-peek[data-position="left"]'
    );

    const rightCard = document.querySelector(
        '.strengths-peek[data-position="right"]'
    );

    const pagination = document.querySelector('.strengths-pagination');

    // Create pagination
    items.forEach((item, index) => {

        const bullet = document.createElement('span');

        bullet.className = 'swiper-pagination-bullet';

        bullet.addEventListener('click', function () {
            currentIndex = index;
            updateStrengths();
        });

        pagination.appendChild(bullet);

    });

    const bullets = pagination.querySelectorAll(
        '.swiper-pagination-bullet'
    );

    // Update side cards
    function updateSideCard(card, item) {

        card.querySelector('img').src = item.image;
        card.querySelector('img').alt = item.title;

        card.querySelector('h4').textContent = item.title;
        card.querySelector('p').textContent = item.description;
        card.querySelector('a').href = item.link;

    }

    // Update all three cards
    function updateStrengths() {

        const total = items.length;

        const leftIndex = (currentIndex - 1 + total) % total;
        const rightIndex = (currentIndex + 1) % total;

        const centerItem = items[currentIndex];

        // Center card
        centerImage.style.opacity = '0';

        setTimeout(() => {
            centerImage.src = centerItem.image;
            centerImage.alt = centerItem.title;
            centerImage.style.opacity = '1';
        }, 150);

        centerTitle.textContent = centerItem.title;
        centerDescription.textContent = centerItem.description;
        centerIcon.className = 'bi ' + centerItem.icon;
        centerLink.href = centerItem.link;

        // Left and right cards
        updateSideCard(leftCard, items[leftIndex]);
        updateSideCard(rightCard, items[rightIndex]);

        // Pagination
        bullets.forEach((bullet, index) => {
            bullet.classList.toggle(
                'swiper-pagination-bullet-active',
                index === currentIndex
            );
        });

    }

    // Next
    document.querySelector('.strengths-next').addEventListener('click', function () {

        currentIndex = (currentIndex + 1) % items.length;

        updateStrengths();

    });

    // Previous
    document.querySelector('.strengths-prev').addEventListener('click', function () {

        currentIndex = (currentIndex - 1 + items.length) % items.length;

        updateStrengths();

    });

    // Initial rendering
    updateStrengths();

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
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof Swiper === 'undefined') return;

    new Swiper('#sampleSwiper', {
        loop: true,
        speed: 600,
        autoplay: {
            delay: 4500,
            disableOnInteraction: false,
        },
        pagination: {
            el: '#sampleSwiper .sample-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '#sampleSwiper .sample-next-btn',
            prevEl: '#sampleSwiper .sample-prev-btn',
        },
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const galleryItemsData = @json($photos->values());
    const defaultLocation = @json($defaultLocation);

    const gridEl = document.getElementById('galleryCollageGrid');
    const tabBtns = document.querySelectorAll('#galleryLocationTabs .gallery-tab-btn');

    const modalEl = document.getElementById('galleryModal');
    const modalImg = document.getElementById('galleryModalImg');
    const modalCaption = document.getElementById('galleryModalCaption');
    const modalCounter = document.getElementById('galleryModalCounter');
    const closeBtn = document.getElementById('galleryModalClose');
    const prevBtn = document.getElementById('galleryModalPrev');
    const nextBtn = document.getElementById('galleryModalNext');

    let activePhotos = [];
    let currentIndex = 0;

    function buildCardHtml(item, index) {
        const badgeText = item.location_label || item.location.toUpperCase();
        return `
            <div class="gallery-card" data-gallery-index="${index}" role="button" tabindex="0" aria-label="${item.title}">
                <img src="${item.image}" alt="${item.title}" class="gallery-card-img" loading="lazy">
                <div class="gallery-card-scrim"></div>
                <span class="gallery-card-badge">
                    <i class="fa fa-building-o" aria-hidden="true"></i>
                    <span>${badgeText}</span>
                </span>
            </div>
        `;
    }

    function renderLocation(locationSlug) {
        activePhotos = galleryItemsData.filter(item => item.location === locationSlug);

        if (!activePhotos.length) {
            gridEl.innerHTML = `<div class="gallery-empty">No gallery photos available for this location yet.</div>`;
            return;
        }

        const leftTop = activePhotos[1] || activePhotos[0];
        const leftBottom = activePhotos[2] || activePhotos[0];
        const centerMain = activePhotos[0];
        const rightTop = activePhotos[3] || activePhotos[0];
        const rightBottom = activePhotos[4] || activePhotos[0];

        const leftTopIdx = activePhotos.indexOf(leftTop);
        const leftBottomIdx = activePhotos.indexOf(leftBottom);
        const centerMainIdx = activePhotos.indexOf(centerMain);
        const rightTopIdx = activePhotos.indexOf(rightTop);
        const rightBottomIdx = activePhotos.indexOf(rightBottom);

        const extraStart = 5;
        const extraPhotos = activePhotos.slice(extraStart);

        let html = `
            <div class="row g-3 align-items-stretch">
                <div class="col-12 col-md-4 d-flex flex-column gap-3">
                    <div class="gallery-slot-half">${buildCardHtml(leftTop, leftTopIdx)}</div>
                    <div class="gallery-slot-half">${buildCardHtml(leftBottom, leftBottomIdx)}</div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="gallery-slot-full">${buildCardHtml(centerMain, centerMainIdx)}</div>
                </div>
                <div class="col-12 col-md-4 d-flex flex-column gap-3">
                    <div class="gallery-slot-half">${buildCardHtml(rightTop, rightTopIdx)}</div>
                    <div class="gallery-slot-half">${buildCardHtml(rightBottom, rightBottomIdx)}</div>
                </div>
            </div>
        `;

        if (extraPhotos.length) {
            html += `<div class="row g-3 mt-1">`;
            extraPhotos.forEach((item, idx) => {
                html += `
                    <div class="col-12 col-sm-6 col-md-4">
                        <div class="gallery-slot-half">${buildCardHtml(item, extraStart + idx)}</div>
                    </div>
                `;
            });
            html += `</div>`;
        }

        gridEl.innerHTML = html;
        bindCardClicks();
    }

    function bindCardClicks() {
        gridEl.querySelectorAll('.gallery-card').forEach(card => {
            const idx = parseInt(card.getAttribute('data-gallery-index'), 10);
            card.addEventListener('click', () => openModal(idx));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openModal(idx);
                }
            });
        });
    }

    function openModal(index) {
        if (!activePhotos.length) return;
        currentIndex = index;
        updateModal();
        modalEl.classList.add('is-open');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modalEl.classList.remove('is-open');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function updateModal() {
        const current = activePhotos[currentIndex];
        modalImg.src = current.image;
        modalImg.alt = current.title;
        modalCaption.textContent = current.title;
        modalCounter.textContent = `${currentIndex + 1} / ${activePhotos.length}`;
    }

    function showPrev() {
        currentIndex = (currentIndex - 1 + activePhotos.length) % activePhotos.length;
        updateModal();
    }

    function showNext() {
        currentIndex = (currentIndex + 1) % activePhotos.length;
        updateModal();
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            tabBtns.forEach(b => b.classList.remove('is-active'));
            this.classList.add('is-active');
            renderLocation(this.getAttribute('data-gallery-location'));
        });
    });

    closeBtn.addEventListener('click', closeModal);
    prevBtn.addEventListener('click', showPrev);
    nextBtn.addEventListener('click', showNext);

    modalEl.addEventListener('click', function (e) {
        if (e.target === modalEl) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (!modalEl.classList.contains('is-open')) return;
        if (e.key === 'Escape') closeModal();
        if (e.key === 'ArrowLeft') showPrev();
        if (e.key === 'ArrowRight') showNext();
    });

    renderLocation(defaultLocation);
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const videoModal = document.getElementById('sustainabilityVideoModal');
    const videoPlayer = document.getElementById('sustainabilityVideoPlayer');
    const videoSource = document.getElementById('sustainabilityVideoSource');
    const trigger = document.querySelector('.sustainability-video-circle');

    if (videoModal && videoPlayer && videoSource && trigger) {
        videoModal.addEventListener('show.bs.modal', function () {
            const videoSrc = trigger.getAttribute('data-video-src');
            videoSource.setAttribute('src', videoSrc);
            videoPlayer.load();
            videoPlayer.play().catch(function () {
                // Fallback if browser blocks autoplay; user can click play controls
            });
        });

        videoModal.addEventListener('hidden.bs.modal', function () {
            videoPlayer.pause();
            videoPlayer.currentTime = 0;
            videoSource.setAttribute('src', '');
            videoPlayer.load();
        });

        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                const modalInstance = bootstrap.Modal.getOrCreateInstance(videoModal);
                modalInstance.show();
            }
        });
    }
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const sliderEl = document.querySelector('.certification_slider-swiper');

    if (sliderEl && typeof Swiper !== 'undefined') {
        new Swiper(sliderEl, {
            slidesPerView: 2,
            spaceBetween: 16,
            loop: true,
            grabCursor: true,
            navigation: {
                nextEl: '.certification_slider-next',
                prevEl: '.certification_slider-prev',
            },
            pagination: {
                el: '.certification_slider-pagination',
                clickable: true,
            },
            breakpoints: {
                576: {
                    slidesPerView: 3,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 5,
                    spaceBetween: 16,
                },
                1200: {
                    slidesPerView: 7,
                    spaceBetween: 16,
                }
            }
        });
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

    const rightEl = document.querySelector('.trusted_by-swiper-right');
    if (rightEl) {
        new Swiper(rightEl, {
            ...baseOptions,
            autoplay: {
                delay: 0,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
                reverseDirection: true,
            },
        });
    }
});
</script>


<script>
    document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.partner_stats-metric-value');
    const section = document.querySelector('.partner_stats-section');

    if (!counters.length || !section) return;

    function formatNumber(num, decimals) {
        return num.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    }

    function animateCounter(el) {
        const target = parseFloat(el.getAttribute('data-target'));
        const decimals = parseInt(el.getAttribute('data-decimals') || '0', 10);
        const prefix = el.getAttribute('data-prefix') || '';
        const suffix = el.getAttribute('data-suffix') || '';

        if (isNaN(target)) return;

        const duration = 1400;
        const startTime = performance.now();

        function update(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            // Ease-out cubic for a smooth finish
            const eased = 1 - Math.pow(1 - progress, 3);
            const currentValue = target * eased;

            el.textContent = prefix + formatNumber(currentValue, decimals) + suffix;

            if (progress < 1) {
                requestAnimationFrame(update);
            } else {
                el.textContent = prefix + formatNumber(target, decimals) + suffix;
            }
        }

        requestAnimationFrame(update);
    }

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    counters.forEach(animateCounter);
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.25 });

        observer.observe(section);
    } else {
        counters.forEach(animateCounter);
    }
});
</script>
</main>
@endsection

