<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallerytext;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Helper;

class GallerytextController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.gallerytext.index');
    }

    /**
     * DataTable listing.
     */
    public function list(Request $request)
    {
        $data = Gallerytext::query()->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('gallerytext.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/gallerytext/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                // if (Helper::hasRight('gallerytext.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/gallerytext/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i>
                //     </a>';
                // }

                return $btn;
            })

            ->rawColumns(['status', 'action', 'main_title', 'main_description'])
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
            '_token',
            '_method',
            'slug',
        ]);

        // Automatically generate unique slug from main_title
        $data['slug'] = $this->generateUniqueSlug($request->main_title);

        $gallerytext = Gallerytext::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $gallerytext,
            'status' => 1,
            'message' => 'Gallerytext added Successfully!',
        ], 200);
    }

    /**
     * Display specified record.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Edit record.
     */
    public function edit(string $id)
    {
        $gallerytext = Gallerytext::findOrFail($id);

        return view(
            'backend.pages.gallerytext.edit',
            compact('gallerytext')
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

        $gallerytext = Gallerytext::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'slug',
        ]);

        // Automatically generate unique slug from main_title
        $data['slug'] = $this->generateUniqueSlug(
            $request->main_title,
            $gallerytext->id
        );

        $gallerytext->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $gallerytext,
            'status' => 1,
            'message' => 'Gallerytext updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $gallerytext = Gallerytext::findOrFail($id);

        $gallerytext->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Gallerytext deleted successfully!',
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
                'main_title' => 'nullable|string',
                'main_description' => 'nullable|string',

                'globalpresence_tile' => 'nullable|string|max:255',
                'globalpresence_icon' => 'nullable|string|max:255',
                'globalpresence_description' => 'nullable|string|max:255',

                'peoplefirst_tile' => 'nullable|string|max:255',
                'peoplefirst_icon' => 'nullable|string|max:255',
                'peoplefirst_description' => 'nullable|string|max:255',

                'inspiredspaces_tile' => 'nullable|string|max:255',
                'inspiredspaces_icon' => 'nullable|string|max:255',
                'inspiredspaces_description' => 'nullable|string|max:255',

                'globaloffices_tile' => 'nullable|string|max:255',
                'globaloffices_icon' => 'nullable|string|max:255',
                'globaloffices_description' => 'nullable|string|max:255',

                'teammembers_tile' => 'nullable|string|max:255',
                'teammembers_icon' => 'nullable|string|max:255',
                'teammembers_description' => 'nullable|string|max:255',

                'showrooms_tile' => 'nullable|string|max:255',
                'showrooms_icon' => 'nullable|string|max:255',
                'showrooms_description' => 'nullable|string|max:255',

                'purpose_tile' => 'nullable|string|max:255',
                'purpose_icon' => 'nullable|string|max:255',
                'purpose_description' => 'nullable|string|max:255',

                'serial' => 'required|integer',
                'status' => 'nullable|integer',
            ]
        );
    }

    /**
     * Generate unique slug.
     */
    protected function generateUniqueSlug($title, $ignoreId = null)
    {
        $slug = Str::slug($title);

        if (empty($slug)) {
            $slug = 'gallerytext';
        }

        $originalSlug = $slug;
        $counter = 1;

        while (
            Gallerytext::where('slug', $slug)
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
}