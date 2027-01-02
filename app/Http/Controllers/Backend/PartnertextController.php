<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partnertext;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;

use Helper;


class PartnertextController extends Controller
{
    public function index()
    {
        return view('backend.pages.partnertext.index');
    }

    public function list(Request $request)
    {
        $data = Partnertext::query();

        $data->orderBy('serial', 'asc');

        return DataTables::of($data)

            ->editColumn('status', function ($row) {
                return $row->status == 1 ? 'Active' : 'Inactive';
            })

            ->addColumn('action', function ($row) {

                $btn = '';

                if (Helper::hasRight('partnertext.edit')) {
                    $btn .= '<a title="Edit this item."
                        data-url="/admin/partnertext/' . $row->id . '/edit"
                        class="edit_modal_show btn btn-sm btn-primary">
                        <i class="fa-solid fa-pencil"></i>
                    </a>';
                }

                // if (Helper::hasRight('partnertext.delete')) {
                //     $btn .= '<a title="Delete this item."
                //         class="ml-2 deleteBtn btn btn-sm btn-danger ms-1"
                //         data-url="/admin/partnertext/' . $row->id . '">
                //         <i class="fa fa-trash" aria-hidden="true"></i>
                //     </a>';
                // }

                return $btn;
            })

            ->rawColumns(['action', 'main_title'])
            ->make(true);
    }

    public function create()
    {
        //
    }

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

        // Store multiple certification words as comma-separated values
        $data['certifications_word'] = $this->formatCertificationWords(
            $request->certifications_word
        );

        $partnertext = Partnertext::create($data);

        return response()->json([
            'type' => 'success',
            'return' => $partnertext,
            'status' => 1,
            'message' => 'Partnertext added Successfully!',
        ], 200);
    }

    public function show(string $id)
    {
        return 'ddd';
    }

    public function edit(string $id)
    {
        $partnertext = Partnertext::findOrFail($id);

        return view(
            'backend.pages.partnertext.edit',
            compact('partnertext')
        );
    }

    public function update(Request $request, string $id)
    {
        $validator = $this->Validation($request);

        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $partnertext = Partnertext::findOrFail($id);

        $data = $request->except([
            '_token',
            '_method',
            'add_info_1',
            'add_info_2',
            'add_info_3',
        ]);

        // Store multiple certification words as comma-separated values
        $data['certifications_word'] = $this->formatCertificationWords(
            $request->certifications_word
        );

        $partnertext->update($data);

        return response()->json([
            'type' => 'success',
            'return' => $partnertext,
            'status' => 1,
            'message' => 'Partnertext updated successfully!',
        ], 200);
    }

    public function destroy(string $id)
    {
        $partnertext = Partnertext::findOrFail($id);

        $partnertext->delete();

        return response()->json([
            'type' => 'success',
            'status' => 1,
            'message' => 'Partnertext deleted successfully!',
        ], 200);
    }

    protected function Validation($request)
    {
        return Validator::make(
            $request->except(['_token', '_method']),
            [
                'main_title' => 'nullable|string',
                'main_description' => 'nullable|string',

                'box_1_title' => 'nullable|string|max:255',
                'box_1_icon' => 'nullable|string|max:255',
                'box_1_description' => 'nullable|string|max:255',

                'box_2_title' => 'nullable|string|max:255',
                'box_2_icon' => 'nullable|string|max:255',
                'box_2_description' => 'nullable|string|max:255',

                'box_3_title' => 'nullable|string|max:255',
                'box_3_icon' => 'nullable|string|max:255',
                'box_3_description' => 'nullable|string|max:255',

                'left_bottom_title' => 'nullable|string|max:255',
                'left_bottom_description' => 'nullable|string|max:255',

                'right_bottom_title' => 'nullable|string|max:255',
                'right_bottom_description' => 'nullable|string|max:255',

                'certifications_word' => 'nullable|string',

                'serial' => 'nullable|string|max:255',
                'status' => 'nullable|integer|in:1,2',
            ]
        );
    }

    protected function formatCertificationWords($words)
    {
        if (empty($words)) {
            return null;
        }

        $items = preg_split('/[,;\r\n]+/', $words);

        $items = array_map('trim', $items);

        $items = array_filter($items, function ($item) {
            return $item !== '';
        });

        $items = array_unique($items);

        return implode(', ', $items);
    }
}
