<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Auth;
use Hash;
use Helper;
use App\Models\User;
use App\Models\Slider;
use App\Models\Company;
use App\Models\Partner;
use App\Models\Portfolio;
use App\Models\Sustainability;
use App\Models\Careerpage;
use App\Models\JobCircular;
use Yajra\DataTables\DataTables;
use App\Models\Blog;
use App\Models\Project;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\JobApplied;
use App\Models\LeadingAndGovernor;
use App\Models\Gallerycategory;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\Statistics;
use App\Models\Textslider;
use App\Models\Storygallery;
use App\Models\Approach;
use App\Models\Whatwedo;
use App\Models\Aboutcount;
use App\Models\Worldclasspartners;
use App\Models\Servietitle;
use App\Models\Trackingtitle;
use App\Models\Trackingimage;
use App\Models\OrderTracking;
use App\Models\OrderService;
use App\Models\Strength;
use App\Models\Strengthslider;
use App\Models\Sampledevelopment;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use App\Models\Producttext;
use App\Models\Product;
use App\Models\Productcategory;
use App\Models\Sampleimage;
use App\Models\Samplecategory;
use App\Models\Sampletext;
use App\Models\Gallerytext;
use App\Models\Sastainability;
use App\Models\Sastainabilitypage;
use App\Models\Sastainabilitypillar;
use App\Models\Partnertext;
use App\Models\Giants;
use App\Models\Satisfaction;

class FrontendController extends Controller
{
    public function home()
    {
        $companies = Company::where('status', 1)->orderBy('serial', 'asc')->get();
        $categories = Gallerycategory::where('status', 1)->orderBy('serial', 'asc')->get();
        $rujaimages = Gallery::where('status', 1)->orderBy('serial', 'asc')->get();
        $services = Service::where('status', 1)->orderBy('serial', 'asc')->get();
        $statistics = Statistics::where('status', 1)->orderBy('serial', 'asc')->get();
        $textsliders = Textslider::where('status', 1)->orderBy('serial', 'asc')->get();
        $trackingimages = Trackingimage::where('status', 1)->orderBy('serial', 'asc')->get();
        $currentOrder = OrderTracking::where('active', 1)->where('homepage', 1)->first();
        $gallerytext = Gallerytext::where('id', 1)->first();
        $sastainability = Sastainability::where('id', 1)->first();
        $satisfaction = Satisfaction::where('id', 1)->first();
        $partnertext = Partnertext::where('id', 1)->first();
        $strength = Strength::first();
        $sampletext = Sampletext::first();
        $orderservices = OrderService::where('status', 1)->orderBy('serial', 'asc')->get();
        $sampledevelopments = Sampledevelopment::where('status', 1)->orderBy('serial', 'asc')->get();
        $strengthsliders = Strengthslider::where('status', 1)->orderBy('serial', 'asc')->get();
        $parentIds = [1, 2, 3];
        $samplecategories = Samplecategory::where('status', 1)->orderBy('serial', 'asc')->get();
        $partners = Partner::where('status', 1)->orderBy('serial', 'asc')->get();
        $giants = Giants::where('status', 1)->orderBy('serial', 'asc')->get();

        $productcategoryhomepage = Productcategory::where('status', 1)
            ->where(function ($q) use ($parentIds) {
                $q->whereNull('parent_id')
                ->orWhereIn('parent_id', $parentIds);
            })
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderByRaw('FIELD(parent_id, 1, 2, 3)')
            ->orderBy('serial', 'asc')
            ->limit(6)
            ->get();

        
        $about = About::where('id', 1)->first();
        $producttext = Producttext::where('id', 1)->first();
        
        $servietitle = Servietitle::where('id', 1)->first();
        $trackingtitle = Trackingtitle::where('id', 1)->first();
        $sliders = Slider::where('status', 1)->select('title', 'image', 'short_description', 'description')->orderBy('serial', 'asc')->get();
        return view('frontend.pages.home', compact(
            'satisfaction',
            'giants',
            'partnertext',
            'partners',
            'sastainability',
            'gallerytext',
            'sampletext',
            'samplecategories',
            'sampledevelopments',
            'productcategoryhomepage',
            'producttext',
            'strengthsliders',
            'strength',
            'orderservices', 
            'currentOrder', 
            'trackingimages', 
            'trackingtitle', 
            'servietitle', 
            'textsliders', 
            'about', 
            'sliders', 
            'companies', 
            'categories', 
            'rujaimages',
            'services', 
            'statistics'));
    }

