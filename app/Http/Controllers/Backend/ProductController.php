<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productcategory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $categories = Productcategory::where('status', 1)
            ->orderBy('serial', 'asc')
            ->get();

        return view('backend.pages.product.index', compact('categories'));
    }
// app/Models/ProductCategory.php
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
    public function list(Request $request)
    {
        $data = Product::with('category.parent.parent.parent')
            ->orderBy('serial', 'asc');

        return Datatables::of($data)
            ->editColumn('image', function ($row) {
                return $row->image
                    ? '<img width="70" src="' . asset($row->image) . '">'
                    : '';
            })
            ->editColumn('category_id', function ($row) {
                if (!$row->category) {
                    return '-';
                }

                // Fallback if breadcrumb_path is empty for any reason
                return $row->category->breadcrumb_path
                    ?: ($row->category->full_path ?? $row->category->title ?? '-');
            })
            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })
            ->addColumn('action', function ($row) {
                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/product/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                $btn .= '<a title="Delete this item."
                    class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                    data-url="/admin/product/' . $row->id . '">
                    <i class="fa fa-trash"></i>
                </a>';

                return $btn;
            })
            ->rawColumns(['image', 'action', 'category_id'])
            ->make(true);
    }

    public function create()
    {
        //
    }
    private function generateUniqueSlug($title, $id = null)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (
            Product::where('slug', $slug)
                ->when($id, function ($query) use ($id) {
                    $query->where('id', '!=', $id);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }


    public function show(string $id)
    {
        return 'Product Details';
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        $categories = Productcategory::where('status', 1)
            ->orderBy('serial', 'asc')
            ->get();

        return view(
            'backend.pages.product.edit',
            compact('product', 'categories')
        );
    }

public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:555',
            'category_id' => 'required|exists:productcategories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3048',
            'serial' => 'nullable|integer|min:0',
            'status' => 'required|in:1,2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->except(['image']);
        $data['slug'] = $this->generateUniqueSlug($request->title);

        if ($request->filled('serial')) {
            $data['serial'] = (int) $request->serial;
        } else {
            $maxSerial = (int) Product::max('serial');
            $data['serial'] = $maxSerial + 10;
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload($request, 'image', '/uploads/product/');
        }

        $product = Product::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $product,
            'status' => 1,
            'message' => 'Product created successfully!',
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:555',
            'category_id' => 'required|exists:productcategories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3048',
            'serial' => 'nullable|string|max:256',
            'status' => 'required|in:1,2',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }
        if ($request->filled('serial')) {
            $data['serial'] = (int) $request->serial;
        } else {
            $maxSerial = (int) Product::max('serial');
            $data['serial'] = $maxSerial + 10;
        }

        $data = $request->except(['image']);
        $data['slug'] = $this->generateUniqueSlug($request->title, $id);

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path(ltrim($product->image, '/')))) {
                unlink(public_path(ltrim($product->image, '/')));
            }

            $data['image'] = $this->fileUpload($request, 'image', '/uploads/product/');
        }

        $product->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $product,
            'status' => 1,
            'message' => 'Product updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && File::exists(public_path($product->image))) {
            File::delete(public_path($product->image));
        }

        /*
        if ($product->banner && File::exists(public_path($product->banner))) {
            File::delete(public_path($product->banner));
        }

        if ($product->video && File::exists(public_path($product->video))) {
            File::delete(public_path($product->video));
        }
        */

        $product->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Product deleted successfully!',
        ], 200);
    }

    protected function Validation($request, $id = null)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'category_id' => 'required|integer|exists:productcategories,id',

                'title' => 'required|string|max:255',

                'slug' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('products', 'slug')->ignore($id),
                ],

                'description' => 'nullable|string',

                'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',

                // 'banner' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                // 'video' => 'nullable|mimes:mp4,mov,avi,webm,mkv|max:200000',

                'serial' => 'nullable|string|max:256',

                'status' => 'required|integer|in:1,2',

                // 'additional_info_1' => 'nullable|string',
                // 'additional_info_2' => 'nullable|string',
            ]
        );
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

        if (in_array($extension, $image_extensions)) {

            Image::read($file)->save($full_path);

        } elseif (in_array($extension, $video_extensions)) {

            $file->move(public_path($folder), $filename);

        } else {
            return null;
        }

        return $folder . $filename;
    }
}