
@extends('backend.layouts.app')

@section('title', 'Order Tracking | ' . Helper::getSettings('application_name') ?? 'Livenza Group')

@section('content')

    <div class="bo-container">

        @if (Session::has('message'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('message') }}
            </div>
        @endif

        <div class="heading_button profile-heading">
            <div class="row">

                <div class="col-md-6">
                    <h1 style="margin: 0;padding-top: 5px;font-size: 18px;">
                        Order Tracking
                    </h1>
                </div>

                <div class="col-md-6 text-end">
                    <button class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#CreateModalOpen">
                        Add New
                    </button>
                </div>

            </div>
        </div>

        <div class="user-profile-details">

            <table id="dataTable" class="table table-bordered">

                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Order Code</th>
                        <!-- <th>Product</th> -->
                        <th>Delivery Date</th>
                        <th>Current Stage</th>
                        <th>Progress</th>
                        <th>Serial</th>
                        <th>Homepage</th>
                        <th>Active</th>
                        <th class="action_column">Action</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

    @include('backend.pages.ordertracking.modal')

    <script>
        $(document).ready(function() {

            $('#dataTable').DataTable({

                processing: true,
                serverSide: true,
                responsive: true,
                searching: false,

                columnDefs: [{
                    targets: -1,
                    className: 'action_column_td'
                }],

                buttons: [
                    'print',
                    'copy',
                    'excel',
                    'csv',
                    'pdf'
                ],

                ajax: {
                    url: "{{ route('admin.ordertracking.list') }}",
                    type: 'GET'
                },

                columns: [

                    {
                        data: 'thumbnail',
                        name: 'thumbnail'
                    },

                    {
                        data: 'code',
                        name: 'code'
                    },

                    // {
                    //     data: 'product',
                    //     name: 'product'
                    // },

                    {
                        data: 'delivery_date',
                        name: 'delivery_date'
                    },

                    {
                        data: 'status',
                        name: 'status'
                    },

                    {
                        data: 'progress',
                        name: 'progress'
                    },
                    {
                        data: 'serial',
                        name: 'serial'
                    },

                    {
                        data: 'homepage',
                        name: 'homepage'
                    },
                    {
                        data: 'active',
                        name: 'active'
                    },


                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }

                ]

            });

        });
    </script>

    <script src="{{ asset('/backend/js/') }}/action.js"></script>

@endsection
