    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <li class="nav-item px-3 pt-3 pb-2">
                <a class="sidebar-brand d-flex align-items-center justify-content-center bg-white rounded-3 shadow-sm p-2"
                    href="{{ route('dashboard') }}">
                    <img src="{{ asset('img/logo.png') }}" alt="BudgeIT Logo" class="logo img-fluid">
                </a>
            </li>



            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span style="font-size: large;">Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('category.index') }}">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span style="font-size: large;">Category</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Nav Item - Tables -->
            <li class="nav-item">
                <a class="nav-link" href="{{ route('expense.index') }}">
                    <i class="fas fa-fw fa-table"></i>
                    <span style="font-size: large;">Expense</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">


            <li class="nav-item">
                <a class="nav-link" href="{{ route('profile') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-person-circle fas fa-fw fa-table" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0" />
                        <path fill-rule="evenodd"
                            d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1" />
                    </svg>
                    <span style="font-size: large;">Profile</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav w-100 d-flex flex-row justify-content-between align-items-center px-3">

                        <!-- Logout (Left) -->
                        <li class="nav-item d-flex align-items-center">
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-md d-flex align-items-center">
                                    <i class="fas fa-sign-out-alt me-1 mr-1"></i>
                                    Logout
                                </button>
                            </form>
                        </li>

                        <!-- User (Right) -->
                        <li class="nav-item no-arrow d-flex align-items-center">
                            <span class="me-2 mr-2 text-dark fw-bold font-weight-bold">
                                {{ Auth::user()->name }}
                            </span>
                            <img class="img-profile rounded-circle" src="{{ asset('img/profile-img.png') }}"
                                width="32" height="32" style="object-fit: cover;">
                        </li>

                    </ul>



                </nav>
                <!-- End of Topbar -->
