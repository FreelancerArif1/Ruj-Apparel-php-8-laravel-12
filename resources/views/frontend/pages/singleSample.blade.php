@extends('frontend.layouts.app')
@section('title', 'Sample Development | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')

<style>
    .service_single {
        width: 50%;
    }
    .sidebar-widget {
    --padding: 15px 36px;
    }
    .sidebar-heading {
        text-transform: uppercase;
    }
    .text-24 {
        font-size: 20px;
        font-weight: 600;
    }
    .solution-item .icon-wrap {
        width: 40px;
        height: 40px;
    }
</style>
    <main id="blog_page">
        <div class="page-banner overlay">
            <div class="media media-bg">
                <img src="{{ $single->banner }}" width="1920" height="520" loading="eager"
                    alt="Page Banner Image">
            </div>
            <div class="page-banner-content">
                <div class="container text-left">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="left_side_about">

                                <h3 class="heading text-40 fw-700 text-uppercase mb-4" data-aos="fade-up">
                                    Sample Development
                                </h3>
                                <div class="about_main_paragraph" data-aos="fade-up" data-aos-delay="200">
                                    {{ $single->title }}
                                </div>

                                <p class="banner_short_description">{{ $single->short_description }}</p>
                            </div>
                        </div>
                        <div class="col-md-6"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog List -->
        <div class="page-blog-details section-padding">
            <div class="container">
                <drawer-opener class="open-sidebar svg-wrapper text text-20 fw-500 d-lg-none"
                    data-drawer=".drawer-blog-sidebar" data-aos="fade-up">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                    </svg>
                    Filter
                </drawer-opener>
                <div class="row">
                    <div class="col-12 col-lg-12">
                       <div class="" data-aos="fade-up">
                            <div class="card-blog-content">
                            <h4 class="card-blog-heading heading text-30">
                                {{ $single->title }}
                            </h4>

                            <div class="row">
                                @if (count($sampleimages) > 0)
                                    @foreach ($sampleimages as $sampleimage)
                                        <div class="col-md-4">
                                            <div class="sampleimage_single">
                                                <img src="{{$sampleimage->image}}" alt="">
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            <div class="blog-description">
                                {!! $single->description !!}
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
         


            </div>
        </div>
    </main>
@endsection