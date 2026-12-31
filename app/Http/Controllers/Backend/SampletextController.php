<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sampletext;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Helper;
class SampletextController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.sampletext.index');
    }

    /**
     * DataTable listing.
     */
    public function list(Request $request)
    {
        $data = Sampletext::query()->latest();

        return DataTables::of($data)

            ->editColumn('main_title', function ($row) {
                return $row->main_title;
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('sampletext.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/sampletext/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                // if (Helper::hasRight('sampletext.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/sampletext/' . $row->id . '">
                //         <i class="fa fa-trash"></i></a>';
                // }

                return $btn;
            })

            ->rawColumns(['action', 'main_title'])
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

        $data = $request->except(['_token', '_method']);

        $sampletext = Sampletext::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampletext,
            'status' => 1,
            'message' => 'Sampletext added successfully!',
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
     * Show edit form.
     */
    public function edit(string $id)
    {
        $sampletext = Sampletext::findOrFail($id);

        return view(
            'backend.pages.sampletext.edit',
            compact('sampletext')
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

        $sampletext = Sampletext::findOrFail($id);

        $data = $request->except(['_token', '_method']);

        $sampletext->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $sampletext,
            'status' => 1,
            'message' => 'Sampletext updated successfully!',
        ], 200);
    }

    /**
     * Delete record.
     */
    public function destroy(string $id)
    {
        $sampletext = Sampletext::findOrFail($id);

        $sampletext->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Sampletext deleted successfully!',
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

                'turnaround_time_title' => 'nullable|string|max:255',
                'turnaround_time_icon' => 'nullable|string|max:255',
                'turnaround_time_count' => 'nullable|string|max:255',
                'turnaround_time_description' => 'nullable|string',

                'first_sample_title' => 'nullable|string|max:255',
                'first_sample_icon' => 'nullable|string|max:255',
                'first_sample_count' => 'nullable|string|max:255',
                'first_sample_description' => 'nullable|string',

                'fast_turnaround_title' => 'nullable|string|max:255',
                'fast_turnaround_icon' => 'nullable|string|max:255',
                'fast_turnaround_description' => 'nullable|string',

                'quality_assured_title' => 'nullable|string|max:255',
                'quality_assured_icon' => 'nullable|string|max:255',
                'quality_assured_description' => 'nullable|string',

                'production_ready_title' => 'nullable|string|max:255',
                'production_ready_icon' => 'nullable|string|max:255',
                'production_ready_description' => 'nullable|string',

                'sample_procces_1' => 'nullable|string|max:255',
                'sample_procces_2' => 'nullable|string|max:255',
                'sample_procces_3' => 'nullable|string|max:255',
                'sample_procces_4' => 'nullable|string|max:255',
                'sample_procces_5' => 'nullable|string|max:255',
            ]
        );
    }
}