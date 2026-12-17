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
    </style>



    @php
        $bannerImage = '/uploads/about/img.png';
    @endphp
    <!-- ======Banner Start====== -->
    <section class="about_page_banner_section position-relative overflow-hidden">
        <img src="{{ $bannerImage }}"
                alt="{{ $about->baner_title ?? 'Trusted Global Apparel Partner' }}"
                class="about_page_banner_bg_media">
        <div class="about_page_banner_overlay"></div>

        <div class="container position-relative about_page_banner_container">
            <div class="row align-items-center about_page_banner_row">
                <div class="col-lg-6 col-md-8 col-12 about_page_banner_content">
                    <div class="about_page_banner_eyebrow_wrap d-flex align-items-center">
                        <span class="about_page_banner_line"></span>
                        <span class="about_page_banner_eyebrow">
                            {{ $about->baner_subtitle ?? 'ABOUT RUJA APPARELS' }}
                        </span>
                    </div>

                    <h1 class="about_page_banner_title">
                        <span class="about_page_banner_title_bold">
                            {{ $about->baner_heading_primary ?? 'Trusted Global' }}
                        </span>
                        <span class="about_page_banner_title_italic">
                            {{ $about->baner_heading_accent ?? 'Apparel Partner.' }}
                        </span>
                    </h1>

                    <p class="about_page_banner_description">
                        {!!  $about->baner_description ?? 'Certified apparel sourcing partner helping brands achieve their goals with high-quality solutions and seamless production.' !!}
                    </p>

                    <div class="mt-2 about_page_banner_actions d-flex flex-wrap align-items-center">
                        <a href="#"
                        class="btn about_page_banner_btn about_page_banner_btn_primary">
                            {{ $about->baner_primary_text ?? 'WORK WITH US' }}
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
                            {{ $about->baner_subtitle ?? 'Our Story' }}
                        </span>
                    </div>

                    <h1 class="about_page_banner_title">
                        <span class="about_page_banner_title_bold">
                            {{ $about->baner_heading_primary ?? 'Trusted Global' }}
                        </span>
                        <span class="about_page_banner_title_italic">
                            {{ $about->baner_heading_accent ?? 'Apparel Partner.' }}
                        </span>
                    </h1>

                    <p class="about_page_banner_description">
                        {!!  $about->baner_description ?? 'Certified apparel sourcing partner helping brands achieve their goals with high-quality solutions and seamless production.' !!}
                    </p>

                    <div class="mt-2 about_page_banner_actions d-flex flex-wrap align-items-center">
                        <a href="#"
                        class="btn about_page_banner_btn about_page_banner_btn_primary">
                            {{ $about->baner_primary_text ?? 'WORK WITH US' }}
                        </a>

                    </div>
                </div>
                <div class="col-md-6 col-lg-6">
                    @php
                        $galleryImages = array_values(array_filter([
                                '/uploads/about/gallery-1.jpg',
                                '/uploads/about/gallery-2.jpg',
                                '/uploads/about/gallery-3.jpg',
                                '/uploads/about/gallery-4.jpg',
                                '/uploads/about/gallery-5.jpg',
                        ]));

                        $totalSlides = count($galleryImages);
                    @endphp
                    <div class="aboutpage_gallery_slider_section justify-content-center">
                        <div class="aboutpage_gallery_slider_wrapper">

                            {{-- Main Swiper Slider --}}
                            <div class="swiper aboutpage_gallery_slider_main">
                                <div class="swiper-wrapper">
                                    @foreach ($galleryImages as $index => $imgPath)
                                        <div class="swiper-slide aboutpage_gallery_slider_main_slide">
                                            <img src="{{ asset(ltrim($imgPath, '/')) }}"
                                                alt="Gallery Image {{ $index + 1 }}"
                                                class="aboutpage_gallery_slider_main_img">
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Bottom-Right Counter Badge (e.g., 5/5) --}}
                                <div class="aboutpage_gallery_slider_counter">
                                    <span class="aboutpage_gallery_slider_current">1</span>/{{ $totalSlides }}
                                </div>
                            </div>

                            {{-- Thumbnail Strip --}}
                            <div class="swiper aboutpage_gallery_slider_thumbs mt-3">
                                <div class="swiper-wrapper">
                                    @foreach ($galleryImages as $index => $imgPath)
                                        <div class="swiper-slide aboutpage_gallery_slider_thumb_slide">
                                            <div class="aboutpage_gallery_slider_thumb_box">
                                                <img src="{{ asset(ltrim($imgPath, '/')) }}"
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
    <section id="mission_vission"
        style="background-image: url(/frontend/assets/img/mission.jpg);background-repeat: no-repeatborder-top: 1px solid #ffffff47;
    border-bottom: 1px solid #ffffff47;;
