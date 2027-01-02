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
            <a href="/contact" class="sust-hero-btn-primary">
              Work With Us <i class="fa fa-long-arrow-right"></i>
            </a>
            <a href="/capabilities" class="sust-hero-btn-outline">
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
        <span class="sust-pillars-eyebrow">{{  $sastainabilitypage->counting_box_5_title}}</span>
        <h2 class="sust-pillars-title">{{  $sastainabilitypage->counting_box_5_count}}</h2>
      </div>

      <div class="row g-4">
        @if (count($sastainabilitypillars) > 0)
        @foreach ($sastainabilitypillars as $sastainabilitypillar)
        <div class="col-lg-4 col-md-6">
          <div class="sust-pillars-card">
            <div class="sust-pillars-icon-box">
              {!! $sastainabilitypillar->icon !!}
            </div>
            <h3 class="sust-pillars-card-title">{!! $sastainabilitypillar->title !!}</h3>
            <div class="sust-pillars-card-desc">
              {!! $sastainabilitypillar->first_description !!}
            </div>
            <div class="sust-pillars-list">
                {!! $sastainabilitypillar->second_description !!}
            </div>
          </div>
        </div>
        @endforeach
        @endif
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
    <a href="/contact" class="sust-cta-btn">
      Get In Touch <i class="fa fa-external-link"></i>
    </a>
  </div>
</section>
<!-- ======== Partner CTA End ======== -->
</main>

{{-- <script src="/frontend/assets/js/main.js" defer></script> --}}
@endsection
