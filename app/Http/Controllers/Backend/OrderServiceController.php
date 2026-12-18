<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Helper;
class OrderServiceController extends Controller
{
    /**
     * Display listing.
     */
    public function index()
    {
        return view('backend.pages.orderservice.index');
    }

    /**
     * DataTable list.
     */
    public function list(Request $request)
    {
        $data = OrderService::query();

        $data->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('orderservice.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/orderservice/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i></a>';
                }

                // if (Helper::hasRight('orderservice.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/orderservice/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i></a>';
                // }

                return $btn;
            })

            ->rawColumns(['status', 'action', 'title', 'description', 'icon'])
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

        $orderservice = OrderService::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $orderservice,
            'status' => 1,
            'message' => 'Order Service added Successfully!',
        ], 200);
    }

    /**
     * Show.
     */
    public function show(string $id)
    {
        return 'Order Service';
    }

    /**
     * Edit.
     */
    public function edit(string $id)
    {
        $orderservice = OrderService::findOrFail($id);

        return view(
            'backend.pages.orderservice.edit',
            compact('orderservice')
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

        $orderservice = OrderService::findOrFail($id);

        $data = $request->except(['_token', '_method']);

        $orderservice->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $orderservice,
            'status' => 1,
            'message' => 'Order Service updated successfully!',
        ], 200);
    }

    /**
     * Delete.
     */
    public function destroy(string $id)
    {
        $orderservice = OrderService::findOrFail($id);

        $orderservice->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Order Service deleted successfully!',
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
                'icon'        => 'nullable|string|max:256',
                'serial'      => 'required|string|max:256',
                'status'      => 'nullable|integer|in:1,2',
            ]
        );
    }
}
