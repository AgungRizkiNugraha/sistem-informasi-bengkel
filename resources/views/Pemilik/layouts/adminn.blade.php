<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Laravel SB Admin 2">
    <meta name="author" content="Alejandro RH">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.png') }}" rel="icon" type="image/png">

    @stack('css')
</head>
<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="">
            <div class="sidebar-brand-icon ">
                <img src="{{ asset('img/logok.png') }}" alt="Logo" width="106">
            </div>
            <div class="sidebar-brand-text mx-3"> <sup></sup></div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

         <!-- Nav Item - Dashboard -->
         <li class="nav-item {{ request()->is('dashboardpemilik') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('dashboardpemilik') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>{{ __('Dashboard') }}</span></a>
        </li>


        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

         <!-- Heading -->
         <div class="sidebar-heading">
            Kelola Laporan
        </div>


            <!-- Nav Item -->
            <li class="nav-item {{ request()->is('laporan barang masuk*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('laporan-masuk') }}">
                    <i class="	fas fa-truck-loading"></i>
                    <span>{{ __('Laporan barang masuk') }}</span>
                </a>
            </li>

            <!-- Nav Item -->
            <li class="nav-item {{ request()->is('laporan barang keluar*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('laporan-keluar') }}">
                    <i class="	fas fa-dolly"></i>
                    <span>{{ __('Laporan barang keluar') }}</span>
                </a>
            </li>

            <!-- Nav Item -->
            <li class="nav-item {{ request()->is('laporan jasa*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('laporan-jasa') }}">
                    <i class="fas fa-tools"></i>
                    <span>{{ __('Laporan layananan jasa') }}</span>
                </a>
            </li>

        {{-- <!-- Divider -->
        <hr class="sidebar-divider"> --}}


        <!-- Nav Item -->
        {{-- <li class="nav-item ">
            <a class="nav-link" href="{{ route('sparepartt.index') }}">
                <i class="fas fa-fw fa-plus"></i>
                <span>{{ __('Sparepart gudang') }}</span>
            </a>
        </li> --}}

         <!-- Nav Item -->
         {{-- <li class="nav-item ">
            <a class="nav-link" href="{{ route('pembelianindex') }}">
                <i class="fas fa-fw fa-plus"></i>
                <span>{{ __('Pembeliann') }}</span>
            </a>
        </li> --}}


        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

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

                <!-- Topbar Search -->
                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                    <div class="input-group">
                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                      <!-- Nav Item - Alerts -->
<li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        <!-- Counter - Alerts -->
        <span class="badge badge-danger badge-counter" id="notif-count">0</span>
    </a>
    <!-- Dropdown - Alerts -->
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header">
            Alerts Center
        </h6>
        <div id="notif-items">
            <a class="dropdown-item d-flex align-items-center" href="#">
                <div class="mr-3">
                    <div class="icon-circle bg-warning">
                        <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500">No notifications available</div>
                </div>
            </a>
        </div>
        <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
    </div>
</li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ session('role_custom', 'Tidak Diketahui') }}
                            </span>
                            {{-- <figure class="img-profile rounded-circle avatar font-weight-bold" data-initial="{{ Auth::user()->role }}"></figure> --}}
                        </a>
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Profile') }}
                            </a>

                            {{-- <a class="dropdown-item" href="javascript:void(0)">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Activity Log') }}
                            </a> --}}
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Logout') }}
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                @stack('notif')
                @yield('main-content')

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Agung RN 2025</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Ready to Leave?') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-link" type="button" data-dismiss="modal">{{ __('Cancel') }}</button>
                <a class="btn btn-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
<script>
    function fetchNotifications() {
         fetch('/notificationsGudang')
             .then(response => response.json())
             .then(data => {
                 let notifList = document.getElementById("notif-items");
                 let notifCount = document.getElementById("notif-count");

                 notifList.innerHTML = ""; // Kosongkan daftar sebelum diisi ulang

                 let unreadCount = data.length; // Hitung jumlah notifikasi belum dibaca
                 notifCount.innerText = unreadCount > 0 ? unreadCount : "";

                 data.forEach(notif => {
                     let notifItem = document.createElement("a");
                     notifItem.id = `notif-${notif.id}`;
                     notifItem.href = "#";
                     notifItem.className = "dropdown-item d-flex align-items-center";
                     notifItem.innerHTML = `
                         <div class="mr-3">
                             <div class="icon-circle bg-warning">
                                 <i class="fas fa-exclamation-triangle text-white"></i>
                             </div>
                         </div>
                         <div>
                             <div class="small text-gray-500">${notif.created_at}</div>
                             <span class="font-weight-bold">${notif.message}</span>
                         </div>
                     `;

                    // Tentukan halaman tujuan berdasarkan pesan notifikasi
                    let redirectUrl = routes.pembeliann; // Default ke dashboard

                     // Klik notifikasi untuk tandai sebagai dibaca dan redirect
                     notifItem.addEventListener("click", function (e) {
                         e.preventDefault();
                         markAsRead(notif.id, redirectUrl);
                     });

                     notifList.appendChild(notifItem);
                 });
             })
             .catch(error => console.error("Error fetching notifications:", error));
     }

     function markAsRead(notifId, redirectUrl) {
         fetch(`/notificationsGudang/read/${notifId}`, {
             method: "POST",
             headers: {
                 "Content-Type": "application/json",
                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
             }
         })
         .then(response => response.json())
         .then(data => {
             if (data.success) {
                 // Hapus notifikasi dari tampilan tanpa menunggu reload
                 let notifItem = document.getElementById(`notif-${notifId}`);
                 if (notifItem) {
                     notifItem.remove();
                 }

                 // Update jumlah notifikasi di ikon lonceng
                 let notifCount = document.getElementById("notif-count");
                 let currentCount = parseInt(notifCount.innerText) || 0;
                 let newCount = Math.max(0, currentCount - 1);
                 notifCount.innerText = newCount > 0 ? newCount : "";

                 // Pindah halaman setelah beberapa milidetik agar terlihat efeknya
                 setTimeout(() => {
                     window.location.href = redirectUrl;
                 }, 300);
             }
         })
         .catch(error => console.error("Error marking notification as read:", error));
     }

     // Panggil fungsi fetchNotifications setiap 5 detik untuk update notifikasi
     setInterval(fetchNotifications, 5000);
     fetchNotifications();
 </script>

 <script>
     var routes = {
         pembeliann: "{{ route('pembelianindex') }}",
         dashboard: "{{ route('dashboard') }}"
     };
 </script>


@stack('js')
</body>
</html>
