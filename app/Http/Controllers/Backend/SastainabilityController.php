<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sastainability;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SastainabilityController extends Controller
{
    public function index()
    {
        return view('backend.pages.sastainability.index');
    }

    public function list(Request $request)
    {
        $data = Sastainability::query()->latest('id');

        return DataTables::of($data)

            ->editColumn('background_image', function ($row) {
                if ($row->background_image) {
                    return '<img width="70" height="50" style="object-fit:cover" src="' .
                        asset($row->background_image) . '">';
                }

                return 'No Image';
            })

            ->editColumn('main_title', function ($row) {
                return Str::limit(strip_tags($row->main_title), 50);
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (\Helper::hasRight('sastainability.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sastainability/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                // if (\Helper::hasRight('sastainability.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/sastainability/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i>
                //     </a>';
                // }

                return $btn;
            })

            ->rawColumns(['background_image', 'action', 'main_title'])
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
            'background_image',
            'video',
            'video_image',
            'slug',
        ]);

        // Unique slug from main_title
        $data['slug'] = $this->generateUniqueSlug($request->main_title);

        // Background Image
        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->fileUpload(
                $request,
                'background_image',
                '/uploads/sastainability/'
            );
        }

        // Video
        if ($request->hasFile('video')) {
            $data['video'] = $this->fileUpload(
                $request,
                'video',
                '/uploads/sastainability/'
            );
        }

        // Video Image
        if ($request->hasFile('video_image')) {
            $data['video_image'] = $this->fileUpload(
                $request,
                'video_image',
                '/uploads/sastainability/'
            );
        }

        $sastainability = Sastainability::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainability,
            'status' => 1,
            'message' => 'Sastainability added successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $sastainability = Sastainability::findOrFail($id);

        return view(
            'backend.pages.sastainability.edit',
            compact('sastainability')
        );
    }

    public function update(Request $request, string $id)
    {
        $sastainability = Sastainability::findOrFail($id);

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
            'background_image',
            'video',
            'video_image',
            'slug',
        ]);

        // Update unique slug from main_title
        $data['slug'] = $this->generateUniqueSlug(
            $request->main_title,
            $sastainability->id
        );

        // Background Image
        if ($request->hasFile('background_image')) {

            if (
                $sastainability->background_image &&
                File::exists(public_path($sastainability->background_image))
            ) {
                File::delete(public_path($sastainability->background_image));
            }

            $data['background_image'] = $this->fileUpload(
                $request,
                'background_image',
                '/uploads/sastainability/'
            );
        }

        // Video
        if ($request->hasFile('video')) {

            if (
                $sastainability->video &&
                File::exists(public_path($sastainability->video))
            ) {
                File::delete(public_path($sastainability->video));
            }

            $data['video'] = $this->fileUpload(
                $request,
                'video',
                '/uploads/sastainability/'
            );
        }

        // Video Image
        if ($request->hasFile('video_image')) {

            if (
                $sastainability->video_image &&
                File::exists(public_path($sastainability->video_image))
            ) {
                File::delete(public_path($sastainability->video_image));
            }

            $data['video_image'] = $this->fileUpload(
                $request,
                'video_image',
                '/uploads/sastainability/'
            );
        }

        $sastainability->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainability,
            'status' => 1,
            'message' => 'Sastainability updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $sastainability = Sastainability::findOrFail($id);

        $files = [
            $sastainability->background_image,
            $sastainability->video,
            $sastainability->video_image,
        ];

        foreach ($files as $file) {
            if ($file && File::exists(public_path($file))) {
                File::delete(public_path($file));
            }
        }

        $sastainability->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sastainability deleted successfully!',
        ], 200);
    }

    // Generate unique slug
    protected function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);

        if (empty($slug)) {
            $slug = 'sastainability';
        }

        $originalSlug = $slug;
        $counter = 1;

        while (
            Sastainability::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'main_title' => 'nullable|string',
                'main_description' => 'nullable|string',

                'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',

                'video_title' => 'nullable|string|max:255',
                'video' => 'nullable|mimes:mp4,mov,avi,webm,mkv|max:200000',
                'video_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:5120',

                'box_1_title' => 'nullable|string|max:255',
                'box_1_icon' => 'nullable|string|max:255',
                'box_1_description' => 'nullable|string|max:255',

                'box_2_title' => 'nullable|string|max:255',
                'box_2_icon' => 'nullable|string|max:255',
                'box_2_description' => 'nullable|string|max:255',

                'box_3_title' => 'nullable|string|max:255',
                'box_3_icon' => 'nullable|string|max:255',
                'box_3_description' => 'nullable|string|max:255',

                'box_4_title' => 'nullable|string|max:255',
                'box_4_icon' => 'nullable|string|max:255',
                'box_4_description' => 'nullable|string|max:255',

                'box_bellow_title_1' => 'nullable|string|max:255',
                'box_bellow_title_2' => 'nullable|string|max:255',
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