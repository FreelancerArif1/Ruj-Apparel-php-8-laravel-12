@extends('backend.layouts.app')

@section('title', 'Product Category | ' . Helper::getSettings('application_name'))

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
                    <h1 style="margin:0;padding-top:5px;font-size:18px;">
                        Product Categories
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
                        <th>Title</th>
                        <!-- <th>Slug</th> -->
                        <th>Parent Category</th>
                        <th>Serial</th>
                        <th>Status</th>
                        <th class="action_column">Action</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

    @include('backend.pages.productcategory.modal')

    <script>
        $(document).ready(function() {

            $('#dataTable').DataTable({

                processing: true,
                serverSide: true,
                responsive: true,
                searching: true,

                columnDefs: [{
                    targets: -1,
                    className: 'action_column_td'
                }],

                ajax: {
                    url: "{{ route('admin.productcategory.list') }}",
                    type: 'GET'
                },

                columns: [

                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    // {
                    //     data: 'slug',
                    //     name: 'slug'
                    // },
                    {
                        data: 'parent_category',
                        name: 'parent_category',
                        orderable: false
                    },
                    {
                        data: 'serial',
                        name: 'serial'
                    },
                    {
                        data: 'status',
                        name: 'status'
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