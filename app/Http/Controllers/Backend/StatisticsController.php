<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Statistics;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Helper;

class StatisticsController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.statistics.index');
    }

    /**
     * DataTable listing.
     */
    public function list(Request $request)
    {
        $data = Statistics::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('statistics.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/statistics/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                if (Helper::hasRight('statistics.delete')) {
                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/statistics/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                    </a>';
                }

                return $btn;
            })

            ->rawColumns(['action'])
            ->make(true);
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
            'counting',
            'serial',
            'status',
        ]);

        $statistics = Statistics::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $statistics,
            'status' => 1,
            'message' => 'Statistics added successfully!',
        ], 200);
    }

    /**
     * Display specified record.
     */
    public function show(string $id)
    {
        return redirect()->route('statistics.index');
    }

    /**
     * Edit record.
     */
    public function edit(string $id)
    {
        $statistics = Statistics::findOrFail($id);

        return view('backend.pages.statistics.edit', compact('statistics'));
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

        $statistics = Statistics::findOrFail($id);

        $data = $request->only([
            'title',
            'counting',
            'serial',
            'status',
        ]);

        $statistics->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $statistics,
            'status' => 1,
            'message' => 'Statistics updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $statistics = Statistics::findOrFail($id);

        $statistics->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Statistics deleted successfully!',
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
                'title'    => 'required|string|max:255',
                'counting' => 'required|string',
                'serial'   => 'required|string|max:256',
                'status'   => 'required|in:1,2',
            ]
        );
    }
}
