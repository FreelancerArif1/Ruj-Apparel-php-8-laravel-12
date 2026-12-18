<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Helper;
use App\Models\Strengthslider;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class StrengthsliderController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.strengthslider.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Strengthslider::query();

        $data->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="auto" src="' .
                        asset($row->image) . '">';
                }

                return '';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('strengthslider.edit')) {

                    $btn .= '<a title="Edit this item."
                        data-url="/admin/strengthslider/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                // if (Helper::hasRight('strengthslider.delete')) {

                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/strengthslider/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i></a>';
                // }

                return $btn;
            })

            ->rawColumns(['image', 'status', 'action', 'description'])
            ->make(true);
    }

    /**
     * Create.
     */
    public function create()
    {
        //
    }

    /**
     * Store.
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

        $data = $request->except([
            '_token',
            '_method',
            'image'
        ]);

        if ($request->hasFile('image')) {

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/strengthslider/'
            );
        }

        $strengthslider = Strengthslider::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $strengthslider,
            'status' => 1,
            'message' => 'Strength Slider added Successfully!',
        ], 200);
    }

    /**
     * Show.
     */
    public function show(string $id)
    {
        return 'Strength Slider';
    }

    /**
     * Edit.
     */
    public function edit(string $id)
    {
        $strengthslider = Strengthslider::findOrFail($id);

        return view(
            'backend.pages.strengthslider.edit',
            compact('strengthslider')
        );
    }

    /**
     * Update.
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

        $strengthslider = Strengthslider::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'image'
        ]);

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $strengthslider->image &&
                File::exists(public_path($strengthslider->image))
            ) {
                File::delete(public_path($strengthslider->image));
            }

            // Upload new image
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/strengthslider/'
            );
        }

        $strengthslider->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $strengthslider,
            'status' => 1,
            'message' => 'Strength Slider updated successfully!',
        ], 200);
    }

    /**
     * Delete.
     */
    public function destroy(string $id)
    {
        $strengthslider = Strengthslider::findOrFail($id);

        if (
            $strengthslider->image &&
            File::exists(public_path($strengthslider->image))
        ) {
            File::delete(public_path($strengthslider->image));
        }

        $strengthslider->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Strength Slider deleted successfully!',
        ], 200);
    }

    /**
     * Validation.
     */
    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title'       => 'nullable|string',
                'description' => 'nullable|string',
                'image'       => 'nullable|mimes:jpg,jpeg,png,webp|max:2048',
                'serial'      => 'required|string|max:256',
                'status'      => 'required|integer|in:1,2',
            ]
        );
    }

    /**
     * Image upload.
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
        Image::read($file)->save($full_path);

        return $folder . $filename;
    }
}
