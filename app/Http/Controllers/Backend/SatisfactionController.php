<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Satisfaction;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Helper;

class SatisfactionController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.satisfaction.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Satisfaction::query();

        $data->orderBy('serial', 'asc');

        return Datatables::of($data)

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('satisfaction.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/satisfaction/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                // if (Helper::hasRight('satisfaction.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/satisfaction/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i>
                //     </a>';
                // }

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
     * Store new satisfaction.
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

            'on_time_delevery_title',
            'on_time_delevery_count',

            'quality_acceptance_title',
            'quality_acceptance_count',

            'happy_partner_title',
            'happy_partner_count',

            'delivered_title',
            'delivered_count',

            'serial',
            'status',
        ]);

        $satisfaction = Satisfaction::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $satisfaction,
            'status' => 1,
            'message' => 'Satisfaction added Successfully!',
        ], 200);
    }

    /**
     * Display specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show edit form.
     */
    public function edit(string $id)
    {
        $satisfaction = Satisfaction::findOrFail($id);

        return view('backend.pages.satisfaction.edit', compact('satisfaction'));
    }

    /**
     * Update satisfaction.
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

        $satisfaction = Satisfaction::findOrFail($id);

        $data = $request->only([
            'title',
            'description',

            'on_time_delevery_title',
            'on_time_delevery_count',

            'quality_acceptance_title',
            'quality_acceptance_count',

            'happy_partner_title',
            'happy_partner_count',

            'delivered_title',
            'delivered_count',

            'serial',
            'status',
        ]);

        $satisfaction->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $satisfaction,
            'status' => 1,
            'message' => 'Satisfaction updated successfully!',
        ], 200);
    }

    /**
     * Delete satisfaction.
     */
    public function destroy(string $id)
    {
        $satisfaction = Satisfaction::findOrFail($id);

        $satisfaction->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Satisfaction deleted successfully!',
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
                'title' => 'nullable|string',
                'description' => 'nullable|string',

                'on_time_delevery_title' => 'nullable|string|max:255',
                'on_time_delevery_count' => 'nullable|string|max:255',

                'quality_acceptance_title' => 'nullable|string|max:255',
                'quality_acceptance_count' => 'nullable|string|max:255',

                'happy_partner_title' => 'nullable|string|max:255',
                'happy_partner_count' => 'nullable|string|max:255',

                'delivered_title' => 'nullable|string|max:255',
                'delivered_count' => 'nullable|string|max:255',

                'serial' => 'nullable|string|max:255',
                'status' => 'nullable|integer|in:1,2',
            ]
        );
    }
}