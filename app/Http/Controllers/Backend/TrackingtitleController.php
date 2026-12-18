<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trackingtitle;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;

class TrackingtitleController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.trackingtitles.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Trackingtitle::query();

        $data->latest('id');

        return DataTables::of($data)

            ->editColumn('image_1', function ($row) {
                return $row->image_1
                    ? '<img width="70" src="' . asset($row->image_1) . '">'
                    : '';
            })

            ->editColumn('image_2', function ($row) {
                return $row->image_2
                    ? '<img width="70" src="' . asset($row->image_2) . '">'
                    : '';
            })

            ->editColumn('image_3', function ($row) {
                return $row->image_3
                    ? '<img width="70" src="' . asset($row->image_3) . '">'
                    : '';
            })

            ->editColumn('image_4', function ($row) {
                return $row->image_4
                    ? '<img width="70" src="' . asset($row->image_4) . '">'
                    : '';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/trackingtitle/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                // $btn .= '<a title="Delete this item."
                //     class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //     data-url="/admin/trackingtitle/' . $row->id . '">
                //     <i class="fa fa-trash" aria-hidden="true"></i>
                // </a>';

                return $btn;
            })

            ->rawColumns([
                'image_1',
                'image_2',
                'image_3',
                'image_4',
                'title',
                'description',
                'action'
            ])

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

        $data = $request->only([
            'title',
            'description',
        ]);

        // Upload images
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $image) {

            if ($request->hasFile($image)) {
                $data[$image] = $this->fileUpload(
                    $request,
                    $image,
                    '/uploads/trackingtitle/'
                );
            }
        }

        $trackingtitle = Trackingtitle::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingtitle,
            'status' => 1,
            'message' => 'Tracking Title added Successfully!',
        ], 200);
    }

    /**
     * Show.
     */
    public function show(string $id)
    {
        return 'ddd';
    }

    /**
     * Edit.
     */
    public function edit(string $id)
    {
        $trackingtitle = Trackingtitle::findOrFail($id);

        return view(
            'backend.pages.trackingtitles.edit',
            ['trackingtitle' => $trackingtitle]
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

        $trackingtitle = Trackingtitle::findOrFail($id);

        $data = $request->only([
            'title',
            'description',
        ]);

        // Update images
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $image) {

            if ($request->hasFile($image)) {

                // Delete old image
                if (
                    $trackingtitle->$image &&
                    File::exists(public_path($trackingtitle->$image))
                ) {
                    File::delete(public_path($trackingtitle->$image));
                }

                // Upload new image
                $data[$image] = $this->fileUpload(
                    $request,
                    $image,
                    '/uploads/trackingtitle/'
                );
            }
        }

        $trackingtitle->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingtitle,
            'status' => 1,
            'message' => 'Tracking Title updated successfully!',
        ], 200);
    }

    /**
     * Delete.
     */
    public function destroy(string $id)
    {
        $trackingtitle = Trackingtitle::findOrFail($id);

        // Delete all uploaded images
        foreach (['image_1', 'image_2', 'image_3', 'image_4'] as $image) {

            if (
                $trackingtitle->$image &&
                File::exists(public_path($trackingtitle->$image))
            ) {
                File::delete(public_path($trackingtitle->$image));
            }
        }

        $trackingtitle->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Tracking Title deleted successfully!',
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

                'image_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'image_4' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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

        $extension = strtolower($file->getClientOriginalExtension());

        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}