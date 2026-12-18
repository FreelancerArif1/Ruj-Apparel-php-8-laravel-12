<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OrderTracking;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\DataTables;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Support\Facades\DB;


class OrderTrackingController extends Controller
{
    /**
     * Display listing
     */
    public function index()
    {
        return view('backend.pages.ordertracking.index');
    }

    /**
     * DataTable List
     */
    public function list(Request $request)
    {
        $data = OrderTracking::query();

        $data->orderBy('id', 'desc');

        return Datatables::of($data)

            ->editColumn('thumbnail', function ($row) {

                if ($row->thumbnail) {
                    return '<img width="60" src="' .
                        asset($row->thumbnail) . '">';
                }

                return '';
            })
            ->addColumn('delivery_date', function ($row) {
                return $row->delivery_date
                    ? \Carbon\Carbon::parse($row->delivery_date)->format('d M, Y')
                    : '-';
            })

            
            ->addColumn('homepage', function ($row) {
                if($row->homepage == 0){
                    return 'No';
                }else{
                    return 'Yes';
                }
            })
            ->addColumn('active', function ($row) {
                if($row->active == 2){
                    return 'Inactive';
                }else{
                    return 'Active';
                }
            })


            ->addColumn('progress', function ($row) {
                return $row->progress_percent . '%';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                $btn .= '<a title="Edit Order"
                    data-url="/admin/ordertracking/' . $row->id . '/edit"
                    class="edit_modal_show btn btn-sm btn-primary">
                    <i class="fa-solid fa-pencil"></i>
                </a>';

                return $btn;
            })

            ->rawColumns(['thumbnail', 'action'])
            ->make(true);
    }

    /**
     * Store Order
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

        $data = $request->except(['thumbnail']);
        $data['homepage'] = $request->boolean('homepage') ? 1 : 0;

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->fileUpload(
                $request,
                'thumbnail',
                '/uploads/order/'
            );
        }

        $tracking = DB::transaction(function () use ($data) {
            if ($data['homepage'] === 1) {
                OrderTracking::query()->update(['homepage' => 0]);
            }

            return OrderTracking::create($data);
        });

        return response()->json([
            'type' => 'success',
            'return' => $tracking,
            'status' => 1,
            'message' => 'Order Tracking Added Successfully!',
        ], 200);
    }

    /**
     * Edit Order
     */
    public function edit(string $id)
    {
        $ordertracking = OrderTracking::findOrFail($id);

        $stages = OrderTracking::stages();

        return view(
            'backend.pages.ordertracking.edit',
            compact('ordertracking', 'stages')
        );
    }

    /**
     * Update Order
     */
    public function update(Request $request, string $id)
    {
        $validator = $this->Validation($request, $id);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $tracking = OrderTracking::findOrFail($id);

        $data = $request->except(['thumbnail']);
        $data['homepage'] = $request->boolean('homepage') ? 1 : 0;

        if ($request->hasFile('thumbnail')) {
            if (
                $tracking->thumbnail &&
                File::exists(public_path($tracking->thumbnail))
            ) {
                File::delete(public_path($tracking->thumbnail));
            }

            $data['thumbnail'] = $this->fileUpload(
                $request,
                'thumbnail',
                '/uploads/order/'
            );
        }

        DB::transaction(function () use ($tracking, $data) {
            if ($data['homepage'] === 1) {
                OrderTracking::where('id', '!=', $tracking->id)
                    ->update(['homepage' => 0]);
            }

            $tracking->update($data);
        });

        return response()->json([
            'type' => 'success',
            'return' => $tracking->fresh(),
            'status' => 1,
            'message' => 'Order Tracking Updated Successfully!',
        ], 200);
    }

    /**
     * Delete Order
     */
    public function destroy(string $id)
    {
        $tracking = OrderTracking::findOrFail($id);

        if (
            $tracking->thumbnail &&
            File::exists(public_path($tracking->thumbnail))
        ) {
            File::delete(public_path($tracking->thumbnail));
        }

        $tracking->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Order Tracking Deleted Successfully!',
        ], 200);
    }

    /**
     * Validation
     */
    protected function Validation($request, $id = null)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'code' => 'required|string|max:100|unique:order_trackings,code,' . $id,
                'product' => 'nullable|string|max:255',
                'fabric' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:255',
                'size' => 'nullable|string|max:255',
                'delivery_date' => 'nullable|date',
                'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                'stage_index' => 'required|integer|between:0,6',
            ]
        );
    }

    /**
     * Image Upload
     */
    protected function fileUpload($request, $file_name, $folder)
    {
        if (!$request->hasFile($file_name)) {
            return null;
        }

        $file = $request->file($file_name);

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );

        $filename = uniqid() . '_' . time() . '.' . $extension;

        if (!file_exists(public_path($folder))) {
            mkdir(public_path($folder), 0777, true);
        }

        $full_path = public_path($folder . $filename);

        Image::read($file)->save($full_path);

        return $folder . $filename;
    }
}
