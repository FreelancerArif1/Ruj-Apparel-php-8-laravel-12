<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Approach;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Helper;

class ApproachController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.approach.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Approach::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('image', function ($row) {
                if ($row->image) {
                    return '<img width="70" height="auto" src="' . asset($row->image) . '">';
                }

                return 'No Image';
            })
            ->editColumn('title', function ($row) {
                return $row->title;
            })
            ->editColumn('description', function ($row) {
                return $row->description;
            })
            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {
                $btn = '';

                if (Helper::hasRight('approach.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/approach/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                if (Helper::hasRight('approach.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/approach/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i></a>';
                }

                return $btn;
            })

            ->rawColumns(['image', 'action', 'title', 'description'])
            ->make(true);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        //
    }

    /**
     * Store new approach.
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
                '/uploads/approach/'
            );
        }

        $approach = Approach::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $approach,
            'status' => 1,
            'message' => 'Approach added successfully!',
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
        $approach = Approach::findOrFail($id);

        return view(
            'backend.pages.approach.edit',
            compact('approach')
        );
    }

    /**
     * Update approach.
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

        $approach = Approach::findOrFail($id);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete previous image.
            if (
                $approach->image &&
                File::exists(public_path($approach->image))
            ) {
                File::delete(public_path($approach->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/approach/'
            );
        }

        $approach->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $approach,
            'status' => 1,
            'message' => 'Approach updated successfully!',
        ], 200);
    }

    /**
     * Delete approach.
     */
    public function destroy(string $id)
    {
        $approach = Approach::findOrFail($id);

        if (
            $approach->image &&
            File::exists(public_path($approach->image))
        ) {
            File::delete(public_path($approach->image));
        }

        $approach->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Approach deleted successfully!',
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
                'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'serial'      => 'required|string|max:256',
                'status'      => 'required|in:1,2',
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

        $filename = uniqid() . '_' . time() . '.' . $extension;

        // Create upload folder if not exists.
        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}
