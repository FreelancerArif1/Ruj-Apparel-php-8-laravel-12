
@extends('backend.layouts.app')

@section('title', 'Product Text')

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
                        Product Text
                    </h1>
                </div>

                <!-- <div class="col-md-6 text-end">
                    <button class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#CreateModalOpen">
                        Add New
                    </button>
                </div> -->

            </div>
        </div>

        <div class="user-profile-details">

            <table id="dataTable" class="table table-bordered">

                <thead>
                    <tr>
                        <th>Product Page Image</th>
                        <th>Home Page Title</th>
                        <th>Product Page Title</th>
                        <th>Product Page Product Title</th>
                        <th>Action</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

    @include('backend.pages.producttext.modal')

    <script>
        $(document).ready(function () {

            $('#dataTable').DataTable({

                processing: true,
                serverSide: true,
                responsive: true,
                searching: false,

                columnDefs: [{
                    targets: -1,
                    className: 'action_column_td'
                }],

                ajax: {
                    url: "{{ route('admin.producttext.list') }}",
                    type: 'GET'
                },

                columns: [
                    {
                        data: 'product_page_image',
                        name: 'product_page_image'
                    },
                    {
                        data: 'home_page_title',
                        name: 'home_page_title'
                    },
                    {
                        data: 'product_page_title',
                        name: 'product_page_title'
                    },
                    {
                        data: 'product_page_product_title',
                        name: 'product_page_product_title'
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

    <script src="{{ asset('/backend/js/action.js') }}"></script>

@endsection
