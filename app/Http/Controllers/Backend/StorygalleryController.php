<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Storygallery;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Helper;

class StorygalleryController extends Controller
{
    public function index()
    {
        return view('backend.pages.storygallery.index');
    }

    public function list(Request $request)
    {
        $data = Storygallery::query();
        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="auto" src="' . asset($row->image) . '">';
                }

                return 'No Image';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {
                $btn = '';

                if (Helper::hasRight('storygallery.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/storygallery/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                if (Helper::hasRight('storygallery.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/storygallery/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i></a>';
                }

                return $btn;
            })

            ->rawColumns(['image', 'action'])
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

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/storygallery/'
            );
        }

        $storygallery = Storygallery::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $storygallery,
            'status' => 1,
            'message' => 'Story gallery added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'ddd';
    }

    public function edit(string $id)
    {
        $storygallery = Storygallery::findOrFail($id);

        return view(
            'backend.pages.storygallery.edit',
            compact('storygallery')
        );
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

        $storygallery = Storygallery::findOrFail($id);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete old image when a new image is uploaded.
            if (
                $storygallery->image &&
                File::exists(public_path($storygallery->image))
            ) {
                File::delete(public_path($storygallery->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/storygallery/'
            );
        }

        $storygallery->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $storygallery,
            'status' => 1,
            'message' => 'Story gallery updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $storygallery = Storygallery::findOrFail($id);

        if (
            $storygallery->image &&
            File::exists(public_path($storygallery->image))
        ) {
            File::delete(public_path($storygallery->image));
        }

        $storygallery->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Story gallery deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title'       => 'nullable|string',
                'description' => 'nullable|string',
                'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'serial'      => 'required|string|max:256',
                'status'      => 'required|in:1,2',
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

        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}
