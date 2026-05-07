@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('kategori') }}</h1>

    <!-- Main Content goes here -->

    <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>
     <!-- Tabel Sparepart -->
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
                      timer: 3000
                  });
              </script>
          @endif



    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <table class="table table-bordered table-stripped">
        <thead class="thead-light">
            <tr>
                <th>Nama Kategori</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $kategoris)
                <tr>
                    <td>{{ $kategoris->nama_kategori }}</td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('kategori.edit', $kategoris->id_kategori) }}" class="btn btn-sm btn-primary mr-2">Edit</a>
                            <form action="{{ route('kategori.destroy', $kategoris->id_kategori) }}" method="post" class="delete-form">
                                @csrf
                                @method('delete')
                                <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $kategoris->id_kategori }}">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
        </div>
     </div>
     <div class="d-flex justify-content-center">
        {{ $kategori->links('pagination::bootstrap-4') }}
    </div>
    <!-- End of Main Content -->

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
                timer: 3000
            });
        @endif
    });
</script>
@endsection

{{-- @push('notif')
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
@endpush --}}
