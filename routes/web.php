<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Backend\NewsController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\ContactController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SampleimageController;
use App\Http\Controllers\Backend\PortfolioController;
use App\Http\Controllers\Backend\ProjectController;
use App\Http\Controllers\Backend\AboutController;
use App\Http\Controllers\Backend\PartnerController;
use App\Http\Controllers\Backend\BlogController;
use App\Http\Controllers\Backend\BlogcategoryController;
use App\Http\Controllers\Backend\ServiceController;
use App\Http\Controllers\Backend\ServicecategoryController;
use App\Http\Controllers\Backend\GalleryController;
use App\Http\Controllers\Backend\GallerycategoryController;
use App\Http\Controllers\Backend\SustainabilityController;
use App\Http\Controllers\Backend\CareerpageController;
use App\Http\Controllers\Backend\JobAppliedController;
use App\Http\Controllers\Backend\JobCircularController;
use App\Http\Controllers\Backend\StatisticsController;
use App\Http\Controllers\Backend\TextsliderController;
use App\Http\Controllers\Backend\StorygalleryController;
use App\Http\Controllers\Backend\ApproachController;
use App\Http\Controllers\Backend\WhatwedoController;
use App\Http\Controllers\Backend\AboutcountController;
use App\Http\Controllers\Backend\WorldclasspartnersController;
use App\Http\Controllers\Backend\ServietitleController;
use App\Http\Controllers\Backend\TrackingtitleController;
use App\Http\Controllers\Backend\TrackingimageController;
use App\Http\Controllers\Backend\OrderTrackingController;
use App\Http\Controllers\Backend\OrderServiceController;
use App\Http\Controllers\Backend\StrengthController;
use App\Http\Controllers\Backend\StrengthsliderController;
use App\Http\Controllers\Backend\ProductcategoryController;
use App\Http\Controllers\Backend\SampledevelopmentController;
use App\Http\Controllers\Backend\ProducttextController;
use App\Http\Controllers\Backend\SamplecategoryController;
use App\Http\Controllers\Backend\SampletextController;
use App\Http\Controllers\Backend\GallerytextController;
use App\Http\Controllers\Backend\SastainabilityController;
use App\Http\Controllers\Backend\SastainabilitypageController;
use App\Http\Controllers\Backend\SastainabilitypillarController;
use App\Http\Controllers\Backend\PartnertextController;
use App\Http\Controllers\Backend\GiantsController;
use App\Http\Controllers\Backend\SatisfactionController;












