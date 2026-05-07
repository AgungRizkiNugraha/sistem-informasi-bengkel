@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Dashboard') }}</h1>

    <!-- Pesan Selamat Datang -->
    <div id="welcomeMessage" style="display: none;" class="alert alert-primary"></div>

    <!-- Info Statistik -->
    <div class="row">
        <!-- Total Sparepart -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-cogs fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Total Sparepart</h5>
                        <h3>{{ $total_sparepart }}</h3>
                    </div>
                </div>
            </div>
        </div>

          <!-- Total supplier -->
          <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-truck fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Supplier</h5>
                        <h3>{{ $total_supplier }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total pembelian -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-shopping-cart fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Pembelian</h5>
                        <h3>{{ $total_pembelian }}</h3>
                    </div>
                </div>
            </div>
        </div>


        <!-- Total penjualan -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-cash-register fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Penjualan</h5>
                        <h3>{{ $total_penjualan }}</h3>
                    </div>
                </div>
            </div>
        </div>



        <!-- Estimasi Biaya Restock -->
        {{-- <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-money-bill-wave fa-3x text-success mr-4"></i>
                    <div>
                        <h5 class="text-success">Estimasi Biaya Restock</h5>
                        <h3>Rp {{ number_format($estimasiBiayaRestock, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div> --}}
    </div>

    <!-- Chart Fast-Moving -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Fast-Moving Sparepart Periode {{ $startMonth }} - {{ $endMonth }}</h6>
                </div>
                <div class="card-body text-center">
                    <canvas id="fastMovingChart" style="width:100%; height:400px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Fast-Moving Sparepart -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow-sm">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detail Fast-Moving</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Sparepart</th>
                                <th>Jumlah Terjual</th>
                                <th>Daily Usage (Rata-rata penggunaan harian)</th>
                                <th>Maximum Daily usage(Permintaan maksimum harian)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($chartFastMovingGlobal as $item)
                                <tr>
                                    <td>{{ $item['nama'] }}</td>
                                    <td class="text-center">{{ $item['jumlah'] }}</td>
                                    <td class="text-center">{{ $item['daily_usage'] }}</td>
                                    <td class="text-center">{{ $item['max_usage'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada data fast-moving</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript untuk Menampilkan Pesan Selamat Datang -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @auth
                let userName = "{{ Auth::user()->name }}";
                let welcomeMessage = document.getElementById("welcomeMessage");

                // Tampilkan pesan dengan efek fade-in
                welcomeMessage.innerHTML = "Selamat datang, <strong>" + userName + "</strong>!";
                welcomeMessage.style.display = "block";

                // Sembunyikan pesan setelah 5 detik
                setTimeout(function() {
                    welcomeMessage.style.display = "none";
                }, 5000);
            @endauth
        });
    </script>

    <!-- Pie Chart Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('fastMovingChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_column($chartFastMovingGlobal->toArray(), 'nama')) !!},
                datasets: [{
                    data: {!! json_encode(array_column($chartFastMovingGlobal->toArray(), 'jumlah')) !!},
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69', '#f8f9fc'],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
@endsection
