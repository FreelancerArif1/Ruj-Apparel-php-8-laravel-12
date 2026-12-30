<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sampleimage;
use App\Models\Sampledevelopment;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;
use Helper;
use Illuminate\Support\Str;
class SampleimageController extends Controller
{
    public function index()
    {
            $sampledevelopments = Sampledevelopment::where('status', 1)
        ->orderBy('serial', 'asc')
        ->get();
        return view('backend.pages.sampleimage.index', compact('sampledevelopments'));
    }

    public function list(Request $request)
    {
        $data = Sampleimage::query()
            ->leftJoin('sampledevelopments', 'sampleimages.sampledevelopment_id', '=', 'sampledevelopments.id')
            ->select(
                'sampleimages.*',
                'sampledevelopments.title as sampledevelopment_title'
            )
            ->orderBy('sampleimages.serial', 'asc');

        return DataTables::of($data)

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

                if (Helper::hasRight('sampleimage.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sampleimage/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                if (Helper::hasRight('sampleimage.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/sampleimage/' . $row->id . '">
                        <i class="fa fa-trash"></i></a>';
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
                '/uploads/sampleimage/'
            );
        }

        $sampleimage = Sampleimage::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampleimage,
            'status' => 1,
            'message' => 'Sample image added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'Sample image';
    }

    public function edit(string $id)
    {
        $sampleimage = Sampleimage::findOrFail($id);

        $sampledevelopments = Sampledevelopment::where('status', 1)
            ->orderBy('serial', 'asc')
            ->get();

        return view('backend.pages.sampleimage.edit', compact(
            'sampleimage',
            'sampledevelopments'
        ));
    }
    public function update(Request $request, string $id)
    {
        $sampleimage = Sampleimage::findOrFail($id);

        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->except(['image']);

        if ($request->hasFile('image')) {

            // Delete old image
            if (
                $sampleimage->image &&
                File::exists(public_path($sampleimage->image))
            ) {
                File::delete(public_path($sampleimage->image));
            }

            $data['image'] = $this->fileUpload(
                $request,
                'image',
                '/uploads/sampleimage/'
            );
        }

        $sampleimage->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampleimage,
            'status' => 1,
            'message' => 'Sample image updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $sampleimage = Sampleimage::findOrFail($id);

        if (
            $sampleimage->image &&
            File::exists(public_path($sampleimage->image))
        ) {
            File::delete(public_path($sampleimage->image));
        }

        $sampleimage->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sample image deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'sampledevelopment_id' => 'required|exists:sampledevelopments,id',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'serial' => 'required|string|max:256',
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
        $extension = strtolower($file->getClientOriginalExtension());

        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $full_path = public_path($folder . $filename);

        Image::read($file)->save($full_path);

        return $folder . $filename;
    }
}