<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Servietitle;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;

class ServietitleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.pages.servietitles.index');
    }

    /**
     * DataTable list
     */
    public function list(Request $request)
    {
        $data = Servietitle::query();

        $data->latest('id');

        return DataTables::of($data)
            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit this item."
                    data-url="/admin/servietitles/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                // $btn .= '<a title="Delete this item."
                //     class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //     data-url="/admin/servietitles/' . $row->id . '">
                //     <i class="fa fa-trash" aria-hidden="true"></i>
                // </a>';

                return $btn;
            })

            ->rawColumns(['action', 'title', 'description'])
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
     * Store a newly created resource.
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

        $servietitle = Servietitle::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $servietitle,
            'status' => 1,
            'message' => 'Service Title added Successfully!',
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return 'ddd';
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $servietitle = Servietitle::findOrFail($id);

        return view(
            'backend.pages.servietitles.edit',
            ['servietitle' => $servietitle]
        );
    }

    /**
     * Update the specified resource.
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

        $servietitle = Servietitle::findOrFail($id);

        $data = $request->only([
            'title',
            'description',
        ]);

        $servietitle->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $servietitle,
            'status' => 1,
            'message' => 'Service Title updated successfully!',
        ], 200);
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $servietitle = Servietitle::findOrFail($id);

        if ($servietitle) {

            $servietitle->delete();

            return response()->json([
                'type' => 'success',
                'status' => 1,
                'message' => 'Service Title deleted successfully!',
            ], 200);

        } else {

            return response()->json([
                'type' => 'error',
                'status' => 0,
                'message' => 'Service Title not found',
            ], 200);
        }
    }

    /**
     * Validation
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