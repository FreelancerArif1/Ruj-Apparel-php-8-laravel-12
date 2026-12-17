<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Worldclasspartners;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class WorldclasspartnersController extends Controller
{
    public function index()
    {
        return view('backend.pages.worldclasspartners.index');
    }

    public function list(Request $request)
    {
        $data = Worldclasspartners::query();
        $data->orderBy('serial', 'asc');

        return DataTables::of($data)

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

                if (\Helper::hasRight('worldclasspartners.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/worldclasspartners/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (\Helper::hasRight('worldclasspartners.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/worldclasspartners/' . $row->id . '">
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

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {
            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/worldclasspartners/'
            );
        }

        $worldclasspartners = Worldclasspartners::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $worldclasspartners,
            'status' => 1,
            'message' => 'World Class Partner added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'World Class Partners';
    }

    public function edit(string $id)
    {
        $worldclasspartners = Worldclasspartners::findOrFail($id);

        return view(
            'backend.pages.worldclasspartners.edit',
            compact('worldclasspartners')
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

        $worldclasspartners = Worldclasspartners::findOrFail($id);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete old image when a new image is uploaded
            if (
                $worldclasspartners->image &&
                File::exists(public_path($worldclasspartners->image))
            ) {
                File::delete(public_path($worldclasspartners->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/worldclasspartners/'
            );
        }

        $worldclasspartners->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $worldclasspartners,
            'status' => 1,
            'message' => 'World Class Partner updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $worldclasspartners = Worldclasspartners::findOrFail($id);

        if (
            $worldclasspartners->image &&
            File::exists(public_path($worldclasspartners->image))
        ) {
            File::delete(public_path($worldclasspartners->image));
        }

        $worldclasspartners->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'World Class Partner deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title'  => 'nullable|string|max:255',
                'link'   => 'nullable|string',
                'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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
        $extension = strtolower($file->getClientOriginalExtension());

        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}
