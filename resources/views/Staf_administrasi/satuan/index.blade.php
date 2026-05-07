@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Satuan') }}</h1>

    <!-- Button Tambah -->
    <a href="{{ route('satuan.create') }}" class="btn btn-primary mb-3">Tambah Satuan</a>

    <!-- Card Table -->
    <div class="card shadow">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-3">
                <!-- Show Entries -->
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

            <!-- Tabel Satuan -->
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Nama Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($satuan as $satuans)
                        <tr>
                            <td>{{ $satuans->nama_satuan }}</td>
                            <td>
                                <div class="d-flex">
                                    <a href="{{ route('satuan.edit', $satuans->id_satuan) }}" class="btn btn-sm btn-primary mr-2">Edit</a>

                                    <form action="{{ route('satuan.destroy', $satuans->id_satuan) }}" method="post" class="delete-form">
                                        @csrf
                                        @method('delete')
                                        <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $satuans->id_satuan }}">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $satuan->links('pagination::bootstrap-4') }}
    </div>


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




