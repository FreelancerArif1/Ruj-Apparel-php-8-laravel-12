<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Giants;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Helper;
use Intervention\Image\Laravel\Facades\Image;

class GiantsController extends Controller
{
    public function index()
    {
        return view('backend.pages.giants.index');
    }

    public function list(Request $request)
    {
        $data = Giants::query();

        $data->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="auto" src="' .
                        asset($row->image) . '" alt="' . e($row->title) . '">';
                }

                return 'No Image';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('giants.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/giants/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (Helper::hasRight('giants.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/giants/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';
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

        $data = $request->except([
            '_token',
            '_method',
            'image',
            'add_info_1',
            'add_info_2',
            'add_info_3',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/giants/'
            );
        }

        $giants = Giants::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $giants,
            'status' => 1,
            'message' => 'Giants added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'ddd';
    }

    public function edit(string $id)
    {
        $giants = Giants::findOrFail($id);

        return view(
            'backend.pages.giants.edit',
            compact('giants')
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

        $giants = Giants::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'image',
            'add_info_1',
            'add_info_2',
            'add_info_3',
        ]);

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $giants->image &&
                File::exists(public_path($giants->image))
            ) {
                File::delete(public_path($giants->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/giants/'
            );
        }

        $giants->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $giants,
            'status' => 1,
            'message' => 'Giants updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $giants = Giants::findOrFail($id);

        if (
            $giants->image &&
            File::exists(public_path($giants->image))
        ) {
            File::delete(public_path($giants->image));
        }

        $giants->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Giants deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'title' => 'nullable|string|max:255',
                'link' => 'nullable|string|max:255',
                'serial' => 'nullable|string|max:255',
                'status' => 'nullable|integer|in:1,2',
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
