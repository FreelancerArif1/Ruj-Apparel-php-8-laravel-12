<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sastainabilitypage;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Laravel\Facades\Image;

class SastainabilitypageController extends Controller
{
    public function index()
    {
        return view('backend.pages.sastainabilitypage.index');
    }

    public function list(Request $request)
    {
        $data = Sastainabilitypage::query();

        $data->orderBy('id', 'desc');

        return DataTables::of($data)

            ->editColumn('background_image', function ($row) {
                if ($row->background_image) {
                    return '<img width="70" height="auto" src="' .
                        asset($row->background_image) . '">';
                }

                return '';
            })

            ->editColumn('main_title', function ($row) {
                return strip_tags($row->main_title);
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (\Helper::hasRight('sastainabilitypage.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sastainabilitypage/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                // if (\Helper::hasRight('sastainabilitypage.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/sastainabilitypage/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i>
                //     </a>';
                // }

                return $btn;
            })

            ->rawColumns(['background_image', 'action', 'main_title', 'commitment_title'])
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
            'background_image',
            'commitment_image',
        ]);

        // Multiple certification words
        $data['certifications_word'] = $this->formatCertificationWords(
            $request->certifications_word
        );

        // Background Image Upload
        if ($request->hasFile('background_image')) {
            $data['background_image'] = $this->fileUpload(
                $request,
                'background_image',
                '/uploads/sastainabilitypage/'
            );
        }

        // Commitment Image Upload
        if ($request->hasFile('commitment_image')) {
            $data['commitment_image'] = $this->fileUpload(
                $request,
                'commitment_image',
                '/uploads/sastainabilitypage/'
            );
        }

        $sastainabilitypage = Sastainabilitypage::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainabilitypage,
            'status' => 1,
            'message' => 'Sastainability Page added Successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $sastainabilitypage = Sastainabilitypage::findOrFail($id);

        return view(
            'backend.pages.sastainabilitypage.edit',
            compact('sastainabilitypage')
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

        $sastainabilitypage = Sastainabilitypage::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'background_image',
            'commitment_image',
        ]);

        // Multiple certification words
        $data['certifications_word'] = $this->formatCertificationWords(
            $request->certifications_word
        );

        // Background Image Upload
        if ($request->hasFile('background_image')) {

            if (
                $sastainabilitypage->background_image &&
                File::exists(public_path($sastainabilitypage->background_image))
            ) {
                File::delete(public_path($sastainabilitypage->background_image));
            }

            $data['background_image'] = $this->fileUpload(
                $request,
                'background_image',
                '/uploads/sastainabilitypage/'
            );
        }

        // Commitment Image Upload
        if ($request->hasFile('commitment_image')) {

            if (
                $sastainabilitypage->commitment_image &&
                File::exists(public_path($sastainabilitypage->commitment_image))
            ) {
                File::delete(public_path($sastainabilitypage->commitment_image));
            }

            $data['commitment_image'] = $this->fileUpload(
                $request,
                'commitment_image',
                '/uploads/sastainabilitypage/'
            );
        }

        $sastainabilitypage->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainabilitypage,
            'status' => 1,
            'message' => 'Sastainability Page updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $sastainabilitypage = Sastainabilitypage::findOrFail($id);

        // Delete Background Image
        if (
            $sastainabilitypage->background_image &&
            File::exists(public_path($sastainabilitypage->background_image))
        ) {
            File::delete(public_path($sastainabilitypage->background_image));
        }

        // Delete Commitment Image
        if (
            $sastainabilitypage->commitment_image &&
            File::exists(public_path($sastainabilitypage->commitment_image))
        ) {
            File::delete(public_path($sastainabilitypage->commitment_image));
        }

        $sastainabilitypage->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sastainability Page deleted successfully!',
        ], 200);
    }

    // Format certification words into comma-separated values
    protected function formatCertificationWords($words)
    {
        if (!$words) {
            return null;
        }

        $words = preg_split('/[,;\r\n]+/', $words);

        $words = array_filter(array_map('trim', $words));

        return implode(', ', array_unique($words));
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'main_title' => 'nullable|string',
                'main_description' => 'nullable|string',

                'background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

                'counting_box_1_title' => 'nullable|string|max:255',
                'counting_box_1_count' => 'nullable|string|max:255',

                'counting_box_2_title' => 'nullable|string|max:255',
                'counting_box_2_count' => 'nullable|string|max:255',

                'counting_box_3_title' => 'nullable|string|max:255',
                'counting_box_3_count' => 'nullable|string|max:255',

                'counting_box_4_title' => 'nullable|string|max:255',
                'counting_box_4_count' => 'nullable|string|max:255',

                'counting_box_5_title' => 'nullable|string|max:255',
                'counting_box_5_count' => 'nullable|string|max:255',

                'commitment_title' => 'nullable|string',
                'commitment_description' => 'nullable|string',

                'commitment_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

                'commitment_image_title' => 'nullable|string|max:255',
                'commitment_image_icon' => 'nullable|string|max:255',
                'commitment_image_description' => 'nullable|string|max:255',

                'certifications_up_title' => 'nullable|string|max:255',
                'certifications_bottom_title' => 'nullable|string|max:255',
                'certifications_word' => 'nullable|string',

                'partner_up_title' => 'nullable|string|max:255',
                'partner_bottom_title' => 'nullable|string',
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
