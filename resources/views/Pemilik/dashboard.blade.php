@extends('Pemilik.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ __('Dashboard') }}</h1>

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

          <!-- Laporan barang masuk -->
          <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-cogs fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Jumlah Barang Masuk</h5>
                        <h3>{{ $laporan_barangmasuk }}</h3>
                    </div>
                </div>
            </div>
        </div>

         <!-- Laporan barang keluar -->
         <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-cogs fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Jumlah Barang keluar</h5>
                        <h3>{{ $laporan_barangkeluar }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estimasi Biaya Restock -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-money-bill-wave fa-3x text-success mr-4"></i>
                    <div>
                        <h5 class="text-success">Estimasi Biaya Restock</h5>
                        <h3>Rp {{ number_format($estimasiBiayaRestock, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-primary">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-dollar-sign fa-3x text-primary mr-4"></i>
                    <div>
                        <h5 class="text-primary">Total Pendapatan</h5>
                        <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laba Kotor -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-left-success">
                <div class="card-body d-flex align-items-center">
                    <i class="fas fa-chart-line fa-3x text-success mr-4"></i>
                    <div>
                        <h5 class="text-success">Laba Kotor</h5>
                        <h3>Rp {{ number_format($labaKotor, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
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
                                <th>Daily Usage</th>
                                <th>Max Usage</th>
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

   <!-- Tabel Restock dan Overstock -->
   <div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 bg-danger text-white d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-lg mr-2"></i>
                <h6 class="m-0 font-weight-bold">Sparepart Understock</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Sparepart</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimum</th>
                            <th>Restock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($restockItems as $item)
                            <tr>
                                <td>{{ $item->nama_sparepart }}</td>
                                <td class="text-center">{{ $item->stok }}</td>
                                <td class="text-center">{{ $item->stok_min }}</td>
                                <td class="text-center text-danger font-weight-bold">{{ $item->stok_min - $item->stok }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada sparepart yang memerlukan restock</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 bg-warning text-white d-flex align-items-center">
                <i class="fas fa-bell fa-lg mr-2"></i>
                <h6 class="m-0 font-weight-bold">Sparepart Overstock</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Sparepart</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Maksimum</th>
                            <th>Overstock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($overstockItems as $item)
                            <tr>
                                <td>{{ $item->nama_sparepart }}</td>
                                <td class="text-center">{{ $item->stok }}</td>
                                <td class="text-center">{{ $item->stok_max }}</td>
                                <td class="text-center text-warning font-weight-bold">{{ $item->stok - $item->stok_max }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Tidak ada sparepart yang overstock</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    </div>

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
