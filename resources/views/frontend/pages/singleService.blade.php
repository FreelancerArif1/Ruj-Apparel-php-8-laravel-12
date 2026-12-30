@extends('frontend.layouts.app')
@section('title', 'Service | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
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
                                    Service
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
                    <div class="col-12 col-lg-7">
                        <div class="blog-details">
                            <div class="card-blog-list" data-aos="fade-up">
                                <div class="card-blog-list-media radius18">
                                    <div class="media serivesingleimage">
                                        <img src="{{ $single->image }}" alt="blog image" width="1000" height="707"
                                            loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="sidebar-filter drawer-blog-sidebar">
                            <div class="drawer-headings d-lg-none" data-aos="fade-up">
                                <div class="heading text-24">Filter</div>
                                <drawer-opener class="svg-wrapper menu-close" data-drawer=".drawer-blog-sidebar">
                                    <svg width="30px" height="30px" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8.00386 9.41816C7.61333 9.02763 7.61334 8.39447 8.00386 8.00395C8.39438 7.61342 9.02755 7.61342 9.41807 8.00395L12.0057 10.5916L14.5907 8.00657C14.9813 7.61605 15.6144 7.61605 16.0049 8.00657C16.3955 8.3971 16.3955 9.03026 16.0049 9.42079L13.4199 12.0058L16.0039 14.5897C16.3944 14.9803 16.3944 15.6134 16.0039 16.0039C15.6133 16.3945 14.9802 16.3945 14.5896 16.0039L12.0057 13.42L9.42097 16.0048C9.03045 16.3953 8.39728 16.3953 8.00676 16.0048C7.61624 15.6142 7.61624 14.9811 8.00676 14.5905L10.5915 12.0058L8.00386 9.41816Z"
                                            fill="currentColor"></path>
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M23 12C23 18.0751 18.0751 23 12 23C5.92487 23 1 18.0751 1 12C1 5.92487 5.92487 1 12 1C18.0751 1 23 5.92487 23 12ZM3.00683 12C3.00683 16.9668 7.03321 20.9932 12 20.9932C16.9668 20.9932 20.9932 16.9668 20.9932 12C20.9932 7.03321 16.9668 3.00683 12 3.00683C7.03321 3.00683 3.00683 7.03321 3.00683 12Z"
                                            fill="currentColor"></path>
                                    </svg>
                                </drawer-opener>
                            </div>
                            <aside class="blog-sidebar">

                                <div class="sidebar-widget radius18" data-aos="fade-up">
                                    <h2 class="sidebar-heading heading text-24">All Services</h2>
                                    <ul class="recent-post list-unstyled">
                                
                                        <div class="row g-4" id="solutionsGrid2">            
                                            @foreach($services as $service)
                                            <div class="col-12 col-md-6 service_single">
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
                                        
                                    </ul>
                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                            <div class="card-blog-content">
                                <h4 class="card-blog-heading heading text-30">
                                    {{ $single->title }}
                                </h4>

                                <div class="blog-description">
                                    {!! $single->description !!}
                                </div>
                            </div>
                    </div>
                </div>


            </div>
        </div>
    </main>
@endsection