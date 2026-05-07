@extends('Pemilik.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Laporan Barang Masuk') }}</h1>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="card shadow">
        <div class="card-body">
            <form method="GET" action="{{ route('laporan-masuk') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-3">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('laporan-masuk') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </div>
            </form>

            <a href="{{ route('laporan-masuk.cetak-excel', request()->all()) }}" class="btn btn-success mb-3">Cetak Excel</a>



             <!-- Tabel Penjualan -->
    <div class="card shadow">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <!-- Show Entries -->
                <div>
                    <label>
                        Tampilkan entri
                        <select id="entries" class="custom-select custom-select-sm form-control form-control-sm">
                            <option value="10" {{ request('entries') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('entries') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('entries') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('entries') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </label>
                </div>
                <!-- Search Bar -->
                <div class="ml-auto">
                    <br>
                    <input type="text" id="searchBox" class="form-control form-control-sm" placeholder="Cari penjualan...">
                </div>
            </div>

            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode Sparepart</th>
                        <th>Nama Sparepart</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Stok Masuk</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporanmasuk as $laporanmasuks)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($laporanmasuks->created_at)->format('Y-m-d') }}</td>
                            <td>{{ $laporanmasuks->sparepart->kode_sparepart }}</td>
                            <td>{{ $laporanmasuks->sparepart->nama_sparepart }}</td>
                            <td>{{ $laporanmasuks->sparepart->kategori->nama_kategori }}</td>
                            <td>{{ $laporanmasuks->sparepart->supplier->nama_supplier }}</td>
                            <td>Rp {{ number_format($laporanmasuks->harga_beli, 0, ',', '.') }}</td>
                            <td>{{ $laporanmasuks->jumlah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Data tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $laporanmasuk->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('#searchBox').on('keyup', function () {
            var query = $(this).val();
            $.ajax({
                url: "{{ route('laporan-masuk') }}",
                type: "GET",
                data: { search: query },
                success: function (data) {
                    $('tbody').html($(data).find('tbody').html());
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('#entries').on('change', function () {
            var value = $(this).val();
            var url = new URL(window.location.href);
            url.searchParams.set('entries', value);
            window.location.href = url.href;
        });
    });
</script>
@endsection
