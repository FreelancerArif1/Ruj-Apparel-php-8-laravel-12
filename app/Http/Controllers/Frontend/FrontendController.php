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

use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;
use App\Models\Producttext;

class FrontendController extends Controller
{
    public function home()
    {
        $companies = Company::where('status', 1)->orderBy('serial', 'asc')->get();
        $categories = Gallerycategory::where('status', 1)->orderBy('serial', 'asc')->get();
        $images = Gallery::where('status', 1)->orderBy('serial', 'asc')->get();
        $services = Service::where('status', 1)->orderBy('serial', 'asc')->get();
        $statistics = Statistics::where('status', 1)->orderBy('serial', 'asc')->get();
        $textsliders = Textslider::where('status', 1)->orderBy('serial', 'asc')->get();
        $trackingimages = Trackingimage::where('status', 1)->orderBy('serial', 'asc')->get();
        $currentOrder = OrderTracking::where('active', 1)->where('homepage', 1)->first();
        $strength = Strength::first();
        $orderservices = OrderService::where('status', 1)->orderBy('serial', 'asc')->get();
        $strengthsliders = Strengthslider::where('status', 1)->orderBy('serial', 'asc')->get();
        
        $about = About::where('id', 1)->first();
        $producttext = Producttext::where('id', 1)->first();
        
        $servietitle = Servietitle::where('id', 1)->first();
        $trackingtitle = Trackingtitle::where('id', 1)->first();
        $sliders = Slider::where('status', 1)->select('title', 'image', 'short_description', 'description')->orderBy('serial', 'asc')->get();
        return view('frontend.pages.home', compact(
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
            'images',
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
        $categories = [
            'Womenswear',
            'Menswear',
            'Girlswear',
            'Boyswear',
            'Loungewear',
            'Sweaterwear',
        ];

        // Replace this with your Eloquent query: Product::with('category')->latest()->get();
        $products = [
            [
                'id' => 1,
                'title' => 'Olive Velvet Blazer',
                'category' => 'Womenswear',
                'image' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=600&q=80',
                'description' => 'Tailored velvet blazer crafted with premium cotton-blend lining for seasonal layering.',
            ],
            [
                'id' => 2,
                'title' => 'Plaid Bow-Tie Blouse',
                'category' => 'Womenswear',
                'image' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?auto=format&fit=crop&w=600&q=80',
                'description' => 'Lightweight woven blouse with classic check pattern and soft neck tie detail.',
            ],
            [
                'id' => 3,
                'title' => 'Cream Knit Sweater',
                'category' => 'Sweaterwear',
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?auto=format&fit=crop&w=600&q=80',
                'description' => 'Cozy jacquard-knit pullover designed for everyday warmth and comfort.',
            ],
            [
                'id' => 4,
                'title' => 'Linen Button-Down Shirt',
                'category' => 'Loungewear',
                'image' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=600&q=80',
                'description' => 'Breathable relaxed-fit linen shirt ideal for resort and casual collections.',
            ],
            [
                'id' => 5,
                'title' => 'Tailored Waistcoat Set',
                'category' => 'Womenswear',
                'image' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=600&q=80',
                'description' => 'Modern two-piece neutral tailoring with structured shoulders.',
            ],
            [
                'id' => 6,
                'title' => 'Checkered Flannel Shacket',
                'category' => 'Menswear',
                'image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?auto=format&fit=crop&w=600&q=80',
                'description' => 'Heavyweight brushed flannel overshirt with dual chest pockets.',
            ],
            [
                'id' => 7,
                'title' => 'Classic Navy Flannel',
                'category' => 'Menswear',
                'image' => 'https://images.unsplash.com/photo-1507680434567-5739c80be1ac?auto=format&fit=crop&w=600&q=80',
                'description' => 'Yarn-dyed cotton flannel built for durability and soft hand-feel.',
            ],
            [
                'id' => 8,
                'title' => 'Earth-Tone Grid Jacket',
                'category' => 'Menswear',
                'image' => 'https://images.unsplash.com/photo-1552374196-1ab2a1c593e8?auto=format&fit=crop&w=600&q=80',
                'description' => 'Structured plaid jacket in warm neutral tones for autumn-winter lines.',
            ],
            [
                'id' => 9,
                'title' => 'Girls Denim Midi Skirt',
                'category' => 'Girlswear',
                'image' => 'https://images.unsplash.com/photo-1518831959646-742c3a14ebf7?auto=format&fit=crop&w=600&q=80',
                'description' => 'Soft-washed cotton denim skirt with elastic back waistband.',
            ],
            [
                'id' => 10,
                'title' => 'Boys Casual Check Shirt',
                'category' => 'Boyswear',
                'image' => 'https://images.unsplash.com/photo-1519238263530-99bdd11df2ea?auto=format&fit=crop&w=600&q=80',
                'description' => 'Comfortable everyday cotton shirt with reinforced stitching.',
            ],
        ];
        $producttext = Producttext::where('id', 1)->first();
        return view('frontend.pages.products', compact('producttext', 'categories', 'products'));
    }







    public function singleService($slug)
    {
        $services = Service::where('status', 1)->orderBy('serial', 'asc')->get();
        $single = Service::where('slug', $slug)->first();
        return view('frontend.pages.singleService', compact('single','services'));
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
        $sustainability = Sustainability::where('id', 1)->first();
        return view('frontend.pages.sustainability', compact('sustainability'));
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
