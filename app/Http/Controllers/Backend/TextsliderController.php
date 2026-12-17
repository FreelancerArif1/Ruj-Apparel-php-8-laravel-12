<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Textslider;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Helper;

class TextsliderController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.textslider.index');
    }

    /**
     * DataTable listing.
     */
    public function list(Request $request)
    {
        $data = Textslider::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('imagel', function ($row) {
                if ($row->imagel) {
                    return '<img width="70" height="auto" src="' .
                        asset($row->imagel) . '">';
                }

                return '';
            })

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('textslider.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/textslider/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (Helper::hasRight('textslider.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/textslider/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';
                }

                return $btn;
            })

            ->rawColumns(['imagel', 'action'])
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

        $data = $request->only([
            'title',
            'link',
            'serial',
            'status',
        ]);

        if ($request->hasFile('imagel')) {
            $data['imagel'] = $this->fileUpload(
                $request,
                'imagel',
                '/uploads/textslider/'
            );
        }

        $textslider = Textslider::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $textslider,
            'status' => 1,
            'message' => 'Text Slider added successfully!',
        ], 200);
    }

    /**
     * Display specified record.
     */
    public function show(string $id)
    {
        return redirect()->route('textslider.index');
    }

    /**
     * Edit record.
     */
    public function edit(string $id)
    {
        $textslider = Textslider::findOrFail($id);

        return view('backend.pages.textslider.edit', [
            'textslider' => $textslider
        ]);
    }

    /**
     * Update record.
     */
    public function update(Request $request, string $id)
    {
        $textslider = Textslider::findOrFail($id);

        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $request->only([
            'title',
            'link',
            'serial',
            'status',
        ]);

        if ($request->hasFile('imagel')) {

            // Delete old image
            if (
                $textslider->imagel &&
                File::exists(public_path($textslider->imagel))
            ) {
                File::delete(public_path($textslider->imagel));
            }

            // Upload new image
            $data['imagel'] = $this->fileUpload(
                $request,
                'imagel',
                '/uploads/textslider/'
            );
        }

        $textslider->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $textslider,
            'status' => 1,
            'message' => 'Text Slider updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $textslider = Textslider::findOrFail($id);

        if ($textslider->imagel &&
            File::exists(public_path($textslider->imagel))) {

            File::delete(public_path($textslider->imagel));
        }

        $textslider->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Text Slider deleted successfully!',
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
                'title'  => 'required|string|max:255',
                'link'   => 'nullable|string|max:255',
                'serial' => 'required|string|max:256',
                'imagel' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'status' => 'required|in:1,2',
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

        // Upload image
        $file->move(public_path($folder), $filename);

        return $folder . $filename;
    }
}
