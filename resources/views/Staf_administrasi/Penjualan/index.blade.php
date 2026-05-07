@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Penjualan') }}</h1>

    <!-- Import Excel Button -->
    <button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#importModal">
        Import Excel
    </button>

    <!-- Import Excel Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Upload File Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('penjualanimport') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="file">Pilih file Excel:</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success">Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- Tabel Penjualan -->
    <div class="card shadow">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <div>
                    <label>
                        Tampilkan entri
                        <select id="entries" class="custom-select custom-select-sm form-control form-control-sm">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </label>
                </div>
                <div class="ml-auto">
                    <input type="text" id="searchBox" class="form-control form-control-sm" placeholder="Cari penjualan...">
                </div>
            </div>

            <table class="table table-bordered border-dark">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Konsumen/Merk Motor</th>
                        <th>Nama Sparepart</th>
                        <th>Layanan Jasa</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan as $penjualans)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($penjualans->created_at)->format('Y-m-d') }}</td>
                            <td>{{ $penjualans->nama_konsumen}}</td>
                            <td>{{ $penjualans->sparepart->nama_sparepart ?? '-' }}</td>
                            <td>{{ $penjualans->nama_jasa ?? '-' }}</td>
                            <td>Rp {{ number_format($penjualans->harga_jual ?? 0, 0, ',', '.') }}</td>
                            <td>{{ $penjualans->jumlah ?? 0 }}</td>
                            <td>Rp {{ number_format($penjualans->total_harga ?? 0, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-center">
                {{ $penjualan->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
@endsection

{{-- Notifications --}}
@push('notif')
    @if (session('success'))
        <div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning border-left-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success border-left-success" role="alert">
            {{ session('status') }}
        </div>
    @endif
@endpush
