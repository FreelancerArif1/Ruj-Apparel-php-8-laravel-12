<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trackingtitle;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;

class TrackingtitleController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.trackingtitles.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Trackingtitle::query();

        $data->latest('id');

        return DataTables::of($data)

            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/trackingtitle/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                $btn .= '<a title="Delete this item."
                    class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                    data-url="/admin/trackingtitle/' . $row->id . '">
                    <i class="fa fa-trash" aria-hidden="true"></i>
                </a>';

                return $btn;
            })

            ->rawColumns(['action', 'title', 'description'])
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

        $data = $request->only([
            'title',
            'description',
        ]);

        $trackingtitle = Trackingtitle::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingtitle,
            'status' => 1,
            'message' => 'Tracking Title added Successfully!',
        ], 200);
    }

    /**
     * Display specified record.
     */
    public function show(string $id)
    {
        return 'ddd';
    }

    /**
     * Edit record.
     */
    public function edit(string $id)
    {
        $trackingtitle = Trackingtitle::findOrFail($id);

        return view(
            'backend.pages.trackingtitles.edit',
            ['trackingtitle' => $trackingtitle]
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

        $trackingtitle = Trackingtitle::findOrFail($id);

        $data = $request->only([
            'title',
            'description',
        ]);

        $trackingtitle->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $trackingtitle,
            'status' => 1,
            'message' => 'Tracking Title updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $trackingtitle = Trackingtitle::findOrFail($id);

        $trackingtitle->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Tracking Title deleted successfully!',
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
                'title'       => 'nullable|string',
                'description' => 'nullable|string',
            ]
        );
    }
}