<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trackingimage;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Helper;

class TrackingimageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.pages.trackingimage.index');
    }

    /**
     * DataTable list
     */
    public function list(Request $request)
    {
        $data = Trackingimage::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="auto" src="' . asset($row->image) . '">';
                }

                return '';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('trackingimage.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/trackingimage/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (Helper::hasRight('trackingimage.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/trackingimage/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';
                }

                return $btn;
            })

            ->rawColumns(['image', 'status', 'action'])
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
     * Store a newly created resource.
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

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/trackingimage/'
            );
        }

        $trackingimage = Trackingimage::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingimage,
            'status' => 1,
            'message' => 'Tracking image added successfully!',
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
        $trackingimage = Trackingimage::findOrFail($id);

        return view(
            'backend.pages.trackingimage.edit',
            compact('trackingimage')
        );
    }

    /**
     * Update the specified resource.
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

        $trackingimage = Trackingimage::findOrFail($id);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $trackingimage->image &&
                File::exists(public_path($trackingimage->image))
            ) {
                File::delete(public_path($trackingimage->image));
            }

            // Upload new image
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/trackingimage/'
            );
        }

        $trackingimage->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingimage,
            'status' => 1,
            'message' => 'Tracking image updated successfully!',
        ], 200);
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $trackingimage = Trackingimage::findOrFail($id);

        if ($trackingimage) {

            // Delete image from public folder
            if (
                $trackingimage->image &&
                File::exists(public_path($trackingimage->image))
            ) {
                File::delete(public_path($trackingimage->image));
            }

            $trackingimage->delete();

            return response()->json([
                'type' => 'success',
                'status' => 1,
                'message' => 'Tracking image deleted successfully!',
            ], 200);
        }

        return response()->json([
            'type' => 'error',
            'status' => 0,
            'message' => 'Tracking image not found!',
        ], 200);
    }

    /**
     * Validation
     */
    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title' => 'nullable|string',
                'description' => 'nullable|string',
                'image' => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                'serial' => 'nullable|string|max:256',
                'status' => 'required|integer|in:1,2',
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
        $image_extensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($extension, $image_extensions)) {

            Image::read($file)->save($full_path);

        } else {
            return null;
        }

        return $folder . $filename;
    }
}