Route::get('/store-cache', function () {
    try {
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        return 'Caches stored successfully.';
    } catch (\Exception $e) {
        return 'Error storing caches: ' . $e->getMessage();
    }
});
Route::get('/clear-cache', function () {
    try {
        Artisan::call('cache:clear');
        return 'Cache cleared successfully.';
    } catch (\Exception $e) {
        return 'Error clearing cache: ' . $e->getMessage();
    }
});
Route::post('login-post', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('signup', [LoginController::class, 'signup'])->name('registration.post');
Route::get('/admin', function () {
    return view('backend.auth.login');
})->name('admin');
Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    Route::get('profile', [LoginController::class, 'adminProfile'])->name('admin.profile');
    Route::post('profile/update', [LoginController::class, 'adminProfileUpdate'])->name('admin.profile.update');
    Route::get('profile/setting', [LoginController::class, 'adminProfileSetting'])->name('admin.profile.setting');
    Route::post('profile/change/password', [LoginController::class, 'adminChangePassword'])->name('admin.change.password');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.index');
    Route::get('dashboard-information/{testament}', [DashboardController::class, 'information'])->name('admin.information');
    Route::group(['prefix' => '/user'], function () {
        Route::get('/', [UserController::class, 'index'])->name('admin.user');
        Route::get('/get/list', [UserController::class, 'getList']);
        Route::post('/store', [UserController::class, 'store'])->name('admin.user.store');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('admin.user.edit');
        Route::any('/update/{id}', [UserController::class, 'update'])->name('admin.user.update');
        Route::get('/delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
        Route::post('/change', [UserController::class, 'changePassword'])->name('admin.user.changepassword');
        Route::post('/change-privilege', [UserController::class, 'changePrivilegePassword'])->name('admin.privilege.user.password');
        Route::post('/admin/user/update-status', [UserController::class, 'updateStatus'])->name('user.updateStatus');
    });
    Route::group(['prefix' => '/role'], function () {
        Route::get('/generate/right/{mdule_name}', [RoleController::class, 'generate'])->name('admin.role.right.generate');
        Route::get('/', [RoleController::class, 'index'])->name('admin.role');
        Route::get('/get/role/list', [RoleController::class, 'getRoleList']);
        Route::get('/create', [RoleController::class, 'create'])->name('admin.role.create');
        Route::post('/store', [RoleController::class, 'store'])->name('admin.role.store');
        Route::get('/edit/{id}', [RoleController::class, 'edit'])->name('admin.role.edit');
        Route::any('/update/{id}', [RoleController::class, 'update'])->name('admin.role.update');
        Route::get('/delete/{id}', [RoleController::class, 'delete'])->name('admin.role.delete');
        Route::get('/right', [RoleController::class, 'right'])->name('admin.role.right');
        Route::get('/get/right/list', [RoleController::class, 'getRightList']);
        Route::post('/right/store', [RoleController::class, 'rightStore'])->name('admin.role.right.store');
        Route::get('/right/edit/{id}', [RoleController::class, 'editRight'])->name('admin.role.right.edit');
        Route::any('/right/update/{id}', [RoleController::class, 'roleRightUpdate'])->name('admin.role.right.update');
        Route::get('/right/delete/{id}', [RoleController::class, 'rightDelete'])->name('admin.role.right.delete');
    });


    Route::group(['prefix' => '/contact'], function () {
        Route::get('/', [ContactController::class, 'index'])->name('admin.contact');
        Route::get('/get/list', [ContactController::class, 'getList']);
        Route::post('/store', [ContactController::class, 'store'])->name('admin.contact.store');
        Route::get('/edit/{id}', [ContactController::class, 'edit'])->name('admin.contact.edit');
        Route::any('/update/{id}', [ContactController::class, 'update'])->name('admin.contact.update');
        Route::get('/delete/{id}', [ContactController::class, 'delete'])->name('admin.contact.delete');
    });
    Route::group(['prefix' => '/setting'], function () {
        Route::get('/general', [SettingController::class, 'general'])->name('admin.setting.general');
        Route::get('/static-content', [SettingController::class, 'staticContent'])->name('admin.setting.static.content');
        Route::get('/journey-unity-content', [SettingController::class, 'journeyUnityContent'])->name('admin.setting.journey.unity.content');
        Route::get('/legal-content', [SettingController::class, 'legalContent'])->name('admin.setting.legal.content');
        Route::post('/update', [SettingController::class, 'update'])->name('admin.setting.update');
        Route::get('/change-language', [SettingController::class, 'changeLanguage'])->name('admin.setting.change.language');
    });
    Route::resource('slider', SliderController::class);
    Route::get('/slider-list', [SliderController::class, 'list'])->name('admin.slider.list');


    Route::resource('portfolio', PortfolioController::class);
    Route::get('/portfolio-list', [PortfolioController::class, 'list'])->name('admin.portfolio.list');

    Route::resource('project', ProjectController::class);
    Route::get('/project-list', [ProjectController::class, 'list'])->name('admin.project.list');
    Route::resource('about', AboutController::class);
    Route::get('/about-list', [AboutController::class, 'list'])->name('admin.about.list');

    Route::resource('partner', PartnerController::class);
    Route::get('/partner-list', [PartnerController::class, 'list'])->name('admin.partner.list');


    Route::resource('gallery', GalleryController::class);
    Route::get('/gallery-list', [GalleryController::class, 'list'])->name('admin.gallery.list');
    Route::resource('gallerycategory', GallerycategoryController::class);
    Route::get('/gallerycategory-list', [GallerycategoryController::class, 'list'])->name('admin.gallerycategory.list');
    


    Route::resource('service', ServiceController::class);
    Route::get('/service-list', [ServiceController::class, 'list'])->name('admin.service.list');
    Route::resource('servicecategory', ServicecategoryController::class);
    Route::get('/servicecategory-list', [ServicecategoryController::class, 'list'])->name('admin.servicecategory.list');


    Route::resource('blog', BlogController::class);
    Route::get('/blog-list', [BlogController::class, 'list'])->name('admin.blog.list');
    Route::resource('blogcategory', BlogcategoryController::class);
    Route::get('/blogcategory-list', [BlogcategoryController::class, 'list'])->name('admin.blogcategory.list');
    // Route::post('/empty-a-table-column',  [SustainabilityController::class, 'emptyATableColumn']);
    // Route::resource('sustainability', SustainabilityController::class);
    // Route::get('/sustainability-list', [SustainabilityController::class, 'list'])->name('admin.sustainability.list');
    Route::resource('careerpage', CareerpageController::class);
    Route::get('/careerpage-list', [CareerpageController::class, 'list'])->name('admin.careerpage.list');
    Route::resource('careerapply', JobAppliedController::class);
    Route::get('/careerapply-list', [JobAppliedController::class, 'list'])->name('admin.careerapply.list');
    Route::resource('circular', JobCircularController::class);
    Route::get('/circular-list', [JobCircularController::class, 'list'])->name('admin.circular.list');
    Route::resource('statistics', StatisticsController::class);
    Route::get('/statistics-list', [StatisticsController::class, 'list'])->name('admin.statistics.list');
    Route::resource('textslider', TextsliderController::class);
    Route::get('/textslider-list', [TextsliderController::class, 'list'])->name('admin.textslider.list');
    Route::resource('storygallery', StorygalleryController::class);
    Route::get('/storygallery-list', [StorygalleryController::class, 'list'])->name('admin.storygallery.list');
    Route::resource('approach', ApproachController::class);
    Route::get('/approach-list', [ApproachController::class, 'list'])->name('admin.approach.list');
    Route::resource('whatwedo', WhatwedoController::class);
    Route::get('/whatwedo-list', [WhatwedoController::class, 'list']) ->name('admin.whatwedo.list');
    Route::resource('aboutcount', AboutcountController::class);
    Route::get('/aboutcount-list', [AboutcountController::class, 'list'])->name('admin.aboutcount.list');
    Route::resource('worldclasspartners', WorldclasspartnersController::class);
    Route::get('/worldclasspartners-list', [WorldclasspartnersController::class, 'list'])->name('admin.worldclasspartners.list');
    Route::resource('servietitles', ServietitleController::class);
    Route::get('/servietitles-list', [ServietitleController::class, 'list'])->name('admin.servietitles.list');
    Route::resource('trackingtitle', TrackingtitleController::class);
    Route::get('/trackingtitle-list', [TrackingtitleController::class, 'list'])->name('admin.trackingtitle.list');
    Route::resource('trackingimage', TrackingimageController::class);
    Route::get('/trackingimage-list', [TrackingimageController::class, 'list'])->name('admin.trackingimage.list');
    Route::resource('ordertracking', OrderTrackingController::class);
    Route::get('/ordertracking-list', [
        OrderTrackingController::class,
        'list'
    ])->name('admin.ordertracking.list');
    Route::resource('orderservice', OrderServiceController::class);
    Route::get('/orderservice-list', [OrderServiceController::class, 'list'])->name('admin.orderservice.list');
    Route::resource('strength', StrengthController::class);
    Route::get('/strength-list', [StrengthController::class, 'list'])->name('admin.strength.list');
    Route::resource('strengthslider', StrengthsliderController::class);
    Route::get('/strengthslider-list', [StrengthsliderController::class, 'list'])->name('admin.strengthslider.list');
    Route::resource('productcategory', ProductcategoryController::class);
    Route::get('/productcategory-list', [ProductcategoryController::class, 'list'])->name('admin.productcategory.list');
    Route::post('/productcategory-generate-slug', [
    ProductcategoryController::class,'generateSlug'])->name('admin.productcategory.generateSlug');
    Route::resource('producttext', ProducttextController::class);
    Route::get('/producttext-list', [ProducttextController::class, 'list'])->name('admin.producttext.list');
    Route::resource('product', ProductController::class);
    Route::get('/product-list', [ProductController::class, 'list'])->name('admin.product.list');
    Route::resource('sampledevelopment', SampledevelopmentController::class);
    Route::get('/sampledevelopment-list', [ SampledevelopmentController::class,'list'])->name('admin.sampledevelopment.list');
    Route::resource('sampleimage', SampleimageController::class);
    Route::get('/sampleimage-list', [SampleimageController::class, 'list'])->name('admin.sampleimage.list');
    Route::resource('samplecategory', SamplecategoryController::class);
    Route::get('/samplecategory-list', [ SamplecategoryController::class,'list'])->name('admin.samplecategory.list');
    Route::resource('sampletext', SampletextController::class);
    Route::get('/sampletext-list', [SampletextController::class, 'list'])->name('admin.sampletext.list');
    Route::resource('gallerytext', GallerytextController::class);
    Route::get('/gallerytext-list', [GallerytextController::class, 'list'])->name('admin.gallerytext.list');   
    Route::resource('sastainability', SastainabilityController::class);
    Route::get('/sastainability-list', [SastainabilityController::class,'list'])->name('admin.sastainability.list');
    Route::resource('sastainabilitypage', SastainabilitypageController::class);
    Route::get('/sastainabilitypage-list', [SastainabilitypageController::class,'list'])->name('admin.sastainabilitypage.list');
    Route::resource('sastainabilitypillar', SastainabilitypillarController::class);
    Route::get('/sastainabilitypillar-list', [SastainabilitypillarController::class,'list'])->name('admin.sastainabilitypillar.list');
    Route::resource('partnertext', PartnertextController::class);
    Route::get('/partnertext-list', [PartnertextController::class, 'list'])->name('admin.partnertext.list');
    Route::resource('satisfaction', SatisfactionController::class);
    Route::get('/satisfaction-list', [SatisfactionController::class, 'list'])->name('admin.satisfaction.list');




    
});



















