<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Samplecategory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Helper;
use Illuminate\Support\Str;
class SamplecategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.pages.samplecategory.index');
    }

    /**
     * DataTable list
     */

    public function list(Request $request)
    {
        $data = Samplecategory::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('image', function ($row) {

                if ($row->image) {
                    return '<img width="70" height="auto" src="' . asset($row->image) . '">';
                }

                return '';

            })

            ->editColumn('status', function ($row) {

                if ($row->status == 1) {
                    return 'Active';
                } else {
                    return 'Inactive';
                }

            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('samplecategory.edit')) {

                    $btn .= '<a title="Edit this item."
                        data-url="/admin/samplecategory/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';

                }

                if (Helper::hasRight('samplecategory.delete')) {

                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/samplecategory/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';

                }

                return $btn;

            })

            ->rawColumns(['image', 'status', 'action', 'add_info_2'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {

            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);

        }

        $data = $request->except(['image', 'add_info_2']);
        $data['add_info_2'] = $this->generateUniqueSlug($request->title);

        if ($request->hasFile('image')) {

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/samplecategory/'
            );

        }

        $samplecategory = Samplecategory::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $samplecategory,
            'status' => 1,
            'message' => 'Sample Category added Successfully!',
        ], 200);
    }

    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $id)
    {
        $samplecategory = Samplecategory::findOrFail($id);

        return view(
            'backend.pages.samplecategory.edit',
            compact('samplecategory')
        );
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, string $id)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {

            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);

        }

        $samplecategory = Samplecategory::findOrFail($id);

        $data = $request->except(['image', 'add_info_2']);
        $data['add_info_2'] = $this->generateUniqueSlug(
            $request->title,
            $samplecategory->id
        );

        if ($request->hasFile('image')) {

            // Delete previous image

            if (
                $samplecategory->image &&
                File::exists(public_path($samplecategory->image))
            ) {

                File::delete(public_path($samplecategory->image));

            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/samplecategory/'
            );

        }

        $samplecategory->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $samplecategory,
            'status' => 1,
            'message' => 'Sample Category updated successfully!',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $samplecategory = Samplecategory::findOrFail($id);

        if ($samplecategory) {

            if (
                $samplecategory->image &&
                File::exists(public_path($samplecategory->image))
            ) {

                File::delete(public_path($samplecategory->image));

            }

            $samplecategory->delete();

            return response()->json([
                'type' => 'success',
                'status' => 1,
                'message' => 'Sample Category deleted successfully!',
            ], 200);

        } else {

            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'Sample Category not found',
            ], 200);

        }
    }

    /**
     * Validation
     */

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title' => 'nullable|string|max:255',

                'slug' => 'nullable|string|max:255',

                'short_description' => 'nullable|string',

                'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',

                'serial' => 'nullable|string|max:256',

                'status' => 'nullable|in:1,2',
            ]
        );
    }

    /**
     * Image Upload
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

        // Unique filename

        $filename = uniqid() . '_' . time() . '.' . $extension;

        // Create folder if not exists

        if (!file_exists(public_path($folder))) {

            mkdir(public_path($folder), 0777, true);

        }

        $full_path = public_path($folder . $filename);

        // Image processing

        $image_extensions = [
            'jpg',
            'jpeg',
            'png',
            'webp',
        ];

        if (in_array($extension, $image_extensions)) {

            Image::read($file)
                ->save($full_path);

        } else {

            return null;

        }

        return $folder . $filename;
    }


    protected function generateUniqueSlug($title, $id = null)
    {
        $slug = Str::slug($title);

        $originalSlug = $slug;
        $count = 1;

        while (
            Samplecategory::where('slug', $slug)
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

}