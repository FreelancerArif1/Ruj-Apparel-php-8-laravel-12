<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="" class="logo">
                <img style="width: 60px;height: 60px;border-radius: 50%;background: #fff;"
                    src="{{ Helper::getSettings('site_logo') ? asset(Helper::getSettings('site_logo')) : 'assets/img/Logo.png' }}"
                    alt="navbar brand " class="navbar-brand logo-boundary">
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                    <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                    <i class="gg-menu-left"></i>
                </button>
            </div>
            <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
            </button>
        </div>
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                @if (Helper::hasRight('dashboard.view'))
                    <li class="nav-item {{ Route::is('admin.index') ? 'active' : '' }}">
                        <a href="{{ route('admin.index') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <p class="ms-4"><span class="sub-item">{{ trans('Dashboard') }}</span></p>
                        </a>
                    </li>
                @endif
                @if (Helper::hasRight('setting.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#users"
                            aria-expanded="@if (Route::is('admin.setting.general') ||
                                    Route::is('admin.setting.static.content') ||
                                    Route::is('admin.setting.legal.content') ||
                                    Route::is('admin.contact') ||
                                    Route::is('admin.resource')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Settings') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('admin.setting.general') ||
                                Route::is('admin.setting.static.content') ||
                                Route::is('admin.setting.legal.content') ||
                                Route::is('admin.contact') ||
                                Route::is('admin.resource')) show @endif" id="users">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('setting.general'))
                                    <li class="{{ Route::is('admin.setting.general') ? 'active' : '' }}">
                                        <a href="{{ route('admin.setting.general') }}">
                                            <span class="sub-item">{{ trans('General Setting') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('setting.static-content'))
                                    <li class="{{ Route::is('admin.setting.static.content') ? 'active' : '' }}">
                                        <a href="{{ route('admin.setting.static.content') }}">
                                            <span class="sub-item">{{ trans('Static Content') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('setting.legal-content'))
                                    <li class="{{ Route::is('admin.setting.legal.content') ? 'active' : '' }}">
                                        <a href="{{ route('admin.setting.legal.content') }}">
                                            <span class="sub-item">{{ trans('Legal Content') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('contact.view'))
                                    <li class="{{ Route::is('admin.contact') ? 'active' : '' }}">
                                        <a href="{{ route('admin.contact') }}">
                                            <span class="sub-item">{{ trans('Contact Management') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif

                @if (Helper::hasRight('setting.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#roleview"
                            aria-expanded="@if (Route::is('admin.role') ||
                                    Route::is('admin.role.create') ||
                                    Route::is('admin.role.edit') ||
                                    Route::is('admin.role.right') ||
                                    Route::is('admin.user')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Administration') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('admin.role') ||
                                Route::is('admin.role.create') ||
                                Route::is('admin.role.edit') ||
                                Route::is('admin.role.right') ||
                                Route::is('admin.user')) show @endif" id="roleview">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('admin.role') ? 'active' : '' }}">
                                        <a href="{{ route('admin.role') }}">
                                            <span class="sub-item">{{ trans('Role Management') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('right.view'))
                                    <li class="{{ Route::is('admin.role.right') ? 'active' : '' }}">
                                        <a href="{{ route('admin.role.right') }}">
                                            <span class="sub-item">{{ trans('Right Management') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('user.view'))
                                    <li class="{{ Route::is('admin.user') ? 'active' : '' }}">
                                        <a href="{{ route('admin.user') }}">
                                            <span class="sub-item">{{ trans('User Management') }}</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif


                @if (Helper::hasRight('company.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#Companies"
                            aria-expanded="@if (Route::is('slider.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Companies') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('slider.index')) show @endif" id="Companies">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('slider.index') ? 'active' : '' }}">
                                        <a href="{{ route('slider.index') }}">
                                            <span class="sub-item">{{ trans('Sliders') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('right.view'))
                                    <li class="{{ Route::is('portfolio.index') ? 'active' : '' }}">
                                        <a href="{{ route('portfolio.index') }}">
                                            <span class="sub-item">{{ trans('Portfolios') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('right.view'))
                                    <li class="{{ Route::is('project.index') ? 'active' : '' }}">
                                        <a href="{{ route('project.index') }}">
                                            <span class="sub-item">{{ trans('Projects') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('company.view'))
                                    <li class="{{ Route::is('company.index') ? 'active' : '' }}">
                                        <a href="{{ route('company.index') }}">
                                            <span class="sub-item">{{ trans('Company list') }}</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif

                <!-- About End -->
                @if (Helper::hasRight('aboutcount.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#aboutus"
                            aria-expanded="@if (Route::is('slider.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('About Us') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        Route::is('about.index') || 
                        Route::is('partner.index') || 
                        Route::is('approach.index') ||
                        Route::is('whatwedo.index') ||
                        Route::is('storygallery.index') ||
                        Route::is('aboutcount.index') ||
                        Route::is('worldclasspartners.index')
                        
                        ) show @endif" id="aboutus">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('about.index') ? 'active' : '' }}">
                                        <a href="{{ route('about.index') }}">
                                            <span class="sub-item">1 {{ trans('About Us') }}</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Helper::hasRight('user.view'))
                                    <li class="{{ Route::is('storygallery.index') ? 'active' : '' }}">
                                        <a href="{{ route('storygallery.index') }}">
                                            <span class="sub-item">2 {{ trans('About Page Gallery') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('user.view'))
                                    <li class="{{ Route::is('approach.index') ? 'active' : '' }}">
                                        <a href="{{ route('approach.index') }}">
                                            <span class="sub-item">3 {{ trans('About Page Approach') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('whatwedo.view'))
                                    <li class="{{ Route::is('whatwedo.index') ? 'active' : '' }}">
                                        <a href="{{ route('whatwedo.index') }}">
                                            <span class="sub-item">4 {{ trans('About Page What we do') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('aboutcount.view'))
                                    <li class="{{ Route::is('aboutcount.index') ? 'active' : '' }}">
                                        <a href="{{ route('aboutcount.index') }}">
                                            <span class="sub-item"> 5 {{ trans('About Page Counting') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('worldclasspartners.view'))
                                    <li class="{{ Route::is('worldclasspartners.index') ? 'active' : '' }}">
                                        <a href="{{ route('worldclasspartners.index') }}">
                                            <span class="sub-item"> 6 {{ trans('World Class Partners') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif
                <!-- About End -->

                <!-- homepage start -->
                @if (Helper::hasRight('homepageslider.view'))
                    
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#homepage">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Home Page') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (

                        Route::is('slider.index') || 
                        Route::is('statistics.index') || 
                        Route::is('textslider.index') 

                        ) show @endif" id="homepage">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('homepageslider.view'))
                                    <li class="{{ Route::is('slider.index') ? 'active' : '' }}">
                                        <a href="{{ route('slider.index') }}">
                                            <span class="sub-item">1 {{ trans('Home page Slider') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('statistics.view'))
                                    <li class="{{ Route::is('statistics.index') ? 'active' : '' }}">
                                        <a href="{{ route('statistics.index') }}">
                                            <span class="sub-item">2 {{ trans('Slider Statistics') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('textslider.view'))
                                    <li class="{{ Route::is('textslider.index') ? 'active' : '' }}">
                                        <a href="{{ route('textslider.index') }}">
                                            <span class="sub-item">3 {{ trans('Homepage Text Slider') }}</span>
                                        </a>
                                    </li>
                                @endif


                            </ul>
                        </div>
                    </li>
                @endif
                <!-- homepage end -->


                @if (Helper::hasRight('setting.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#blogs"
                            aria-expanded="@if (Route::is('blog.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Blogs') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('blog.index') || Route::is('blogcategory.index')) show @endif" id="blogs">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('blog.index') ? 'active' : '' }}">
                                        <a href="{{ route('blog.index') }}">
                                            <span class="sub-item">{{ trans('Blogs') }}</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Helper::hasRight('blogcategory.view'))
                                    <li class="{{ Route::is('blogcategory.index') ? 'active' : '' }}">
                                        <a href="{{ route('blogcategory.index') }}">
                                        <span class="sub-item">{{ trans('Blog Category') }}</span>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </div>
                    </li>
                @endif



                


                @if (Helper::hasRight('sustainability.view'))
                    <li class="nav-item {{ Route::is('sustainability.index') ? 'active' : '' }}">
                        <a href="{{ route('sustainability.index') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <p class="ms-4"><span class="sub-item">{{ trans('Sustainability') }}</span></p>
                        </a>
                    </li>
                @endif


                @if (Helper::hasRight('career.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#career"
                            aria-expanded="@if (Route::is('slider.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Career') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('careerpage.index') || Route::is('careerpage.index')) show @endif" id="career">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('careerpage.index') ? 'active' : '' }}">
                                        <a href="{{ route('careerpage.index') }}">
                                            <span class="sub-item">{{ trans('Career Page') }}</span>
                                        </a>
                                    </li>
                                @endif

                                {{-- @if (Helper::hasRight('user.view'))
                                    <li class="{{ Route::is('partner.index') ? 'active' : '' }}">
                                        <a href="{{ route('partner.index') }}">
                                            <span class="sub-item">{{ trans('Partners') }}</span>
                                        </a>
                                    </li>
                                @endif --}}

                            </ul>
                        </div>
                    </li>
                @endif



                @if (Helper::hasRight('setting.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#gallery"
                            aria-expanded="@if (Route::is('gallery.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Gallery') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        Route::is('gallery.index') || 
                        Route::is('gallerycategory.index') ||
                        Route::is('gallerytext.index') 
                        
                        ) show @endif" id="gallery">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('gallery.view'))
                                    <li class="{{ Route::is('gallery.index') ? 'active' : '' }}">
                                        <a href="{{ route('gallery.index') }}">
                                            <span class="sub-item">{{ trans('All Images') }}</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Helper::hasRight('gallerycategory.view'))
                                    <li class="{{ Route::is('gallerycategory.index') ? 'active' : '' }}">
                                        <a href="{{ route('gallerycategory.index') }}">
                                            <span class="sub-item">{{ trans('Category') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('gallerytext.view'))
                                    <li class="{{ Route::is('gallerytext.index') ? 'active' : '' }}">
                                        <a href="{{ route('gallerytext.index') }}">
                                            <span class="sub-item">{{ trans('Gallery Text') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif



                @if (Helper::hasRight('service.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#service"
                            aria-expanded="@if (Route::is('service.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Services') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (Route::is('service.index') || Route::is('servicecategory.index') || Route::is('servietitles.index')) show @endif" id="service">
                            <ul class="nav nav-collapse">
                                @if (Helper::hasRight('role.view'))
                                    <li class="{{ Route::is('service.index') ? 'active' : '' }}">
                                        <a href="{{ route('service.index') }}">
                                            <span class="sub-item">{{ trans('Service') }}</span>
                                        </a>
                                    </li>
                                @endif

                                @if (Helper::hasRight('servicecategory.view'))
                                    <li class="{{ Route::is('servicecategory.index') ? 'active' : '' }}">
                                        <a href="{{ route('servicecategory.index') }}">
                                            <span class="sub-item">{{ trans('Service Category') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('servietitle.view'))
                                    <li class="{{ Route::is('servietitles.index') ? 'active' : '' }}">
                                        <a href="{{ route('servietitles.index') }}">
                                            <span class="sub-item">{{ trans('Service Title') }}</span>
                                        </a>
                                    </li>
                                @endif

                                
                            </ul>
                        </div>
                    </li>
                @endif


                <!====================Tracking Start===========================>
                @if (Helper::hasRight('orderservice.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#tracking"
                            aria-expanded="@if (Route::is('service.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Live Tracking') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('trackingtitle.index') ||
                        Route::is('ordertracking.index') ||
                        Route::is('orderservice.index') ||
                        Route::is('trackingimage.index')
                        
                        ) show @endif" id="tracking">
                            <ul class="nav nav-collapse">
                                
                                 @if (Helper::hasRight('trackingtitle.view'))
                                    <li class="{{ Route::is('trackingtitle.index') ? 'active' : '' }}">
                                        <a href="{{ route('trackingtitle.index') }}">
                                            <span class="sub-item">{{ trans('Tracking Title') }}</span>
                                        </a>
                                    </li>
                                @endif

                               @if (Helper::hasRight('trackingimage.view'))
                                    <li class="{{ Route::is('trackingimage.index') ? 'active' : '' }}">
                                        <a href="{{ route('trackingimage.index') }}">
                                            <span class="sub-item">{{ trans('Tracking Image') }}</span>
                                        </a>
                                    </li>
                                @endif
                              @if (Helper::hasRight('ordertracking.view'))
                                    <li class="{{ Route::is('ordertracking.index') ? 'active' : '' }}">
                                        <a href="{{ route('ordertracking.index') }}">
                                            <span class="sub-item">{{ trans('Order Tracking') }}</span>
                                        </a>
                                    </li>
                                @endif 
                              @if (Helper::hasRight('orderservice.view'))
                                    <li class="{{ Route::is('orderservice.index') ? 'active' : '' }}">
                                        <a href="{{ route('orderservice.index') }}">
                                            <span class="sub-item">{{ trans('Order Service') }}</span>
                                        </a>
                                    </li>
                                @endif 
                                
                            </ul>
                        </div>
                    </li>
                @endif
                <!====================Tracking End===========================>


                @if (Helper::hasRight('career.view'))
                    <li class="nav-item {{ Route::is('careerapply.index') ? 'active' : '' }}">
                        <a href="{{ route('careerapply.index') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <p class="ms-4"><span class="sub-item">{{ trans('Job Application') }}</span></p>
                        </a>
                    </li>
                @endif
                @if (Helper::hasRight('career.view'))
                    <li class="nav-item {{ Route::is('circular.index') ? 'active' : '' }}">
                        <a href="{{ route('circular.index') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <p class="ms-4"><span class="sub-item">{{ trans('Job Circulars') }}</span></p>
                        </a>
                    </li>
                @endif

                <!====================Strength Start===========================>
                @if (Helper::hasRight('strength.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#strength"
                            aria-expanded="@if (Route::is('service.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Strengths') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('strength.index') ||
                        Route::is('strengthslider.index')
                        
                        ) show @endif" id="strength">
                            <ul class="nav nav-collapse">
                                
                                 @if (Helper::hasRight('strength.view'))
                                    <li class="{{ Route::is('strength.index') ? 'active' : '' }}">
                                        <a href="{{ route('strength.index') }}">
                                            <span class="sub-item">{{ trans('Title and Description') }}</span>
                                        </a>
                                    </li>
                                @endif

                               @if (Helper::hasRight('strengthslider.view'))
                                    <li class="{{ Route::is('strengthslider.index') ? 'active' : '' }}">
                                        <a href="{{ route('strengthslider.index') }}">
                                            <span class="sub-item">{{ trans('Strength Slider') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif
                <!====================Strength End===========================>

                <!====================product Start===========================>
                @if (Helper::hasRight('strength.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#product"
                            aria-expanded="@if (Route::is('service.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Products') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('productcategory.index') ||
                        Route::is('producttext.index') ||
                        Route::is('product.index')
                        
                        ) show @endif" id="product">
                            <ul class="nav nav-collapse">
                                 @if (Helper::hasRight('producttext.view'))
                                    <li class="{{ Route::is('producttext.index') ? 'active' : '' }}">
                                        <a href="{{ route('producttext.index') }}">
                                            <span class="sub-item">{{ trans('Product Text') }}</span>
                                        </a>
                                    </li>
                                @endif
                                 @if (Helper::hasRight('productcategory.view'))
                                    <li class="{{ Route::is('productcategory.index') ? 'active' : '' }}">
                                        <a href="{{ route('productcategory.index') }}">
                                            <span class="sub-item">{{ trans('Product Category') }}</span>
                                        </a>
                                    </li>
                                @endif
                                 @if (Helper::hasRight('product.view'))
                                    <li class="{{ Route::is('product.index') ? 'active' : '' }}">
                                        <a href="{{ route('product.index') }}">
                                            <span class="sub-item">{{ trans('Products') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                @endif
                <!====================product End===========================>

                <!====================sampledevelopment Start===========================>
                @if (Helper::hasRight('sampledevelopment.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#sampledevelopment"
                            aria-expanded="@if (Route::is('sampledevelopment.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Sample Development') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('sampledevelopment.index')
                        
                        ) show @endif" id="sampledevelopment">
                            <ul class="nav nav-collapse">
                                 @if (Helper::hasRight('sampledevelopment.view'))
                                    <li class="{{ Route::is('sampledevelopment.index') ? 'active' : '' }}">
                                        <a href="{{ route('sampledevelopment.index') }}">
                                            <span class="sub-item">{{ trans('Samples') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('sampleimage.view'))
                                    <li class="{{ Route::is('sampleimage.index') ? 'active' : '' }}">
                                        <a href="{{ route('sampleimage.index') }}">
                                            <span class="sub-item">{{ trans('Sample Image ') }}</span>
                                        </a>
                                    </li>
                                @endif
                                 
                                 @if (Helper::hasRight('samplecategory.view'))
                                    <li class="{{ Route::is('samplecategory.index') ? 'active' : '' }}">
                                        <a href="{{ route('samplecategory.index') }}">
                                            <span class="sub-item">{{ trans('Sample Category') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('sampletext.view'))
                                    <li class="{{ Route::is('sampletext.index') ? 'active' : '' }}">
                                        <a href="{{ route('sampletext.index') }}">
                                            <span class="sub-item">{{ trans('Sample Text') }}</span>
                                        </a>
                                    </li>
                                @endif



                            </ul>
                        </div>
                    </li>
                @endif
                <!====================sampledevelopment End===========================>


                <!====================sastainability Start===========================>
                @if (Helper::hasRight('sastainability.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#sastainability"
                            aria-expanded="@if (Route::is('sampledevelopment.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Sastainability') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('sastainability.index')
                        
                        ) show @endif" id="sastainability">
                            <ul class="nav nav-collapse">
                                 @if (Helper::hasRight('sastainability.view'))
                                    <li class="{{ Route::is('sastainability.index') ? 'active' : '' }}">
                                        <a href="{{ route('sastainability.index') }}">
                                            <span class="sub-item">{{ trans('Homepage') }}</span>
                                        </a>
                                    </li>
                                @endif
                                @if (Helper::hasRight('sastainabilitypage.view'))
                                    <li class="{{ Route::is('sastainabilitypage.index') ? 'active' : '' }}">
                                        <a href="{{ route('sastainabilitypage.index') }}">
                                            <span class="sub-item">{{ trans('Sastainability Page') }}</span>
                                        </a>
                                    </li>
                                @endif
                                
                                 @if (Helper::hasRight('sastainabilitypillar.view'))
                                    <li class="{{ Route::is('sastainabilitypillar.index') ? 'active' : '' }}">
                                        <a href="{{ route('sastainabilitypillar.index') }}">
                                            <span class="sub-item">{{ trans('Sastainability Pillar') }}</span>
                                        </a>
                                    </li>
                                @endif



                            </ul>
                        </div>
                    </li>
                @endif
                <!====================sastainability End===========================>


                <!====================sastainability Start===========================>
                @if (Helper::hasRight('partner.view'))
                    <li class="nav-item">
                        <a data-bs-toggle="collapse" href="#Partners"
                            aria-expanded="@if (Route::is('sampledevelopment.index')) true @else false @endif">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Partners') }}</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse @if (
                        
                        Route::is('partner.index')
                        
                        ) show @endif" id="Partners">
                            <ul class="nav nav-collapse">
                                 @if (Helper::hasRight('partnertext.view'))
                                    <li class="{{ Route::is('partnertext.index') ? 'active' : '' }}">
                                        <a href="{{ route('partnertext.index') }}">
                                            <span class="sub-item">{{ trans('Partner Text') }}</span>
                                        </a>
                                    </li>
                                @endif 
                                @if (Helper::hasRight('partner.view'))
                                    <li class="{{ Route::is('partner.index') ? 'active' : '' }}">
                                        <a href="{{ route('partner.index') }}">
                                            <span class="sub-item"> {{ trans('All Partners') }}</span>
                                        </a>
                                    </li>
                                @endif




                            </ul>
                        </div>
                    </li>
                @endif
                <!====================sastainability End===========================>

                <!====================Trusted by Start===========================>
                @if (Helper::hasRight('giants.view'))
                    <li class="nav-item {{ Route::is('giants.index') ? 'active' : '' }}">
                        <a href="{{ route('giants.index') }}">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Trusted By') }}</p>
                        </a>
                    </li>
                @endif
                <!====================Trusted by End===========================>

                <!====================Satisfaction Start===========================>
                @if (Helper::hasRight('satisfaction.view'))
                    <li class="nav-item {{ Route::is('satisfaction.index') ? 'active' : '' }}">
                        <a href="{{ route('satisfaction.index') }}">
                            <i class="fa fa-cog" aria-hidden="true"></i>
                            <p class="ms-4">{{ trans('Satisfaction') }}</p>
                        </a>
                    </li>
                @endif
                <!====================Satisfaction End===========================>



            </ul>
        </div>
    </div>
</div>
