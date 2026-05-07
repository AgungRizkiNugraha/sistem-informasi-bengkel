@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Sparepart') }}</h1>

    <!-- Tombol Tambah, Import, dan Export -->
    <div class="mb-3 d-flex">
        <a href="{{ route('sparepart.create') }}" class="btn btn-primary mr-2">Tambah Sparepart</a>

        <!-- Tombol Import -->
        <button type="button" class="btn btn-success mr-2" data-toggle="modal" data-target="#importModal">
            Import Excel
        </button>

        <!-- Tombol Export -->
        <a href="{{ route('sparepart.export') }}" class="btn btn-success">Export Excel</a>
    </div>

    <!-- Modal Import -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Upload File Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('sparepart.import') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label><strong>Pilih file Excel:</strong></label>
                            <input type="file" name="file" class="form-control-file" id="file" accept=".xls,.xlsx" required>
                        </div>
                        <div class="text-right">
                            <button type="submit" class="btn btn-success">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Modal Import -->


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
                    <input type="text" id="searchBox" class="form-control form-control-sm" placeholder="Cari...">
                </div>
            </div>

             <!-- Notifikasi -->
             @if (session('message'))
             <script>
                 Swal.fire({
                     icon: 'success',
                     title: 'Sukses!',
                     text: "{{ session('message') }}",
                     showConfirmButton: false,
                     timer: 2000
                 });
             </script>
         @endif

    <!-- Tabel Sparepart -->
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="thead-light">

                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th>Stok</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Aksi</th>
                </thead>
                <tbody>
                    @foreach ($sparepart as $spareparts)
                    <tr>
                        <td>{{ $spareparts->kode_sparepart }}</td>
                        <td>{{ $spareparts->nama_sparepart }}</td>
                        <td>{{ $spareparts->kategori->nama_kategori }}</td>
                        <td>{{ $spareparts->supplier->nama_supplier }}</td>
                        <td>{{ $spareparts->stok }}</td>
                        <td>Rp {{ number_format($spareparts->harga_beli, 0, ',', '.') }}/{{ $spareparts->satuan->nama_satuan }}</td>
                        <td>Rp {{ number_format($spareparts->harga_jual, 0, ',', '.') }}/{{ $spareparts->satuan->nama_satuan }}</td>
                        <td>
                            <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#detailModal{{ $spareparts->id_sparepart }}">Detail</button>
                            <a href="{{ route('sparepart.edit', $spareparts->id_sparepart) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('sparepart.destroy', $spareparts->id_sparepart) }}" method="post" class="delete-form">
                                @csrf
                                @method('delete')
                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $spareparts->id_sparepart }}">Delete</button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="detailModal{{ $spareparts->id_sparepart }}" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Sparepart</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <h5><strong>Kode:</strong> {{ $spareparts->kode_sparepart }}</h5>
                                    <h5><strong>Nama:</strong> {{ $spareparts->nama_sparepart }}</h5>
                                    <h5><strong>Kategori:</strong> {{ $spareparts->kategori->nama_kategori }}</h5>
                                    <h5><strong>Supplier:</strong> {{ $spareparts->supplier->nama_supplier }}</h5>
                                    <h5><strong>Stok:</strong> {{ $spareparts->stok }}</h5>
                                    <h5><strong>Harga Beli:</strong> Rp{{ number_format($spareparts->harga_beli, 0, ',', '.') }}</h5>
                                    <h5><strong>Harga Jual:</strong> Rp{{ number_format($spareparts->harga_jual, 0, ',', '.') }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Modal -->

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $sparepart->links('pagination::bootstrap-4') }}
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#searchBox').on('keyup', function () {
                var query = $(this).val();
                $.ajax({
                    url: "{{ route('sparepart.index') }}",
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

     <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // SweetAlert Konfirmasi Hapus
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function () {
                let form = this.closest('.delete-form');
                let id = this.getAttribute('data-id');

                Swal.fire({
                    title: "Apakah Anda yakin?",
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert Jika Berhasil Ditambah / Diedit
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    });
</script>
@endsection
