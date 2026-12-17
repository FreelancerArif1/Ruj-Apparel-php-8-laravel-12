<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Aboutcount;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class AboutcountController extends Controller
{
    public function index()
    {
        return view('backend.pages.aboutcount.index');
    }

    public function list(Request $request)
    {
        $data = Aboutcount::query()->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('suffix', function ($row) {
                return $row->suffix;
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {
                $btn = '';

                if (\Helper::hasRight('aboutcount.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/aboutcount/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (\Helper::hasRight('aboutcount.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/aboutcount/' . $row->id . '">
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
                '/uploads/aboutcount/'
            );
        }

        $aboutcount = Aboutcount::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $aboutcount,
            'status' => 1,
            'message' => 'About Count added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'About Count';
    }

    public function edit(string $id)
    {
        $aboutcount = Aboutcount::findOrFail($id);

        return view('backend.pages.aboutcount.edit', compact('aboutcount'));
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

        $aboutcount = Aboutcount::findOrFail($id);

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete the previous image
            if ($aboutcount->image && File::exists(public_path($aboutcount->image))) {
                File::delete(public_path($aboutcount->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/aboutcount/'
            );
        }

        $aboutcount->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $aboutcount,
            'status' => 1,
            'message' => 'About Count updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $aboutcount = Aboutcount::findOrFail($id);

        if ($aboutcount->image && File::exists(public_path($aboutcount->image))) {
            File::delete(public_path($aboutcount->image));
        }

        $aboutcount->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'About Count deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title'  => 'nullable|string|max:255',
                'count'  => 'nullable|string|max:255',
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
