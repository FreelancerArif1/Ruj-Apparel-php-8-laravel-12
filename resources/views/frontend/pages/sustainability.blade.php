@extends('frontend.layouts.app')
@section('title', 'Sustainability | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')
<link rel="stylesheet" href="/frontend/assets/css/sustainability.css">
<main id="ruja_sustainability_page">
<!-- ======== Sustainability Hero Start ======== -->
  <section class="sust-hero-section" style="background-image: linear-gradient(90deg, rgba(244, 239, 232, 0.96) 0%, rgba(244, 239, 232, 0.88) 45%, rgba(244, 239, 232, 0.2) 100%), url('{{ asset($sastainabilitypage->background_image) }}');">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-8">
          <div class="sust-hero-eyebrow">Sustainability</div>
          <div class="sust-hero-title">
            {!! $sastainabilitypage->main_title !!}
          </div>
          <div class="sust-hero-desc">
            {!! $sastainabilitypage->main_description !!}
          </div>
          <div class="sust-hero-btn-group">
            <a href="#contact" class="sust-hero-btn-primary">
              Work With Us <i class="fa fa-long-arrow-right"></i>
            </a>
            <a href="#pillars" class="sust-hero-btn-outline">
              Our Capabilities
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ======== Sustainability Hero End ======== -->


  <!-- ======== Sustainability Stats Start ======== -->
  <section class="sust-stats-section">
    <div class="container">
      <div class="row g-3">
        <div class="col-6 col-md-3">
          <div class="sust-stats-item">
            <div class="sust-stats-number">{{ $sastainabilitypage->counting_box_1_title }}</div>
            <p class="sust-stats-label">{{ $sastainabilitypage->counting_box_1_count }}</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="sust-stats-item">
            <div class="sust-stats-number">{{ $sastainabilitypage->counting_box_2_title }}</div>
            <p class="sust-stats-label">{{ $sastainabilitypage->counting_box_2_count }}</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="sust-stats-item">
            <div class="sust-stats-number">{{ $sastainabilitypage->counting_box_3_title }}</div>
            <p class="sust-stats-label">{{ $sastainabilitypage->counting_box_3_count}}</p>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="sust-stats-item">
            <div class="sust-stats-number">{{ $sastainabilitypage->counting_box_4_title }}</div>
            <p class="sust-stats-label">{{ $sastainabilitypage->counting_box_4_count }}</p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ======== Sustainability Stats End ======== -->


  <!-- ======== Our Commitment Start ======== -->
  <section class="sust-commit-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="sust-commit-eyebrow">Our Commitment</div>
          <h2 class="sust-commit-title">{!! $sastainabilitypage->commitment_title !!}</h2>
          <p class="sust-commit-text">
            {!! $sastainabilitypage->commitment_description !!}
          </p>
        </div>

        <div class="col-lg-6">
          <div class="sust-commit-media-wrap">
            <img src="{{ asset($sastainabilitypage->commitment_image) }}"
                 alt="{{ $sastainabilitypage->commitment_image_title }}"
                 class="sust-commit-img">
            <div class="sust-commit-badge">
              <div class="sust-commit-badge-icon">
                {!! $sastainabilitypage->commitment_image_icon !!} 
              </div>
              <div>
                <p class="sust-commit-badge-title">{{ $sastainabilitypage->commitment_image_title }}</p>
                <p class="sust-commit-badge-sub">{{ $sastainabilitypage->commitment_image_description }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ======== Our Commitment End ======== -->


  <!-- ======== Six Pillars Start ======== -->
  <section id="pillars" class="sust-pillars-section">
    <div class="container">
      <div class="sust-pillars-header">
        <span class="sust-pillars-eyebrow">Our Approach</span>
        <h2 class="sust-pillars-title">Six Pillars of Responsible Fashion</h2>
      </div>

      <div class="row g-4">
        <!-- Pillar 1 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-leaf"></i>
            </div>
            <h3 class="sust-pillars-card-title">Sustainable Materials</h3>
            <p class="sust-pillars-card-desc">
              We source innovative fabrics, trims and practices aligned with eco-friendly standards from organic cotton to recycled polyester.
            </p>
            <ul class="sust-pillars-list">
              <li>Organic &amp; recycled fabric sourcing</li>
              <li>BCI cotton programmes</li>
              <li>Low-impact dye processes</li>
              <li>Responsible material certification</li>
            </ul>
          </div>
        </div>

        <!-- Pillar 2 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-shield"></i>
            </div>
            <h3 class="sust-pillars-card-title">Ethical Compliance</h3>
            <p class="sust-pillars-card-desc">
              Every factory partner is monitored against global compliance codes. Worker rights, fair wages and safe conditions are non-negotiable.
            </p>
            <ul class="sust-pillars-list">
              <li>BSCI aligned factories</li>
              <li>Accord on Fire &amp; Building Safety</li>
              <li>WRAP certification</li>
              <li>ILO code of conduct</li>
            </ul>
          </div>
        </div>

        <!-- Pillar 3 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-users"></i>
            </div>
            <h3 class="sust-pillars-card-title">People &amp; Community</h3>
            <p class="sust-pillars-card-desc">
              We invest in the communities and workers behind every garment through training, fair pay and inclusive workplace standards.
            </p>
            <ul class="sust-pillars-list">
              <li>Worker welfare programmes</li>
              <li>Gender equality initiatives</li>
              <li>Local community investment</li>
              <li>Skills training &amp; development</li>
            </ul>
          </div>
        </div>

        <!-- Pillar 4 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-globe"></i>
            </div>
            <h3 class="sust-pillars-card-title">Reducing Environmental Impact</h3>
            <p class="sust-pillars-card-desc">
              We actively minimize waste and energy consumption across our supply chain, working towards a lower-carbon future.
            </p>
            <ul class="sust-pillars-list">
              <li>Water-efficient production processes</li>
              <li>Waste reduction across facilities</li>
              <li>Carbon footprint monitoring</li>
              <li>Eco-friendly packaging options</li>
            </ul>
          </div>
        </div>

        <!-- Pillar 5 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-cogs"></i>
            </div>
            <h3 class="sust-pillars-card-title">Innovation in Manufacturing</h3>
            <p class="sust-pillars-card-desc">
              From laser wash denim to bio-based finishes, we continuously explore cleaner, smarter production technologies.
            </p>
            <ul class="sust-pillars-list">
              <li>Laser wash technology for denim</li>
              <li>PFC-free DWR coatings</li>
              <li>Reduced chemical processing</li>
              <li>Closed-loop water systems</li>
            </ul>
          </div>
        </div>

        <!-- Pillar 6 -->
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              <i class="fa fa-recycle"></i>
            </div>
            <h3 class="sust-pillars-card-title">Circular Thinking</h3>
            <p class="sust-pillars-card-desc">
              We design with end-of-life in mind — supporting clients who want recyclable, repairable or take-back programme garments.
            </p>
            <ul class="sust-pillars-list">
              <li>Recyclable packaging design</li>
              <li>End-of-life fabric planning</li>
              <li>Circular design consultation</li>
              <li>Partner take-back initiatives</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- ======== Six Pillars End ======== -->


  <!-- ======== Certifications Start ======== -->
  <section class="sust-cert-section">
    <div class="container">
      <span class="sust-cert-eyebrow">{{ $sastainabilitypage->certifications_up_title }}</span>
      <h2 class="sust-cert-title">{{ $sastainabilitypage->certifications_bottom_title }}</h2>
      <div class="sust-cert-badges">
        @if(!empty($sastainabilitypage->certifications_word))
          @foreach(explode(',', $sastainabilitypage->certifications_word) as $word)
            <span class="sust-cert-pill">{{ trim($word) }}</span>
          @endforeach
        @endif
      </div>
    </div>
  </section>
  <!-- ======== Certifications End ======== -->
   <!-- ======== Partner CTA Start ======== -->
<section id="contact" class="sust-cta-section">
  <div class="container">
    <span class="sust-cta-eyebrow">{{ $sastainabilitypage->partner_up_title }}</span>
    <div class="sust-cta-title">
      {!! $sastainabilitypage->partner_bottom_title !!}
    </div>
    <a href="#" class="sust-cta-btn">
      Get In Touch <i class="fa fa-external-link"></i>
    </a>
  </div>
</section>
<!-- ======== Partner CTA End ======== -->
</main>

{{-- <script src="/frontend/assets/js/main.js" defer></script> --}}
@endsection