    public function about()
    {   
        $storygallerys = Storygallery::where('status', 1)->orderBy('serial', 'asc')->select('image')->get();
        $storygallery_count = Storygallery::where('status', 1)->orderBy('serial', 'asc')->count();
        $approachs = Approach::where('status', 1)->orderBy('serial', 'asc')->get();
        $Whatwedo = Whatwedo::first();
        $aboutcounts = Aboutcount::where('status', 1)->orderBy('serial', 'asc')->get();
        $worldclasspartners = Worldclasspartners::where('status', 1)->orderBy('serial', 'asc')->get();
        
        $about = About::where('id', 1)->first();
        $partners = Partner::where('status', 1)
            ->orderBy('serial', 'asc')
            ->get()
            ->chunk(6);
        return view('frontend.pages.about', compact('worldclasspartners', 'aboutcounts', 'Whatwedo', 'about', 'partners', 'storygallerys', 'storygallery_count', 'approachs'));
    }



public function products()
{
    $allCategories = Productcategory::where('status', 1)
        ->orderBy('serial', 'asc')
        ->orderBy('title', 'asc')
        ->get(['id', 'title', 'slug', 'parent_id']);

    $byParent = $allCategories->groupBy('parent_id');
    $byId = $allCategories->keyBy('id');

    $buildTree = function ($parentId = null, $level = 1) use (&$buildTree, $byParent) {
        return ($byParent->get($parentId) ?? collect())->map(function ($cat) use (&$buildTree, $level) {
            $slug = $cat->slug ?: Str::slug($cat->title);
            return [
                'id'       => $cat->id,
                'title'    => $cat->title,
                'slug'     => $slug,
                'level'    => $level,
                'children' => $level < 3 ? $buildTree($cat->id, $level + 1) : collect(),
            ];
        });
    };

    $categoryTree = $buildTree(null, 1);

    // Collect self + all descendant slugs for cascading filters
    $getDescendantSlugs = function ($categoryId) use (&$getDescendantSlugs, $byParent, $byId) {
        $slugs = [];
        if (isset($byId[$categoryId])) {
            $cat = $byId[$categoryId];
            $slugs[] = $cat->slug ?: Str::slug($cat->title);
        }

        foreach ($byParent->get($categoryId) ?? collect() as $child) {
            $slugs = array_merge($slugs, $getDescendantSlugs($child->id));
        }

        return array_values(array_unique($slugs));
    };

    // Ancestor chain for breadcrumb display (1 > 2 > 3)
    $getAncestors = function ($categoryId) use ($byId) {
        $chain = [];
        $visited = [];
        $currId = $categoryId;

        while ($currId && isset($byId[$currId]) && !in_array($currId, $visited, true)) {
            $visited[] = $currId;
            $cat = $byId[$currId];
            $chain[] = [
                'title' => $cat->title,
                'slug'  => $cat->slug ?: Str::slug($cat->title),
            ];
            $currId = $cat->parent_id;
        }

        return array_reverse($chain);
    };

    $products = Product::with('category')
        ->where('status', 1)
        ->orderBy('serial', 'asc')
        ->latest('id')
        ->get()
        ->map(function ($product) use ($getAncestors) {
            $chain = $product->category_id ? $getAncestors($product->category_id) : [];
            $categoryTitle = $product->category?->title ?? 'Uncategorized';
            $categorySlug  = $product->category?->slug ?: Str::slug($categoryTitle);

            $image = $product->image ?: 'assets/images/placeholder.png';
            if (!Str::startsWith($image, ['http://', 'https://'])) {
                $image = asset(ltrim($image, '/'));
            }

            return [
                'id'            => $product->id,
                'title'         => $product->title,
                'category'      => $categoryTitle,
                'category_slug' => $categorySlug,
                // Space-separated ancestors so Main matches Main+L2+L3, and L2 matches L2+L3
                'filter_slugs'  => collect($chain)->pluck('slug')->implode(' '),
                'breadcrumb'    => collect($chain)->pluck('title')->implode(' > '),
                'image'         => $image,
                'description'   => $product->description ?? '',
            ];
        });

    $producttext = Producttext::where('id', 1)->first();

    return view('frontend.pages.products', compact(
        'producttext',
        'categoryTree',
        'products'
    ));
}







    public function singleService($slug)
    {
        $services = Service::where('status', 1)->orderBy('serial', 'asc')->get();
        $single = Service::where('slug', $slug)->first();
        return view('frontend.pages.singleService', compact('single','services'));
    }
    public function singleSample($slug)
    {
        $single = Sampledevelopment::where('add_info_1', $slug)->first();
        $sampleimages = Sampleimage::where('status', 1)->where('sampledevelopment_id', $single?$single->id : null)->orderBy('serial', 'asc')->get();

        return view('frontend.pages.singleSample', compact('single', 'sampleimages'));
    }

