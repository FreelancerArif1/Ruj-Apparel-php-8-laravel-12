<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Helper;
use App\Models\Strength;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;

class StrengthController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.strength.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = Strength::query();

        $data->orderBy('id', 'desc');

        return DataTables::of($data)

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('strength.edit')) {

                    $btn .= '<a title="Edit this item."
                        data-url="/admin/strength/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                if (Helper::hasRight('strength.delete')) {

                    $btn .= '<a title="Delete this item."
                        class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                        data-url="/admin/strength/' . $row->id . '">
                        <i class="fa fa-trash" aria-hidden="true"></i></a>';
                }

                return $btn;
            })

            ->rawColumns(['action', 'title', 'description'])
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
     * Store.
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

        $strength = Strength::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $strength,
            'status' => 1,
            'message' => 'Strength added Successfully!',
        ], 200);
    }

    /**
     * Show.
     */
    public function show(string $id)
    {
        return 'Strength';
    }

    /**
     * Edit.
     */
    public function edit(string $id)
    {
        $strength = Strength::findOrFail($id);

        return view(
            'backend.pages.strength.edit',
            compact('strength')
        );
    }

    /**
     * Update.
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

        $strength = Strength::findOrFail($id);

        $data = $request->except(['_token', '_method']);

        $strength->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $strength,
            'status' => 1,
            'message' => 'Strength updated successfully!',
        ], 200);
    }

    /**
     * Delete.
     */
    public function destroy(string $id)
    {
        $strength = Strength::findOrFail($id);

        $strength->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Strength deleted successfully!',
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
            ]
        );
    }
}
