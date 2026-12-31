<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sampledevelopment;
use App\Models\Samplecategory;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Helper;
use Illuminate\Support\Str;
class SampledevelopmentController extends Controller
{
    public function index()
    {
        $samplecategories = Samplecategory::where('status', 1)->orderBy('serial', 'asc')->get();
        return view('backend.pages.sampledevelopment.index', compact('samplecategories'));
    }

    public function list(Request $request)
    {
        $data = Sampledevelopment::query()
            ->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('banner', function ($row) {
                return $row->banner
                    ? '<img width="70" src="' . asset($row->banner) . '">'
                    : '';
            })

            ->editColumn('image', function ($row) {
                return $row->image
                    ? '<img width="70" src="' . asset($row->image) . '">'
                    : '';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('sampledevelopment.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sampledevelopment/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (Helper::hasRight('sampledevelopment.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/sampledevelopment/' . $row->id . '">
                        <i class="fa fa-trash"></i>
                    </a>';
                }

                return $btn;
            })

            ->rawColumns(['banner', 'image', 'action'])
            ->make(true);
    }

    public function create()
    {
        //
    }



    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $sampledevelopment = Sampledevelopment::findOrFail($id);
        $samplecategories = Samplecategory::where('status', 1)->orderBy('serial', 'asc')->get();
        return view(
            'backend.pages.sampledevelopment.edit',
            compact('sampledevelopment', 'samplecategories')
        );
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

        $data = $request->except(['banner', 'image']);

        // Generate unique slug from title
        $slug = Str::slug($request->title);

        $originalSlug = $slug;
        $count = 1;

        while (Sampledevelopment::where('add_info_1', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        $data['add_info_1'] = $slug;

        $data['status'] = $request->status ?? 1;

        if ($request->hasFile('banner')) {
            $data['banner'] = $this->fileUpload(
                $request,
                'banner',
                '/uploads/sampledevelopment/'
            );
        }

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/sampledevelopment/'
            );
        }

        $sampledevelopment = Sampledevelopment::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampledevelopment,
            'status' => 1,
            'message' => 'Sampledevelopment added successfully!',
        ], 200);
    }
    public function update(Request $request, string $id)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $sampledevelopment = Sampledevelopment::findOrFail($id);

        $data = $request->except(['banner', 'image']);

        // Generate unique slug from title
        $slug = Str::slug($request->title);

        $originalSlug = $slug;
        $count = 1;

        while (
            Sampledevelopment::where('add_info_1', $slug)
                ->where('id', '!=', $id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count++;
        }

        $data['add_info_1'] = $slug;

        if ($request->hasFile('banner')) {

            if (
                $sampledevelopment->banner &&
                File::exists(public_path($sampledevelopment->banner))
            ) {
                File::delete(public_path($sampledevelopment->banner));
            }

            $data['banner'] = $this->fileUpload(
                $request,
                'banner',
                '/uploads/sampledevelopment/'
            );
        }

        if ($request->hasFile('image')) {

            if (
                $sampledevelopment->image &&
                File::exists(public_path($sampledevelopment->image))
            ) {
                File::delete(public_path($sampledevelopment->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/sampledevelopment/'
            );
        }

        $sampledevelopment->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampledevelopment,
            'status' => 1,
            'message' => 'Sampledevelopment updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $sampledevelopment = Sampledevelopment::findOrFail($id);

        if ($sampledevelopment->banner &&
            File::exists(public_path($sampledevelopment->banner))) {

            File::delete(public_path($sampledevelopment->banner));
        }

        if ($sampledevelopment->image &&
            File::exists(public_path($sampledevelopment->image))) {

            File::delete(public_path($sampledevelopment->image));
        }

        $sampledevelopment->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sampledevelopment deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title' => 'nullable|string|max:255',

                'short_description' => 'nullable|string',

                'description' => 'nullable|string',

                'banner' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

                'serial' => 'nullable|string|max:256',

                'status' => 'nullable|in:1,2',
            ]
        );
    }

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
