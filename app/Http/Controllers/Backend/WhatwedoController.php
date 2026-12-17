<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Whatwedo;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Helper;

class WhatwedoController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.whatwedo.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Whatwedo::query();

        return Datatables::of($data)
            ->editColumn('title', function ($row) {
                return $row->title;
            })

            ->editColumn('image_1', function ($row) {
                return $this->showImage($row->image_1);
            })

            ->editColumn('image_2', function ($row) {
                return $this->showImage($row->image_2);
            })

            ->editColumn('image_3', function ($row) {
                return $this->showImage($row->image_3);
            })

            ->editColumn('image_4', function ($row) {
                return $this->showImage($row->image_4);
            })

            ->addColumn('action', function ($row) {
                $btn = '';

                if (Helper::hasRight('whatwedo.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/whatwedo/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                // if (Helper::hasRight('whatwedo.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/whatwedo/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i></a>';
                // }

                return $btn;
            })

            ->rawColumns([
                'image_1',
                'image_2',
                'image_3',
                'image_4',
                'title',
                'action'
            ])
            ->make(true);
    }

    /**
     * Display image in DataTable.
     */
    protected function showImage($image)
    {
        if ($image) {
            return '<img width="70" height="auto" src="' . asset($image) . '">';
        }

        return 'No Image';
    }

    /**
     * Show create form.
     */
    public function create()
    {
        //
    }

    /**
     * Store new record.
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
            'image_1',
            'image_2',
            'image_3',
            'image_4'
        ]);

        $imageFields = [
            'image_1',
            'image_2',
            'image_3',
            'image_4'
        ];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $data[$field] = $this->fileUpload(
                    $request,
                    $field,
                    '/uploads/whatwedo/'
                );
            }
        }

        $whatwedo = Whatwedo::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $whatwedo,
            'status' => 1,
            'message' => 'What We Do added successfully!',
        ], 200);
    }

    /**
     * Display specified resource.
     */
    public function show(string $id)
    {
        return 'ddd';
    }

    /**
     * Show edit form.
     */
    public function edit(string $id)
    {
        $whatwedo = Whatwedo::findOrFail($id);

        return view(
            'backend.pages.whatwedo.edit',
            compact('whatwedo')
        );
    }

    /**
     * Update record.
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

        $whatwedo = Whatwedo::findOrFail($id);

        $imageFields = [
            'image_1',
            'image_2',
            'image_3',
            'image_4'
        ];

        $data = $request->except($imageFields);

        foreach ($imageFields as $field) {

            if ($request->hasFile($field)) {

                // Delete old image only when a new image is uploaded.
                if (
                    $whatwedo->$field &&
                    File::exists(public_path($whatwedo->$field))
                ) {
                    File::delete(public_path($whatwedo->$field));
                }

                $data[$field] = $this->fileUpload(
                    $request,
                    $field,
                    '/uploads/whatwedo/'
                );
            }
        }

        $whatwedo->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $whatwedo,
            'status' => 1,
            'message' => 'What We Do updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $whatwedo = Whatwedo::findOrFail($id);

        $imageFields = [
            'image_1',
            'image_2',
            'image_3',
            'image_4'
        ];

        foreach ($imageFields as $field) {
            if (
                $whatwedo->$field &&
                File::exists(public_path($whatwedo->$field))
            ) {
                File::delete(public_path($whatwedo->$field));
            }
        }

        $whatwedo->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'What We Do deleted successfully!',
        ], 200);
    }

    /**
     * Validation rules.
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
     * Upload image.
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

        // Create folder if not exists.
        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}
