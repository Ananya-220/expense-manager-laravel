<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>{{ $title }}</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('css/fontawesome-free/css/all.min.css') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- SB Admin -->
    <link rel="stylesheet" href="{{ asset('css/sb-admin-2.min.css') }}">

    <!-- Datatable -->
    <link rel="stylesheet"
        href="{{ asset('css/datatables/dataTables.bootstrap4.min.css') }}">

    @vite(['resources/css/app.css','resources/js/app.js'])


    <style>
        [x-cloak]{
            display:none!important;
        }
    </style>

</head>

<body id="page-top">

    <x-sidebar />

    <div class="container-fluid">

        {{ $slot }}

    </div>

    <footer class="sticky-footer bg-white">
        <div class="container my-auto">
            <div class="copyright text-center my-auto">
                <span>Copyright &copy; BudgeIT</span>
            </div>
        </div>
    </footer>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script src="{{ asset('css/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('css/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('css/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    <script src="{{ asset('css/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('css/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <script src="{{ asset('js/demo/datatables-demo.js') }}"></script>

</body>

</html>