    public function singleCompany($slug)
    {
        $company = Company::where('slug', $slug)->first();
        $portfolios = Portfolio::where('status', 1)->orderBy('serial', 'asc')->where('slier_for', $company->id)->get();
        $projects = Project::where('status', 1)->orderBy('serial', 'asc')->where('slier_for', $company->id)->get();
        $slider = Slider::where('slier_for', $company->id)->first();
        return view('frontend.pages.companySingle', compact('slider', 'company', 'portfolios', 'projects'));
    }


    public function companies()
    {
        $companies = Company::where('status', 1)->orderBy('serial', 'asc')->get();
        foreach ($companies as $company) {
            $slider = Slider::where('slier_for', $company->id)->select('slier_for', 'id', 'company_logo', 'image')->first();
            $company->company_logo = $slider?->company_logo;
        }


        return view('frontend.pages.companies', compact('companies'));
    }




    public function news()
    {
        $news = Blog::where('status', 1)->orderBy('serial', 'asc')->get();
        foreach ($news as $new) {
            $user = User::where('id', $new->created_by)->first();
            $new->created_by = $user?->username;
        }

        return view('frontend.pages.blog', compact('news'));
    }

    public function singleNews($slug)
    {
        $news = Blog::where('status', 1)->orderBy('updated_at', 'desc')->limit(4)->get();

        $single = Blog::where('slug', $slug)->first();
        $user = User::where('id', $single->created_by)->first();
        $single->created_by = $user?->username;

        return view('frontend.pages.blogSingle', compact('news', 'single'));
    }
    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function contactsubmit(Request $request)
    {
        request()->validate(
            [
                'name'    => 'required',
                'email'   => 'required',
                'phone'   => 'required',
                'subject' => 'required',
                'message' => 'required',
            ],
            [
                'name.required'     => 'Name field is required.',
                'email.required'    => 'Email field is required.',
                'subject.required'  => 'Subject field is required.',
            ]
        );
        $data['name']    = $request->name;
        $data['subject']    = $request->subject;
        $data['email']   = $request->email;
        $data['phone']   =  $request->phone;
        $data['message'] = $request->message;
        $data['status'] = 1;
        $inserted = DB::table('contact')->insert($data);

        if ($inserted) {
            return back()->with('success', 'Message sent successfully.');
        } else {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    public function sustainability()
    {
        $sastainabilitypage = Sastainabilitypage::where('id', 1)->first();
        $sastainabilitypillars = Sastainabilitypillar::where('status', 1)->orderBy('serial', 'asc')->get();
        
        return view('frontend.pages.sustainability', compact('sastainabilitypage', 'sastainabilitypillars'));
    }
    public function careers()
    {
        $career = Careerpage::where('id', 1)->first();
        $circulars = JobCircular::where('status', 1)->get();
        return view('frontend.pages.career', compact('circulars', 'career'));
    }

    public function careerSingle($slug)
    {
        $positions = JobCircular::where('status', 1)->select('id', 'job_slug', 'job_title')->get();
        $career = Careerpage::where('id', 1)->first();
        $singlecircular = JobCircular::where('job_slug', $slug)->first();
        return view('frontend.pages.careerSingle', compact('singlecircular', 'career', 'positions'));
    }

    protected function fileUpload($request, $file_name, $folder)
    {
        if (!$request->hasFile($file_name)) {
            return null;
        }

        $file = $request->file($file_name);
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $full_path = public_path($folder . $filename);

        $image_extensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $video_extensions = ['mp4', 'mov', 'avi', 'webm', 'mkv'];
        $document_extensions = ['pdf', 'doc', 'docx'];

        if (in_array($extension, $image_extensions)) {

            // Image upload
            Image::read($file)->save($full_path);
        } elseif (in_array($extension, $video_extensions)) {

            // Video upload
            $file->move(public_path($folder), $filename);
        } elseif (in_array($extension, $document_extensions)) {

            // Document upload
            $file->move(public_path($folder), $filename);
        } else {
            return null; // unsupported file type
        }

        return $folder . $filename;
    }
    public function careerSubmit(Request $request)
    {
        // Validate normally (auto redirects back with errors)
        $validated = $request->validate([
            'name'         => 'required',
            'email'        => 'required|email',
            'phone'        => 'required',
            'job_id'       => 'required|integer',
            'cover_later'  => 'required',
            'cv'           => 'required|mimes:pdf,doc,docx|max:102400',
        ]);

        // Upload CV
        if ($request->hasFile('cv')) {
            $validated['cv'] = $this->fileUpload($request, 'cv', '/uploads/careerapply/');
        }

        // Save
        JobApplied::create($validated);

        return redirect()->back()->with('success', 'Job applied successfully!');
    }
}
