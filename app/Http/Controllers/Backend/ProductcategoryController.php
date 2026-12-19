<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Productcategory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;


class ProductcategoryController extends Controller
{
    /**
     * Display listing.
     */
  public function getBreadcrumbPathAttribute(): string
    {
        $names = [];
        $current = $this;
        $visited = [];

        while ($current && !in_array($current->id, $visited, true)) {
            $visited[] = $current->id;
            $title = $current->title ?? $current->name ?? null;
            if ($title) {
                $names[] = e($title);
            }
            $current = $current->relationLoaded('parent')
                ? $current->parent
                : $current->parent()->first();
        }

        if (empty($names)) {
            return '-';
        }

        return implode(' / ', $names) . ' /';
    }
    public function generateSlug(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'id' => 'nullable|integer',
            'parent_id' => 'nullable|integer',
        ]);

        $parents = [];
        $parentId = $request->parent_id;

        while ($parentId) {

            $parent = Productcategory::find($parentId);

            if (!$parent) {
                break;
            }

            $parents[] = Str::slug($parent->title) . '-' . $parent->id;

            $parentId = $parent->parent_id;
        }

        $parents = array_reverse($parents);

        $slug = implode('/', array_merge(
            $parents,
            [Str::slug($request->title)]
        ));

        return response()->json([
            'slug' => $slug
        ]);
    }
    public function index()
    {
        $categories = Productcategory::where('status', 1)
            ->with('parent')
            ->orderBy('id', 'desc')
            ->get();

        return view(
            'backend.pages.productcategory.index',
            compact('categories')
        );
    }

    /**
     * DataTable List.
     */
  public function list(Request $request)
    {
        $data = Productcategory::with('parent.parent.parent.parent')
            ->orderBy('id', 'desc');

        return Datatables::of($data)

            ->addColumn('parent_category', function ($row) {
                return $row->parent
                    ? $row->parent->breadcrumb_path
                    : 'Main Category';
            })

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="50"
                        style="object-fit:cover"
                        src="' . asset($row->image) . '">';
                }

                return '';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/productcategory/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                $btn .= '<a title="Delete this item."
                    class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                    data-url="/admin/productcategory/' . $row->id . '">
                    <i class="fa fa-trash"></i>
                </a>';

                return $btn;
            })

            ->rawColumns(['image', 'status', 'action'])
            ->make(true);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        //
    }

    /**
     * Store category.
     */
    public function store(Request $request)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Create category first to get its ID
        $category = new Productcategory();

        $category->parent_id = $request->parent_id ?: null;
        $category->title = $request->title;

        // Temporary unique slug
        $category->slug = 'pending-' . Str::uuid();

        // Add your other fields here
        $category->short_description = $request->short_description;
        $category->serial = $request->serial;
        $category->status = $request->status;

        $category->save();

        // Generate final hierarchical slug with current ID
        $category->slug = $this->makeCategorySlug($category);
        $category->save();

        return response()->json([
            'status' => true,
            'message' => 'Category added successfully!'
        ]);
    }
    private function makeCategorySlug($category)
    {
        $slugs = [];
        $current = $category;
        $visited = [];

        while ($current) {

            if (in_array($current->id, $visited)) {
                break;
            }

            $visited[] = $current->id;

            $slugs[] = Str::slug($current->title) . '-' . $current->id;

            $current = $current->parent_id
                ? Productcategory::find($current->parent_id)
                : null;
        }

        return implode('/', array_reverse($slugs));
    }
    /**
     * Display category.
     */
    public function show(string $id)
    {
        return 'Product Category';
    }

    /**
     * Edit category.
     */
    public function edit(string $id)
    {
        $productcategory = Productcategory::findOrFail($id);

        $allcategories = Productcategory::where('status', 1)
            ->where('id', '!=', $id)
            ->with('parent')
            ->orderBy('id', 'desc')
            ->get();

        return view(
            'backend.pages.productcategory.edit',
            compact('productcategory', 'allcategories')
        );
    }

    /**
     * Update category.
     */
public function update(Request $request, string $id)
{
    $productcategory = Productcategory::findOrFail($id);

    $validator = $this->Validation($request, $id);

    if ($validator->fails()) {
        return response()->json([
            'type' => 'error',
            'errors' => $validator->errors(),
        ], 422);
    }

    // Prevent selecting itself or its descendants as parent
    $parentId = $request->parent_id;

    while ($parentId) {

        if ((int) $parentId === (int) $id) {
            return response()->json([
                'type' => 'error',
                'errors' => [
                    'parent_id' => [
                        'You cannot select your own child category as parent.'
                    ]
                ],
            ], 422);
        }

        $parent = Productcategory::find($parentId);
        $parentId = $parent?->parent_id;
    }

    // Get request data
    $data = $request->except(['image', 'slug']);

    $data['parent_id'] = $request->parent_id ?: null;

    // Image Upload
    if ($request->hasFile('image')) {

        if (
            $productcategory->image &&
            File::exists(public_path($productcategory->image))
        ) {
            File::delete(public_path($productcategory->image));
        }

        $data['image'] = $this->fileUpload(
            $request,
            'image',
            '/uploads/productcategory/'
        );
    }

    // Update category details
    $productcategory->update($data);

    // Generate complete hierarchical slug
    $productcategory->refresh();

    $productcategory->slug = $this->makeCategorySlug($productcategory);
    $productcategory->save();

    return response()->json([
        'type' => 'success',
        'return' => $productcategory,
        'status' => 1,
        'message' => 'Product Category updated successfully!',
    ], 200);
}

    /**
     * Delete category.
     */
    public function destroy(string $id)
    {
        $productcategory = Productcategory::findOrFail($id);

        // Do not delete category if it has child categories
        if ($productcategory->children()->exists()) {
            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'Please delete or move child categories first!',
            ], 200);
        }

        if (
            $productcategory->image &&
            File::exists(public_path($productcategory->image))
        ) {
            File::delete(public_path($productcategory->image));
        }

        $productcategory->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Product Category deleted successfully!',
        ], 200);
    }

    /**
     * Validation.
     */
protected function Validation($request, $id = null)
{
    return Validator::make(
        $request->except(['_token', '_method']),
        [
            'title' => 'required|string|max:255',

            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('productcategories', 'slug')->ignore($id),
            ],

            'short_description' => 'nullable|string',

            'parent_id' => [
                'nullable',
                'integer',
                'exists:productcategories,id',
                function ($attribute, $value, $fail) use ($id) {
                    if ($id && $value == $id) {
                        $fail('A category cannot be its own parent.');
                    }
                },
            ],

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'serial' => 'nullable|string|max:256',

            'status' => 'required|in:1,2',

            // 'add_info_1' => 'nullable|string',
            // 'add_info_2' => 'nullable|string',
            // 'description' => 'nullable|string',
            // 'have_product' => 'nullable|boolean',
            // 'video' => 'nullable|string|max:256',
        ]
    );
}

    /**
     * Image Upload.
     */
    protected function fileUpload($request, $file_name, $folder)
    {
        if (!$request->hasFile($file_name)) {
            return null;
        }

        $file = $request->file($file_name);

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $full_path = public_path($folder . $filename);

        Image::read($file)->save($full_path);

        return $folder . $filename;
    }
}