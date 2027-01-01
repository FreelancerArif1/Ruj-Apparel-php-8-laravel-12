@extends('backend.layouts.app')

@section('title', 'Sastainability | ' . Helper::getSettings('application_name'))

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
                        Sastainability
                    </h1>
                </div>

                <div class="col-md-6 text-end">
                    <!-- <button class="btn btn-sm btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#CreateModalOpen">
                        Add New
                    </button> -->
                </div>

            </div>
        </div>

        <div class="user-profile-details">

            <table id="dataTable" class="table table-bordered">

                <thead>
                    <tr>
                        <th>Background Image</th>
                        <th>Main Title</th>
                        <th>Video Title</th>
                        <th class="action_column">Action</th>
                    </tr>
                </thead>

            </table>

        </div>

    </div>

    @include('backend.pages.sastainability.modal')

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

                ajax: {
                    url: "{{ route('admin.sastainability.list') }}",
                    type: 'GET'
                },

                columns: [
                    {
                        data: 'background_image',
                        name: 'background_image'
                    },
                    {
                        data: 'main_title',
                        name: 'main_title'
                    },
                    {
                        data: 'video_title',
                        name: 'video_title'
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