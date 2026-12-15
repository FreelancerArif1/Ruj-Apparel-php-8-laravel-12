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
        <div class="order-highlights-divider mb-5"></div>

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

<section class="product-section py-5">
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



 <!-- ========== GALLERY Start========== -->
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
</section>
<div class="img-slider-modal-overlay" id="imgSliderModal">
    <button type="button" class="img-slider-btn img-slider-close" id="imgSliderClose">&times;</button>
    
    <button type="button" class="img-slider-btn img-slider-prev" id="imgSliderPrev">&#10094;</button>
    
    <div class="img-slider-modal-content">
        <img id="imgSliderActiveImg" src="" alt="Popup Image">
        <div class="img-slider-caption" id="imgSliderCaption"></div>
        <div class="img-slider-counter" id="imgSliderCounter">1 / 1</div>
    </div>

    <button type="button" class="img-slider-btn img-slider-next" id="imgSliderNext">&#10095;</button>
</div> -->
<!-- ========== GALLERY End========== -->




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
</main>
@endsection

