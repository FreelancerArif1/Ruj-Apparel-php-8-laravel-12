@php
    use App\Models\Service;
    use App\Models\Productcategory;
    $services = Service::where('status', 1)->select('title', 'slug')->orderBy('serial', 'asc')->get();
    
$productcategories = Productcategory::where('status', 1)
    ->whereNull('parent_id')
    ->with('children.children.children')
    ->orderBy('serial', 'asc')
    ->get();
@endphp
<style>
    
   .bg-white {
    background-color: #0a1630 !important;
}
</style>
<nav id="mainvanbar" class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center nav_logo" href="/">
            <img src="{{ Helper::getSettings('site_logo') ? asset(Helper::getSettings('site_logo')) : '/logo.png' }}" alt="logo-image">
        </a>

        <!-- Custom Toggle Button -->
        <button class="navbar-toggler welly_toggle_btn" type="button" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }} fw-medium-changed" href="{{ route('home') }}">
                        HOME
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }} fw-medium-changed" href="/about-us">
                        ABOUT US
                    </a>
                </li>

                <!-- Services Dropdown -->
                <li class="nav-item dropdown hover-dropdown custom-corner-item">
                    <a class="nav-link fw-medium-changed dropdown-toggle-changed welly_service_btn {{ request()->is('service/*') ? 'active' : '' }}"
                       id="servicesDropdown"
                       href="javascript:void(0);"
                       role="button">
                        SERVICES
                    </a>

                    <ul class="dropdown-menu top-pointer-dropdown" aria-labelledby="servicesDropdown">
                        @foreach($services as $service)
                            <li>
                                <a class="dropdown-item" href="/service/{{ $service->slug }}">
                                    {{ $service->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>














<!-- Products Dropdown -->
<li class="nav-item dropdown hover-dropdown custom-corner-item product-nav-main">

    <a class="nav-link fw-medium-changed dropdown-toggle-changed {{ request()->is('product/*') ? 'active' : '' }}"
       id="productsDropdown"
       href="/products"
       role="button">
        PRODUCTS
    </a>

    <!-- Level 1 -->

    <ul class="dropdown-menu top-pointer-dropdown product-nav-level-1"
        aria-labelledby="productsDropdown">

        @foreach($productcategories as $level1)

            <li class="product-nav-parent">

                {{-- Level 1 --}}
                <a class="dropdown-item product-nav-link"
                href="{{ url('/products?category=' . $level1->slug) }}">

                    {{ $level1->title }}

                    @if($level1->children->isNotEmpty())
                        <span class="product-nav-arrow"></span>
                    @endif

                </a>

                @if($level1->children->isNotEmpty())

                    {{-- Level 2 --}}
                    <ul class="dropdown-menu product-nav-level-2">

                        @foreach($level1->children as $level2)

                            <li class="product-nav-parent">

                                <a class="dropdown-item product-nav-link"
                                href="{{ url('/products?category=' . $level2->slug) }}">

                                    {{ $level2->title }}

                                    @if($level2->children->isNotEmpty())
                                        <span class="product-nav-arrow"></span>
                                    @endif

                                </a>

                                @if($level2->children->isNotEmpty())

                                    {{-- Level 3 --}}
                                    <ul class="dropdown-menu product-nav-level-3">

                                        @foreach($level2->children as $level3)

                                            <li>

                                                <a class="dropdown-item product-nav-link"
                                                href="{{ url('/products?category=' . $level3->slug) }}">

                                                    {{ $level3->title }}

                                                </a>

                                            </li>

                                        @endforeach

                                    </ul>

                                @endif

                            </li>

                        @endforeach

                    </ul>

                @endif

            </li>

        @endforeach

    </ul>


</li>










                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('team') ? 'active' : '' }} fw-medium-changed" href="#">
                        OUR TEAM
                    </a>

                    
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('career') ? 'active' : '' }} fw-medium-changed" href="#">
                        CAREER
                    </a>
                </li>

                <!-- <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }} fw-medium-changed" href="{{ route('contact') }}">
                        CONTACT US
                    </a>
                </li> -->

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('news') ? 'active' : '' }} fw-medium-changed" href="#">
                        BLOG
                    </a>
                </li>
                <!-- Search Icon -->
                <li class="nav-item">
                    <a class="nav-link fw-medium-changed" href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#searchModal" aria-label="Search">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </a>
                </li>
            </ul>

            <a href="#" class="btn btn-danger px-4 rounded-1">Contact Us</a>
        </div>
    </div>
</nav>

<script>
    $(document).ready(function () {
    // 1. Navbar Toggler Button Logic
    $('.welly_toggle_btn').on('click', function (e) {
        e.preventDefault();

        var $nav = $('#mainNav');

        // Check navbar state after 2 seconds
        setTimeout(function () {
            if ($nav.hasClass('welly_open')) {
                $nav.removeClass('welly_open');
                // Also hide dropdown if navbar is closed
                $nav.find('.dropdown-menu').removeClass('welly_dropdown_open');
            } else {
                $nav.addClass('welly_open');
            }
        }, 10); // 2-second delay
    });

    // 2. "OUR SERVICES" Click Logic (Mobile Only)
    $('.welly_service_btn').on('click', function (e) {
        if ($(window).width() < 992) {
            e.preventDefault();
            // Toggle dropdown open/close state when clicking Our Services
            $(this).siblings('.dropdown-menu').toggleClass('welly_dropdown_open');
        }
    });
});
</script>