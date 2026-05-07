@extends('bagian_gudang.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Pembelian') }}</h1>

    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered border-dark">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Sparepart</th>
                        <th>Supplier</th>
                        <th>Harga Beli</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pembeliann as $pembelians)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($pembelians->created_at)->format('Y-m-d') }}</td>
                            <td>{{ $pembelians->sparepart->nama_sparepart }}</td>
                            <td>{{ $pembelians->sparepart->supplier->nama_supplier }}</td>
                            <td>Rp {{ number_format($pembelians->harga_beli, 0, ',', '.') }}</td>
                            <td>{{ $pembelians->jumlah }}</td>
                            <td>Rp {{ number_format($pembelians->total_harga, 0, ',', '.') }}</td>
                            <td id="status-{{ $pembelians->id_pembelian }}">{{ ucfirst($pembelians->status_custom) }}</td>
                            <td id="action-{{ $pembelians->id_pembelian }}">
                                @if ($pembelians->status == 'pengecekan')
                                    <!-- Tombol untuk membuka modal -->
                                    <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#approvalModal"
                                        data-id="{{ $pembelians->id_pembelian}}"
                                        data-nama="{{ $pembelians->sparepart->nama_sparepart }}"
                                        data-jumlah="{{ $pembelians->jumlah }}">
                                        Approve
                                    </button>
                                @else
                                    <span class="text-success">Sudah Dicek</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="approvalModal" tabindex="-1" aria-labelledby="approvalModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approvalModalLabel">Konfirmasi Pembelian</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="modal-message"></p>
                    <input type="hidden" id="modal-pembelian-id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" id="rejectBtn">Tidak sesuai</button>
                    <button type="button" class="btn btn-success" id="approveBtn">Sesuai</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function () {
            let pembelianId;

            // Buka modal dan set data
            $('#approvalModal').on('show.bs.modal', function (event) {
                let button = $(event.relatedTarget);
                pembelianId = button.data('id');
                let namaSparepart = button.data('nama');
                let jumlah = button.data('jumlah');

                $("#modal-pembelian-id").val(pembelianId);
                $("#modal-message").html(
                    `Apakah stok <strong>${namaSparepart}</strong> sebanyak <strong>${jumlah}</strong> sudah sesuai?`
                );
            });

            // Fungsi AJAX untuk update status
            function approvePembelian(status) {
                let token = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    url: "{{ route('pembelianapprove', ['id' => 'ID_PLACEHOLDER']) }}".replace("ID_PLACEHOLDER", pembelianId),
                type: "POST",
                headers: { "X-CSRF-TOKEN": token },
                data: { status: status },
                success: function (response) {
                if (response.success) {
                $("#approvalModal").modal("hide");
                $("#status-" + pembelianId).text(status === "sesuai" ? "sesuai" : "tidak sesuai");
                $("#action-" + pembelianId).html(`<span class="text-success">Sudah Dicek</span>`);
                } else {
                alert(response.message || "Gagal memperbarui status!");
               }
    },
    error: function (xhr, status, error) {
        let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : "Terjadi kesalahan, coba lagi!";
        alert(errorMessage);
    }
});

}

            $("#approveBtn").click(function () {
                approvePembelian("sesuai");
            });

            $("#rejectBtn").click(function () {
                approvePembelian("tidak_sesuai");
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
                timer: 3000
            });
        @endif
    });
</script>

@endsection
