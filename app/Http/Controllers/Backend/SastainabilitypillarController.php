<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sastainabilitypillar;
use Yajra\DataTables\DataTables;
use Helper;
use Illuminate\Support\Facades\Validator;

class SastainabilitypillarController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        return view('backend.pages.sastainabilitypillar.index');
    }

    public function list(Request $request)
    {
        $data = Sastainabilitypillar::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('icon', function ($row) {
                return '<i class="' . e($row->icon) . '"></i> ' . e($row->icon);
            })

            ->editColumn('first_description', function ($row) {
                return strip_tags($row->first_description);
            })

            ->editColumn('status', function ($row) {

                if ($row->status == 1) {
                    return 'Active';
                } else {
                    return 'Inactive';
                }

            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('sastainabilitypillar.edit')) {

                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sastainabilitypillar/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';

                }

                if (Helper::hasRight('sastainabilitypillar.delete')) {

                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/sastainabilitypillar/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';

                }

                return $btn;

            })

            ->rawColumns(['icon', 'status', 'action', 'icon'])
            ->make(true);
    }


    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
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
            'add_info_1',
            'add_info_2',
            'add_info_3',
        ]);

        $sastainabilitypillar = Sastainabilitypillar::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainabilitypillar,
            'status' => 1,
            'message' => 'Sastainability Pillar added Successfully!',
        ], 200);
    }


    /**
     * Display the specified resource.
     */

    public function show(string $id)
    {
        //
    }


    /**
     * Show the form for editing the specified resource.
     */

    public function edit(string $id)
    {
        $sastainabilitypillar = Sastainabilitypillar::findOrFail($id);

        return view(
            'backend.pages.sastainabilitypillar.edit',
            compact('sastainabilitypillar')
        );
    }


    /**
     * Update the specified resource in storage.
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

        $sastainabilitypillar = Sastainabilitypillar::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'add_info_1',
            'add_info_2',
            'add_info_3',
        ]);

        $sastainabilitypillar->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sastainabilitypillar,
            'status' => 1,
            'message' => 'Sastainability Pillar updated successfully!',
        ], 200);
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy(string $id)
    {
        $sastainabilitypillar = Sastainabilitypillar::findOrFail($id);

        $sastainabilitypillar->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sastainability Pillar deleted successfully!',
        ], 200);
    }


    /**
     * Validation
     */

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'title' => 'nullable|string|max:255',

                'icon' => 'nullable|string|max:255',

                'first_description' => 'nullable|string',

                'second_description' => 'nullable|string',

                'serial' => 'nullable|string|max:255',

                'status' => 'nullable|integer|in:1,2',
            ]
        );
    }
}