Route::get('admin/logout', [LoginController::class, 'logout'])->name('admin.logout');
//public routes
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/products', [FrontendController::class, 'products'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'products'])->name('products.category');

Route::get('/about-us', [FrontendController::class, 'about'])->name('about');
Route::get('/contact-us', [FrontendController::class, 'contact'])->name('contact');
Route::get('/team', [FrontendController::class, 'team'])->name('team');
Route::get('/career', [FrontendController::class, 'career'])->name('career');
Route::post('/contact-submit', [FrontendController::class, 'contactsubmit'])->name('contact.submit');
Route::get('/company/{slug}', [FrontendController::class, 'singleCompany'])->name('single.company');
Route::get('/news', [FrontendController::class, 'news'])->name('news');
Route::get('/news/{slug}', [FrontendController::class, 'singleNews'])->name('single.news');
Route::get('/sustainability', [FrontendController::class, 'sustainability'])->name('sustainability');
Route::get('/companies', [FrontendController::class, 'companies'])->name('companies');
Route::get('/careers', [FrontendController::class, 'careers'])->name('careers');
Route::get('/careers/{slug}', [FrontendController::class, 'careerSingle'])->name('career.single');
Route::post('/career-submit', [FrontendController::class, 'careerSubmit'])->name('career.submit');
Route::get('/service/{slug}', [FrontendController::class, 'singleService'])->name('single.service');
Route::get('/sample-development/{slug}', [FrontendController::class, 'singleSample'])->name('single.sample');
Route::resource('giants', GiantsController::class);
Route::get('/giants-list', [GiantsController::class, 'list'])->name('admin.giants.list');
