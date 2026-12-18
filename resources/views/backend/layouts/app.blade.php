<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset(Helper::getSettings('site_favicon')) }}?v={{ time() }}">
    <link rel="apple-touch-icon" href="{{ asset(Helper::getSettings('site_favicon')) }}?v={{ time() }}">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <!-- Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

    <!-- DataTables + Buttons JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

    <!-- Buttons Export JS -->
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <!-- Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <!-- PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <title>
        @hasSection('title')
            @yield('title')
        @else
            Dashboard |
            {{ Helper::getSettings('application_name') ? Helper::getSettings('application_name') : 'Admin Panel' }}
        @endif
    </title>
    @include('backend.layouts.styles')
    <style>
        ul li{
            list-style-type: none;
            text-decoration: none;
        }
        .sorting_1 img{
            height: 50px;
            object-fit: contain;
            background: #dfdfdf;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        @include('backend.layouts.sidebar')
        <div class="main-panel">
            @include('backend.layouts.header')
            <div class="container">
                <div class="page-inner">
                    {{-- @include('backend.layouts.breadcrumb') --}}
                    @yield('content')
                </div>
            </div>
            @include('backend.layouts.footer')
        </div>
    </div>
    @include('backend.layouts.scripts')





    @stack('footer')
</body>

</html>
