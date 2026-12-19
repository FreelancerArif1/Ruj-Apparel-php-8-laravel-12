@extends('frontend.layouts.app')
@section('title', 'Products | ' . Helper::getSettings('application_name') ?? 'Ruja Apparels')
@section('content')
<main id="productpage">
    <link rel="stylesheet" href="/frontend/assets/css/product.css">

    <!-- 1. BANNER SECTION (productbanner) -->
    <section class="productbanner_section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="productbanner_eyebrow">
                        <span class="productbanner_line"></span>
                        <span>OUR PRODUCTS</span>
                    </div>
                    <h1 class="productbanner_title">{!! $producttext->product_page_title !!}</span>
                    </h1>
                    <span class="all_description"> 
                    <p class="productbanner_desc">
                        {!! $producttext->product_page_description !!}
                    </p>
                    </span>
                    <a href="#productgaller_section" class="btn productbanner_btn">
                        EXPLORE OUR COLLECTION <i class="fa fa-long-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-7">
                    <div class="productbanner_image_wrap">
                        <img src="{!! $producttext->product_page_image !!}"
                             alt="Apparel Showroom"
                             class="img-fluid productbanner_image">
                    </div>
                </div>
            </div>
        </div>
    </section>














<section id="productgaller_section" class="productgaller_section productgaller_section_v2">
    <div class="container">
        <div class="text-center mb-4">
            <div class="productgaller_eyebrow">BROWSE BY CATEGORY</div>
            <h2 class="productgaller_heading"> {!! $producttext->product_page_product_title !!}</h2>
        </div>

        <!-- Horizontal Category Tree Filter (All > Level-1 > Level-2 > Level-3) -->
        <div class="productgaller_filters productgaller_htree_wrap mb-4" id="productgaller_tree_filters">
            <div class="productgaller_htree_all">
                <button type="button"
                        class="productgaller_filter_btn productgaller_level_btn active is-active-path"
                        data-filter="all"
                        data-level="0"
                        data-path="All">
                    All
                </button>
            </div>

            <div class="productgaller_htree_arrow" aria-hidden="true">&gt;</div>

            <div class="productgaller_htree_l1_list">
                @foreach($categoryTree as $mainCat)
                    <div class="productgaller_htree_l1_row" data-main-slug="{{ $mainCat['slug'] }}">
                        <div class="productgaller_htree_l1_col">
                            <button type="button"
                                    class="productgaller_filter_btn productgaller_level_btn productgaller_lvl_1"
                                    data-filter="{{ $mainCat['slug'] }}"
                                    data-level="1"
                                    data-path="{{ $mainCat['title'] }}">
                                {{ $mainCat['title'] }}
                            </button>
                        </div>

                        @if($mainCat['children']->isNotEmpty())
                            <div class="productgaller_htree_arrow" aria-hidden="true">&gt;</div>

                            <div class="productgaller_htree_l2_list">
                                @foreach($mainCat['children'] as $lvl2)
                                    <div class="productgaller_htree_l2_row">
                                        <div class="productgaller_htree_l2_col">
                                            <button type="button"
                                                    class="productgaller_filter_btn productgaller_level_btn productgaller_lvl_2"
                                                    data-filter="{{ $lvl2['slug'] }}"
                                                    data-parent-filter="{{ $mainCat['slug'] }}"
                                                    data-level="2"
                                                    data-path="{{ $mainCat['title'] }} > {{ $lvl2['title'] }}">
                                                {{ $lvl2['title'] }}
                                            </button>
                                        </div>

                                        @if($lvl2['children']->isNotEmpty())
                                            <div class="productgaller_htree_arrow" aria-hidden="true">&gt;</div>

                                            <div class="productgaller_htree_l3_list">
                                                @foreach($lvl2['children'] as $lvl3)
                                                    <button type="button"
                                                            class="productgaller_filter_btn productgaller_level_btn productgaller_lvl_3"
                                                            data-filter="{{ $lvl3['slug'] }}"
                                                            data-parent-filter="{{ $lvl2['slug'] }}"
                                                            data-root-filter="{{ $mainCat['slug'] }}"
                                                            data-level="3"
                                                            data-path="{{ $mainCat['title'] }} > {{ $lvl2['title'] }} > {{ $lvl3['title'] }}">
                                                        {{ $lvl3['title'] }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Active Breadcrumb (1 > 2 > 3 in red) -->
        <div class="text-center mb-5">
            <span class="productgaller_active_path" id="productgaller_active_path">All</span>
        </div>

        <!-- 5-Column Responsive Grid -->
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3 productgaller_grid_wrap" id="productgaller_grid">
            @foreach($products as $index => $product)
                @php
                    $catLabel = $product['category'] ?? 'Uncategorized';
                    $catSlug  = $product['category_slug'] ?? \Illuminate\Support\Str::slug($catLabel);
                    $allSlugs = $product['filter_slugs'] ?? $catSlug;
                    $title    = $product['title'] ?? '';
                    $image    = $product['image'] ?? '';
                    $desc     = trim(strip_tags($product['description'] ?? ''));
                @endphp
                <div class="col productgaller_item productgaller_item_card"
                     data-category="{{ $catSlug }}"
                     data-categories="{{ $allSlugs }}"
                     data-index="{{ $index }}">
                    <div class="productgaller_card productgaller_modal_trigger"
                         role="button"
                         tabindex="0"
                         data-productgaller-modal-target="#productgallerModal"
                         data-title="{{ $title }}"
                         data-category-label="{{ strtoupper($catLabel) }}"
                         data-image="{{ $image }}"
                         data-description="{{ $desc }}">
                        <span class="productgaller_badge">{{ strtoupper($catLabel) }}</span>
                        <img src="{{ $image }}"
                             alt="{{ $title }}"
                             class="productgaller_img productgaller_img_fit"
                             loading="lazy">
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Load More & Count -->
        <div class="text-center mt-5">
            <button type="button" id="productgaller_load_more" class="btn productgaller_load_btn">
                LOAD MORE
            </button>
            <div class="productgaller_count mt-2" id="productgaller_count_text">
                Showing 0 products
            </div>
        </div>
    </div>
</section>












    <div class="modal fade productgaller_modal" id="productgallerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content productgaller_modal_content">
                <button type="button" class="btn-close productgaller_modal_close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="row g-0">
                    <div class="col-md-6">
                        <img src="" alt="" id="productgaller_modal_img" class="productgaller_modal_img">
                    </div>
                    <div class="col-md-6 d-flex flex-column justify-content-center p-4">
                        <span class="productgaller_modal_badge mb-3" id="productgaller_modal_category">CATEGORY</span>
                        <h3 class="productgaller_modal_title mb-3" id="productgaller_modal_title">Product Title</h3>
                        <p class="productgaller_modal_desc mb-4" id="productgaller_modal_desc">Product description goes here.</p>


                        <div class="productgaller_modal_actions row g-3 mt-auto pt-4">
                            <div class="col-sm-6">
                                <a href="{{ url('/sample-request') }}"
                                id="productgaller_modal_sample_btn"
                                class="btn productgaller_btn_sample w-100">
                                    REQUEST A SAMPLE <i class="fa fa-arrow-right productgaller_btn_arrow"></i>
                                </a>
                            </div>
                            <div class="col-sm-6">
                                <a href="#productcontact_section"
                                id="productgaller_modal_quote_btn"
                                class="btn productgaller_btn_quote w-100"
                                data-bs-dismiss="modal">
                                    GET A QUOTE
                                </a>
                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. SERVICE / FEATURES SECTION (productservice) -->
    <section class="productservice_section">
        <div class="container">
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="productservice_card">
                        <div class="productservice_icon">
                            <i class="fa fa-shield"></i>
                        </div>
                        <h4 class="productservice_title">Quality Materials</h4>
                        <p class="productservice_desc">Premium fabrics from globally certified suppliers</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="productservice_card">
                        <div class="productservice_icon">
                            <i class="fa fa-magic"></i>
                        </div>
                        <h4 class="productservice_title">Trendy Designs</h4>
                        <p class="productservice_desc">Forward-thinking aesthetics appealing to global trends</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="productservice_card">
                        <div class="productservice_icon">
                            <i class="fa fa-leaf"></i>
                        </div>
                        <h4 class="productservice_title">Responsible Production</h4>
                        <p class="productservice_desc">Eco-conscious manufacturing minimizing waste</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="productservice_card">
                        <div class="productservice_icon">
                            <i class="fa fa-heart-o"></i>
                        </div>
                        <h4 class="productservice_title">Custom Solutions</h4>
                        <p class="productservice_desc">Tailored manufacturing for your brand requirements</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CONTACT CTA SECTION (productcontact) -->
    <section id="productcontact_section" class="productcontact_section">
        <div class="container">
            <div class="productcontact_wrap d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="productcontact_icon_box">
                        <i class="fa fa-shopping-bag"></i>
                    </div>
                    <div>
                        <h3 class="productcontact_title mb-1">{!! $producttext->product_page_loocking_for_title !!}</h3>
                        <p class="productcontact_desc mb-0">{!! $producttext->product_page_loocking_for_description !!}</p>
                    </div>
                </div>
                <div class="productcontact_action">
                    <a href="{{ url('/contact-us') }}" class="btn productcontact_btn">
                        CONTACT OUR TEAM <i class="fa fa-long-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

 








<script src="/frontend/assets/js/product.js"></script>
</main>
@endsection