<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producttext;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class ProducttextController extends Controller
{
    public function index()
    {
        return view('backend.pages.producttext.index');
    }

    public function list(Request $request)
    {
        $data = Producttext::query()->latest('id');

        return DataTables::of($data)

            ->editColumn('product_page_image', function ($row) {
                if ($row->product_page_image) {
                    return '<img width="70" height="60" style="object-fit:cover"
                        src="' . asset($row->product_page_image) . '">';
                }

                return 'No Image';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/producttext/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                // $btn .= '<a title="Delete this item."
                //     class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //     data-url="/admin/producttext/' . $row->id . '">
                //     <i class="fa fa-trash"></i>
                // </a>';

                return $btn;
            })

            ->rawColumns(['product_page_image', 'action', 'home_page_title', 'home_page_description', 'product_page_title', 'product_page_product_title'])
            ->make(true);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->except([
            '_token',
            '_method',
            'product_page_image'
        ]);

        if ($request->hasFile('product_page_image')) {
            $data['product_page_image'] = $this->fileUpload(
                $request,
                'product_page_image',
                '/uploads/producttext/'
            );
        }

        $producttext = Producttext::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $producttext,
            'status' => 1,
            'message' => 'Product Text added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'Product Text';
    }

    public function edit(string $id)
    {
        $producttext = Producttext::findOrFail($id);

        return view(
            'backend.pages.producttext.edit',
            compact('producttext')
        );
    }

    public function update(Request $request, string $id)
    {
        $producttext = Producttext::findOrFail($id);

        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->except([
            '_token',
            '_method',
            'product_page_image'
        ]);

        if ($request->hasFile('product_page_image')) {

            $newImage = $this->fileUpload(
                $request,
                'product_page_image',
                '/uploads/producttext/'
            );

            if ($newImage) {

                if (
                    $producttext->product_page_image &&
                    File::exists(public_path($producttext->product_page_image))
                ) {
                    File::delete(
                        public_path($producttext->product_page_image)
                    );
                }

                $data['product_page_image'] = $newImage;
            }
        }

        $producttext->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $producttext,
            'status' => 1,
            'message' => 'Product Text updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $producttext = Producttext::findOrFail($id);

        if (
            $producttext->product_page_image &&
            File::exists(public_path($producttext->product_page_image))
        ) {
            File::delete(
                public_path($producttext->product_page_image)
            );
        }

        $producttext->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Product Text deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'home_page_title' => 'nullable|string',
                'home_page_description' => 'nullable|string',

                'product_page_title' => 'nullable|string',
                'product_page_description' => 'nullable|string',

                'product_page_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

                'product_page_product_title' => 'nullable|string',
                'product_page_loocking_for_title' => 'nullable|string',
                'product_page_loocking_for_description' => 'nullable|string',

                'add_info_1' => 'nullable|string',
                'add_info_2' => 'nullable|string',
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

        Image::read($file)->save($full_path);

        return $folder . $filename;
    }
}