background-size: cover;
background-position: center;">
        <div class="mission_overlay section-padding">
            <div class="container ">
                <div class="choose-bottom">
                    <div class="choose-bottom-cards">
                        <div class="row">
                            <div class="col-12 col-lg-6 col-xl-6" data-aos="fade-up">
                                <div class="card-icon-text card-icon-text-horizontal">
                                    <div class="svg-wrapper">
                                        <svg viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="70" height="70" rx="10" fill="white" />
                                            <g clip-path="url(#clip0_9088_8924)">
                                                <path
                                                    d="M35 27.0312C30.606 27.0312 27.0312 30.606 27.0312 35C27.0312 39.394 30.606 42.9688 35 42.9688C39.394 42.9688 42.9688 39.394 42.9688 35C42.9688 30.606 39.394 27.0312 35 27.0312ZM35 41.4062C31.4676 41.4062 28.5938 38.5324 28.5938 35C28.5938 31.4676 31.4676 28.5938 35 28.5938C38.5324 28.5938 41.4062 31.4676 41.4062 35C41.4062 38.5324 38.5324 41.4062 35 41.4062Z"
                                                    fill="#414e57" />
                                                <path
                                                    d="M34.9998 34.2784C34.4895 34.2784 34.0742 33.9339 34.0742 33.5105C34.0742 33.0872 34.4895 32.7427 34.9998 32.7427C35.5102 32.7427 35.9255 33.0872 35.9255 33.5105C35.9255 33.942 36.2753 34.2918 36.7067 34.2918C37.1381 34.2918 37.488 33.942 37.488 33.5105C37.488 32.4812 36.7714 31.6062 35.7811 31.2986V31.2578C35.7811 30.8263 35.4313 30.4766 34.9998 30.4766C34.5684 30.4766 34.2186 30.8263 34.2186 31.2578V31.2986C33.2284 31.6062 32.5117 32.4812 32.5117 33.5105C32.5117 34.7955 33.6279 35.8409 34.9998 35.8409C35.5102 35.8409 35.9255 36.1853 35.9255 36.6087C35.9255 37.032 35.5103 37.3765 34.9998 37.3765C34.4894 37.3765 34.0742 37.032 34.0742 36.6087C34.0742 36.1772 33.7244 35.8274 33.293 35.8274C32.8616 35.8274 32.5117 36.1772 32.5117 36.6087C32.5117 37.6384 33.2287 38.5136 34.2195 38.8209C34.2296 39.2436 34.5748 39.5833 34.9998 39.5833C35.4249 39.5833 35.77 39.2436 35.7802 38.8209C36.7709 38.5136 37.488 37.6384 37.488 36.6087C37.488 35.3237 36.3718 34.2784 34.9998 34.2784Z"
                                                    fill="#414e57" />
                                                <path
                                                    d="M50.1774 21.7288L50.1619 21.7132C49.8567 21.4081 49.3622 21.4081 49.0569 21.7132C48.7519 22.0183 48.7519 22.5129 49.0569 22.8181L49.0726 22.8337C49.2251 22.9863 49.4251 23.0626 49.625 23.0626C49.8249 23.0626 50.0248 22.9863 50.1774 22.8337C50.4825 22.5287 50.4825 22.034 50.1774 21.7288Z"
                                                    fill="#414e57" />
                                                <path
                                                    d="M20.2593 46.4008C20.1141 46.2554 19.9125 46.1719 19.707 46.1719C19.5016 46.1719 19.3 46.2555 19.1547 46.4008C19.0094 46.5461 18.9258 46.7477 18.9258 46.9531C18.9258 47.1586 19.0093 47.3602 19.1547 47.5055C19.3001 47.6508 19.5016 47.7344 19.707 47.7344C19.9125 47.7344 20.1141 47.6508 20.2593 47.5055C20.4046 47.3602 20.4883 47.1586 20.4883 46.9531C20.4883 46.7477 20.4047 46.5461 20.2593 46.4008Z"
                                                    fill="#414e57" />
                                                <path
                                                    d="M54.9973 34.8982C54.9752 31.2386 53.9524 27.6184 52.0317 24.5065C51.8052 24.1393 51.3238 24.0253 50.9566 24.252C50.5894 24.4786 50.4755 24.9599 50.702 25.3271C52.0945 27.5834 52.9512 30.0347 53.2916 32.5243C52.997 32.1788 52.6552 31.7909 52.2684 31.372C50.785 29.7656 48.4005 27.4532 45.4647 25.5604C45.1936 25.3856 44.8552 25.4 44.6039 25.5696L43.1139 26.4299C41.7634 25.1499 40.1406 24.2121 38.364 23.6852V21.9129C38.364 21.4814 38.0141 21.1316 37.5827 21.1316H32.4172C31.9858 21.1316 31.6359 21.4814 31.6359 21.9129V23.6852C29.8593 24.212 28.2366 25.1498 26.886 26.4299L25.4788 25.6174C25.2237 25.3892 24.8388 25.3479 24.5366 25.5419C21.5888 27.4337 19.2089 29.7383 17.7315 31.3385C17.3441 31.7581 17.0035 32.1452 16.7109 32.4893C17.2448 28.6068 19.0252 24.8991 21.9627 21.9617C28.0354 15.889 37.3733 14.7928 44.6706 19.2961C45.0377 19.5226 45.5191 19.4087 45.7458 19.0415C45.9724 18.6743 45.8584 18.193 45.4912 17.9663C41.7249 15.6422 37.2141 14.6313 32.7907 15.1205C30.5803 15.3648 28.4446 15.9689 26.443 16.9161C24.3718 17.8962 22.4927 19.222 20.858 20.8567C17.781 23.9337 15.8268 27.8301 15.2064 32.1248C15.074 33.0413 15.007 33.9661 15.0037 34.8906C15.0001 34.927 15 34.9616 15 34.9988C15 35.0414 15.0001 35.0796 15.0047 35.1195C15.0291 38.3063 15.8087 41.4812 17.2852 44.2934C17.4249 44.5595 17.6966 44.7116 17.9776 44.7116C18.0999 44.7116 18.2241 44.6827 18.3401 44.6219C18.7221 44.4213 18.8691 43.949 18.6686 43.567C17.6452 41.618 16.998 39.5584 16.7116 37.477C17.0055 37.8216 17.3463 38.2084 17.7316 38.6257C19.215 40.2322 21.5995 42.5445 24.5353 44.4374C24.6663 44.5218 24.813 44.5621 24.9579 44.562C25.1048 44.562 25.2492 44.5194 25.3745 44.4406L26.8861 43.5678C28.2366 44.8479 29.8594 45.7856 31.636 46.3125V48.0848C31.636 48.5163 31.9859 48.866 32.4173 48.866H37.5828C38.0142 48.866 38.3641 48.5163 38.3641 48.0848V46.3125C40.1407 45.7856 41.7634 44.8479 43.114 43.5678L44.5187 44.3788C44.6638 44.5098 44.8514 44.5799 45.0422 44.5799C45.1866 44.5799 45.3328 44.5398 45.4634 44.456C48.4113 42.5642 50.7912 40.2596 52.2685 38.6593C52.6559 38.2397 52.9965 37.8526 53.2891 37.5085C52.7549 41.382 50.9807 45.0925 48.0372 48.0359C42.2243 53.8488 33.1612 55.1066 25.9976 51.0945C25.6213 50.8839 25.1452 51.018 24.9342 51.3945C24.7234 51.7709 24.8577 52.247 25.2341 52.4578C28.209 54.1239 31.6112 54.9964 35.0288 54.9964C35.892 54.9964 36.7563 54.9407 37.6149 54.8281C42.0122 54.2513 45.9983 52.2847 49.1422 49.1409C50.777 47.506 52.1028 45.6269 53.0829 43.5556C54.0301 41.5538 54.6341 39.4181 54.8784 37.2076C54.9565 36.5011 54.9959 35.7924 54.9982 35.0849C55 35.0564 55 35.0284 55 34.9988C55 34.9634 54.9999 34.931 54.9973 34.8982ZM16.7149 34.9893C17.4036 34.033 19.4798 31.4644 22.4433 29.0134L21.6993 30.302C21.5957 30.4814 21.5676 30.6946 21.6213 30.8948C21.6749 31.0949 21.8058 31.2656 21.9852 31.3692L23.5205 32.2556C23.307 33.1516 23.199 34.0716 23.199 34.9988C23.199 35.926 23.307 36.846 23.5205 37.7421L21.9852 38.6285C21.8058 38.7321 21.6748 38.9027 21.6213 39.1029C21.5676 39.3031 21.5957 39.5163 21.6993 39.6957L22.4101 40.9269C19.5066 38.5061 17.4269 35.9595 16.7149 34.9893ZM44.7553 42.7113L43.3766 41.9152C43.0644 41.7349 42.6688 41.792 42.42 42.0534C41.0534 43.4903 39.3176 44.4932 37.4003 44.9538C37.0491 45.0381 36.8016 45.3523 36.8016 45.7134V47.3035H33.1984V45.7134C33.1984 45.3523 32.9509 45.0381 32.5997 44.9538C30.6824 44.4932 28.9466 43.4904 27.58 42.0534C27.3312 41.792 26.9358 41.7348 26.6233 41.9152L25.2446 42.7113L23.443 39.5909L24.8198 38.7961C25.1323 38.6157 25.2805 38.2448 25.1786 37.8987C24.9018 36.9596 24.7615 35.984 24.7615 34.9988C24.7615 34.0137 24.9018 33.038 25.1786 32.099C25.2806 31.7529 25.1323 31.382 24.8198 31.2016L23.443 30.4067L25.2446 27.2864L26.6233 28.0824C26.9358 28.2629 27.3313 28.2058 27.58 27.9442C28.9466 26.5074 30.6824 25.5045 32.5997 25.0439C32.9509 24.9595 33.1984 24.6454 33.1984 24.2842V22.6941H36.8015V24.2842C36.8015 24.6454 37.0491 24.9595 37.4002 25.0439C39.3175 25.5045 41.0533 26.5073 42.4199 27.9442C42.6688 28.2057 43.0641 28.2629 43.3766 28.0824L44.7553 27.2864L46.5569 30.4067L45.1801 31.2016C44.8676 31.382 44.7194 31.7529 44.8213 32.099C45.0981 33.0381 45.2384 34.0137 45.2384 34.9988C45.2384 35.984 45.0981 36.9597 44.8213 37.8987C44.7193 38.2448 44.8676 38.6157 45.1801 38.7961L46.5569 39.5909L44.7553 42.7113ZM47.5565 40.9847L48.3007 39.6956C48.4043 39.5162 48.4324 39.303 48.3787 39.1028C48.3251 38.9027 48.1942 38.732 48.0148 38.6284L46.4795 37.742C46.693 36.8459 46.801 35.9259 46.801 34.9988C46.801 34.0716 46.693 33.1516 46.4795 32.2555L48.0148 31.3691C48.1942 31.2655 48.3252 31.0949 48.3787 30.8947C48.4324 30.6945 48.4043 30.4813 48.3007 30.3019L47.5899 29.0708C50.4934 31.4915 52.5731 34.0381 53.2852 35.0083C52.5964 35.9647 50.5202 38.5335 47.5565 40.9847Z"
                                                    fill="#414e57" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_9088_8924">
                                                    <rect width="40" height="40" fill="white"
                                                        transform="translate(15 15)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>

                                    <div class="content">
                                        <h2 class="heading text-20 fw-700">{{ $about->mission_title }}</h2>
                                        <p class="text text-16">
                                            {!! $about->mission_description !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6 col-xl-6" data-aos="fade-up" data-aos-delay="100">
                                <div class="card-icon-text card-icon-text-horizontal">
                                    <div class="svg-wrapper">
                                        <svg viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect width="70" height="70" rx="10" fill="white" />
                                            <g clip-path="url(#clip0_9088_8914)">
                                                <path
                                                    d="M39.4445 26.2037C39.5971 26.3562 39.797 26.4325 39.9969 26.4325C40.1969 26.4325 40.3969 26.3562 40.5494 26.2037C40.8544 25.8986 40.8544 25.4039 40.5494 25.0987L40.5388 25.0882C40.2337 24.7831 39.739 24.7831 39.4339 25.0882C39.1288 25.3933 39.1288 25.8879 39.4339 26.1931L39.4445 26.2037Z"
                                                    fill="#20282D" />
                                                <path
                                                    d="M52.0481 33.5938L54.7712 30.8707C54.9946 30.6473 55.0614 30.3112 54.9405 30.0193C54.8195 29.7273 54.5347 29.537 54.2187 29.537H48.5741C47.8363 26.5167 46.2877 23.7646 44.0741 21.5509C40.8574 18.3341 36.5805 16.5625 32.0313 16.5625C27.482 16.5625 23.2051 18.3341 19.9884 21.5509C16.7716 24.7677 15 29.0445 15 33.5938C15 38.143 16.7716 42.4199 19.9884 45.6366C20.9449 46.5932 21.9958 47.4209 23.1191 48.1132L20.7655 52.2714C20.6286 52.5133 20.6305 52.8097 20.7705 53.0497C20.9104 53.2898 21.1673 53.4375 21.4453 53.4375H25.4688C25.7502 53.4375 26.01 53.2861 26.1487 53.0411L27.8129 50.1009C29.175 50.4464 30.5894 50.625 32.0313 50.625C33.4731 50.625 34.8875 50.4464 36.2496 50.1009L37.9138 53.0411C38.0525 53.2861 38.3123 53.4375 38.5938 53.4375H42.6172C42.8952 53.4375 43.1521 53.2898 43.2921 53.0498C43.4321 52.8097 43.434 52.5133 43.2971 52.2715L40.9434 48.1133C42.0668 47.4209 43.1177 46.5933 44.0742 45.6367C46.287 43.4239 47.8363 40.6706 48.5741 37.6505H54.2188C54.5347 37.6505 54.8196 37.4602 54.9406 37.1683C55.0615 36.8764 54.9946 36.5403 54.7713 36.3169L52.0481 33.5938ZM50.6196 32.8125H45.1673L46.8803 31.0995H52.3327L50.6196 32.8125ZM25.0132 51.875H22.7852L24.4857 48.8709C25.0693 49.1598 25.6684 49.4153 26.2814 49.6345L25.0132 51.875ZM41.2773 51.875H39.0493L37.7811 49.6345C38.3941 49.4153 38.9932 49.1598 39.5768 48.8709L41.2773 51.875ZM42.9693 44.5318C41.9373 45.5638 40.7846 46.4312 39.5438 47.1226C39.5285 47.13 39.5131 47.137 39.498 47.1455C39.4885 47.1509 39.4799 47.1571 39.4708 47.1628C38.519 47.6864 37.516 48.1068 36.4753 48.4173C36.4344 48.4254 36.3939 48.4374 36.354 48.4524C34.967 48.8538 33.5152 49.0625 32.0313 49.0625C30.5473 49.0625 29.0955 48.8538 27.7085 48.4525C27.6685 48.4375 27.628 48.4255 27.587 48.4173C26.5464 48.1069 25.5434 47.6865 24.5917 47.1629C24.5826 47.1572 24.574 47.151 24.5645 47.1456C24.5495 47.1371 24.5341 47.1301 24.5188 47.1227C23.278 46.4313 22.1253 45.5639 21.0933 44.5318C18.1716 41.6102 16.5625 37.7256 16.5625 33.5938C16.5625 29.4619 18.1716 25.5773 21.0932 22.6557C24.0148 19.7341 27.8994 18.125 32.0313 18.125C36.1631 18.125 40.0477 19.7341 42.9693 22.6557C44.8891 24.5755 46.2583 26.9404 46.9613 29.537H46.5568C46.3496 29.537 46.1509 29.6194 46.0044 29.7659L43.9309 31.8394C43.7216 30.419 43.2624 29.0379 42.569 27.7819C42.3605 27.4041 41.8852 27.2671 41.5074 27.4755C41.1297 27.6841 40.9926 28.1594 41.2011 28.5371C41.9427 29.8804 42.357 31.3409 42.4631 32.8126H39.0184C38.8445 31.2301 38.1452 29.7641 37.0031 28.622C35.6751 27.2939 33.9094 26.5625 32.0313 26.5625C30.1531 26.5625 28.3874 27.2939 27.0595 28.6219C25.7314 29.95 25 31.7156 25 33.5938C25 35.4719 25.7314 37.2376 27.0594 38.5655C28.3874 39.8936 30.1531 40.625 32.0313 40.625C33.9094 40.625 35.6751 39.8936 37.003 38.5656C38.1451 37.4236 38.8444 35.9576 39.0183 34.375H42.4596C42.2733 36.8172 41.2427 39.1872 39.4338 40.9963C37.4565 42.9736 34.8275 44.0625 32.0313 44.0625C29.235 44.0625 26.606 42.9736 24.6288 40.9963C22.6514 39.019 21.5625 36.3901 21.5625 33.5938C21.5625 30.7974 22.6514 28.1685 24.6288 26.1912C27.9086 22.9114 33.032 22.1847 37.088 24.424C37.4656 24.6324 37.9409 24.4954 38.1495 24.1177C38.358 23.7399 38.2209 23.2647 37.8432 23.0561C35.6053 21.8205 32.9702 21.3281 30.4236 21.6698C27.792 22.0228 25.406 23.2042 23.5239 25.0864C21.2515 27.3588 20 30.3801 20 33.5938C20 36.8074 21.2515 39.8288 23.5238 42.1011C25.7963 44.3735 28.8176 45.625 32.0313 45.625C35.2449 45.625 38.2663 44.3735 40.5386 42.1012C42.3851 40.2548 43.5565 37.9234 43.9336 35.351L46.0043 37.4217C46.1508 37.5682 46.3495 37.6505 46.5567 37.6505H46.9611C46.258 40.247 44.8883 42.6128 42.9693 44.5318ZM34.5828 32.1206C34.3671 31.7469 33.8893 31.6189 33.5156 31.8347L31.6406 32.9172C31.3989 33.0567 31.25 33.3146 31.25 33.5938C31.25 33.8729 31.3989 34.1308 31.6406 34.2703L33.5156 35.3528C33.6387 35.4238 33.773 35.4576 33.9055 35.4576C34.1755 35.4576 34.4381 35.3175 34.5828 35.0669C34.7096 34.8473 34.7169 34.5921 34.6262 34.375H37.4443C37.2788 35.5393 36.7446 36.6144 35.8982 37.4607C34.8653 38.4937 33.492 39.0625 32.0313 39.0625C30.5705 39.0625 29.1972 38.4937 28.1642 37.4607C27.1313 36.4278 26.5625 35.0545 26.5625 33.5938C26.5625 32.133 27.1313 30.7597 28.1643 29.7267C29.1972 28.6938 30.5705 28.125 32.0313 28.125C33.492 28.125 34.8653 28.6938 35.8983 29.7268C36.7446 30.5731 37.2788 31.6482 37.4444 32.8125H34.6263C34.7169 32.5953 34.7096 32.3402 34.5828 32.1206ZM46.8803 36.088L45.1673 34.375H50.6196L52.3327 36.088H46.8803Z"
                                                    fill="#20282D" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_9088_8914">
                                                    <rect width="40" height="40" fill="white"
                                                        transform="translate(15 15)" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>
                                    <div class="content">
                                        <h2 class="heading text-20 fw-700">{{ $about->vision_title }}</h2>
                                        <p class="text text-16">
                                            {!! $about->vision_description !!}
                                        </p>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
                <div class="choose-bottom"></div>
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

                {{-- Section Header --}}
                <div class="about_page_approch_header text-center">
                    <div class="about_page_approch_eyebrow">
                        {{ $about->approach_eyebrow ?? 'OUR APPROACH' }}
                    </div>

                    <h2 class="about_page_approch_heading">
                        {{ $about->approach_heading ?? 'Guided by Values. Driven by Purpose.' }}
                    </h2>

                    <span class="about_page_approch_divider"></span>
                </div>

                {{-- 5 Approach Cards Row --}}
                <div class="row g-3 g-xl-4 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 about_page_approch_grid">
                    @foreach ($approachItems as $item)
                        @php
                            $icon = is_array($item) ? ($item['icon'] ?? 'balance') : ($item->icon ?? 'balance');
                            $title = is_array($item) ? ($item['title'] ?? '') : ($item->title ?? '');
                            $description = is_array($item) ? ($item['description'] ?? '') : ($item->description ?? '');
                        @endphp
                        <div class="col about_page_approch_col">
                            <div class="about_page_approch_card h-100 text-center">
                                <div class="about_page_approch_icon_circle mx-auto">
                                    @if ($icon === 'balance')
                                        {{-- Balance Scales SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M12 3v18"></path>
                                            <path d="M5 7h14"></path>
                                            <path d="M7 7l-3 7h6l-3-7z"></path>
                                            <path d="M17 7l-3 7h6l-3-7z"></path>
                                            <path d="M8 21h8"></path>
                                        </svg>
                                    @elseif ($icon === 'award')
                                        {{-- Medal / Quality Badge SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <circle cx="12" cy="9" r="4.5"></circle>
                                            <path d="M9.5 13.2L8 20l4-2 4 2-1.5-6.8"></path>
                                        </svg>
                                    @elseif ($icon === 'bulb')
                                        {{-- Lightbulb / Innovation SVG --}}
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="about_page_approch_icon">
                                            <path d="M9 18h6"></path>
                                            <path d="M10 21h4"></path>
                                            <path d="M12 3a6 6 0 0 0-4 10.5c.8.7 1.5 1.7 1.8 2.5h4.4c.3-.8 1-1.8 1.8-2.5A6 6 0 0 0 12 3z"></path>
                                        </svg>
                                    @elseif ($icon === 'handshake')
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

                                <h3 class="about_page_approch_title">{{ $title }}</h3>

                                <p class="about_page_approch_desc mb-0">{{ $description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>
    <!-- ======Approch End====== -->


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

<section id="about_page_what_we_do" class="product-section section_top_bottom">
    <div class="container">
        <div class="row">

            <div class="col-12 col-lg-6 product-intro">
                <div class="product-eyebrow">
                    <span class="product-eyebrow-line" aria-hidden="true"></span>
                    <span>What We Do</span>
                </div>

                <h2 class="product-heading">
                    <span class="d-block">Streamlined Solutions.</span>
                    <span class="d-block product-heading-italic">Zero Compromise.</span>
                </h2>

                <div class="product-divider" aria-hidden="true"></div>

                <p class="product-description about_page_product_description">
                    We provide end-to-end apparel sourcing and production solutions for global fashion and clothing brands, ensuring a smooth, reliable, and efficient process from initial concept to final delivery.
                    Our work begins with understanding each client's vision, product requirements, target market, and quality expectations. From design development, fabric and material sourcing, sampling, costing, production planning, quality control, and shipment coordination, we manage every stage with precision and care.
                    We are committed to delivering streamlined solutions without compromising on quality, compliance, timelines, or service. By working closely with trusted manufacturers, suppliers, and business partners, we help brands bring their collections to life while maintaining international standards and commercial efficiency.
                    Our goal is to simplify the supply chain for our clients, reduce complexity, and ensure that every product reaches the consumer with the right quality, value, and consistency.
                    From concept to consumer, we stand as a dependable partner for global apparel brands — delivering smart solutions with zero compromise.
                </p>
            </div>

            <div class="col-12 col-lg-6">
                <div class="row g-3 product-collage">
                    <div class="col-12 col-sm-6 col-md-6">
                            <a href="{{ $leftTop->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $leftTop->image }}" alt="{{ $leftTop->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"> <span class="numbering">01</span> <br> {{ $leftTop->title }}</h3>
                                    @if(!empty($leftTop->subtitle))
                                        <p class="product-card-subtitle">{{ $leftTop->subtitle }}</p>
                                    @endif
                                </div>
                            </a>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6">
                        <a href="{{ $rightTop->url ?? '#' }}" class="product-card product-card-compact">
                            <img src="{{ $rightTop->image }}" alt="{{ $rightTop->title }}" class="product-card-img">
                            <div class="product-card-scrim"></div>
                            <div class="product-card-content">
                                <h3 class="product-card-title"><span class="numbering">02</span><br>{{ $rightTop->title }}</h3>
                                @if(!empty($rightTop->subtitle))
                                    <p class="product-card-subtitle">{{ $rightTop->subtitle }}</p>
                                @endif
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 col-md-6">
                            <a href="{{ $leftTop->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $leftTop->image }}" alt="{{ $leftTop->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"><span class="numbering">03</span><br>{{ $leftTop->title }}</h3>
                                    @if(!empty($leftTop->subtitle))
                                        <p class="product-card-subtitle">{{ $leftTop->subtitle }}</p>
                                    @endif
                                </div>
                            </a>
                    </div>
                    <div class="col-12 col-sm-12 col-md-6">
                            <a href="{{ $rightBottom->url ?? '#' }}" class="product-card product-card-compact">
                                <img src="{{ $rightBottom->image }}" alt="{{ $rightBottom->title }}" class="product-card-img">
                                <div class="product-card-scrim"></div>
                                <div class="product-card-content">
                                    <h3 class="product-card-title"><span class="numbering">04</span> <br> {{ $rightBottom->title }}</h3>
                                    @if(!empty($rightBottom->subtitle))
                                        <p class="product-card-subtitle">{{ $rightBottom->subtitle }}</p>
                                    @endif
                                </div>
                            </a>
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



<!-- ========== Count Down Start ============ -->
@php
    $countdownItems = $about->countdown_items ?? [
        [
            'icon'   => 'globe',
            'number' => '6',
            'label'  => 'Global Offices',
        ],
        [
            'icon'   => 'partners',
            'number' => '163+',
            'label'  => 'Global Partners',
        ],
        [
            'icon'   => 'garment',
            'number' => '36M+',
            'label'  => 'Garments Delivered',
        ],
        [
            'icon'   => 'handshake',
            'number' => '220+',
            'label'  => 'Clients Served',
        ],
        [
            'icon'   => 'continents',
            'number' => '4',
            'label'  => 'Continents Reached',
        ],
    ];
@endphp

<section class="about_page_countdown_section">
    <div class="container about_page_countdown_container">
        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-lg-5 justify-content-center about_page_countdown_row">
            @foreach ($countdownItems as $item)
                @php
                    $icon   = is_array($item) ? ($item['icon'] ?? 'globe') : ($item->icon ?? 'globe');
                    $number = is_array($item) ? ($item['number'] ?? '0') : ($item->number ?? '0');
                    $label  = is_array($item) ? ($item['label'] ?? '') : ($item->label ?? '');

                    // Parse numeric target, prefix, and suffix (e.g. "36M+" => prefix "", target 36, suffix "M+")
                    preg_match('/^([^\d.]*)([\d,]+(?:\.\d+)?)(.*)$/', trim((string) $number), $matches);
                    $prefix = $matches[1] ?? '';
                    $rawNum = isset($matches[2]) ? str_replace(',', '', $matches[2]) : '0';
                    $suffix = $matches[3] ?? '';
                @endphp

                <div class="col about_page_countdown_col">
                    <div class="about_page_countdown_item text-center">
                        <div class="about_page_countdown_icon_wrap mx-auto">
                            @if ($icon === 'globe')
                                {{-- Globe with latitude/longitude --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <circle cx="12" cy="12" r="9"></circle>
                                    <ellipse cx="12" cy="12" rx="4" ry="9"></ellipse>
                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                </svg>
                            @elseif ($icon === 'partners')
                                {{-- Two people / Global Partners --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <circle cx="9" cy="8" r="3"></circle>
                                    <path d="M3.5 18.5a5.5 5.5 0 0 1 11 0"></path>
                                    <circle cx="16.5" cy="9.5" r="2.3"></circle>
                                    <path d="M15 18.5a4.5 4.5 0 0 1 6 0"></path>
                                </svg>
                            @elseif ($icon === 'garment')
                                {{-- T-Shirt / Garments Delivered --}}
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="about_page_countdown_icon">
                                    <path d="M8.5 4.5L12 7l3.5-2.5L20 7l-2.2 4.2-2.3-1.2V19.5h-7V10l-2.3 1.2L4 7l4.5-2.5z"></path>
                                </svg>
                            @elseif ($icon === 'handshake')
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
                             data-target="{{ $rawNum }}"
                             data-prefix="{{ $prefix }}"
                             data-suffix="{{ $suffix }}">
                            {{ $number }}
                        </div>

                        <div class="about_page_countdown_label">
                            {{ $label }}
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
                    {{ $about->vision_eyebrow ?? 'YOUR FASHION VISION' }}
                </div>

                <h2 class="fashion_vision_heading">
                    <span class="fashion_vision_heading_line1">
                        {{ $about->vision_heading_primary ?? 'Bring your fashion vision to life with' }}
                    </span>
                    <span class="fashion_vision_heading_line2">
                        {{ $about->vision_heading_accent ?? 'DSL’s creative energy and sourcing excellence.' }}
                    </span>
                </h2>

                <div class="fashion_vision_action">
                    <a href="{{ $about->vision_cta_url ?? '#contact' }}"
                       class="btn fashion_vision_btn">
                        {{ $about->vision_cta_text ?? 'CONNECT WITH US' }}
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
