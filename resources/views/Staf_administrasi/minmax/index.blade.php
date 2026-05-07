@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('Perhitungan Min-Max') }}</h1>

    <a href="{{ route('minmaxcreate') }}" class="btn btn-primary mb-3">Tambahkan ke Pengendalian Min-Max</a>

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

            <table class="table table-bordered table-stripped" id="minmaxTable">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Sparepart</th>
                        <th>Stok</th>
                        <th>Daily Usage</th>
                        <th>Maximum Daily Usage</th>
                        <th>Lead Time</th>
                        <th>Safety Stock</th>
                        <th>Min Stock</th>
                        <th>Max Stock</th>
                        <th>Reorder Point</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($minmax as $index => $item)
                        <tr>
                            <td>{{ $index + $minmax->firstItem() }}</td>
                            <td>{{ $item->sparepart->nama_sparepart }}</td>
                            <td>{{ $item->sparepart->stok }}</td>
                            <td>{{ $item->daily_usage }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>{{ $item->max_usage }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>{{ $item->lead_time }} hari</td>
                            <td>{{ $item->safety_stock }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>{{ $item->stok_min }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>{{ $item->stok_max }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>{{ $item->restock }} {{ $item->sparepart->satuan->nama_satuan }}</td>
                            <td>
                                @if ($item->status == 'Restock')
                                    <span class="badge badge-warning">{{ $item->status }}</span>
                                @elseif ($item->status == 'Overstock')
                                    <span class="badge badge-danger">{{ $item->status }}</span>
                                @else
                                    <span class="badge badge-success">{{ $item->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->status == 'Restock')
                                    <a href="{{ route('pembelian.index', ['id_sparepart' => $item->id_sparepart, 'jumlah' => $item->restock]) }}"
                                       class="btn btn-primary btn-sm">Restock</a>
                                @endif
                                <!-- Tombol Delete -->
                                <form action="{{ route('minmaxsdelete', $item->id_minmax) }}" method="post" class="delete-form">
                                    @csrf
                                    @method('delete')
                                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $item->id_minmax }}">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <div class="d-flex justify-content-center">
        {{ $minmax->links('pagination::bootstrap-4') }}
    </div>

    <!-- CSRF Token untuk AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
       $(document).ready(function () {
    // Update data min-max setiap 5 detik
    setInterval(fetchMinMaxData, 5000);

    // Simpan CSRF token
    var csrfToken = $('meta[name="csrf-token"]').attr('content');

    function fetchMinMaxData() {
        $.ajax({
            url: "{{ route('minmaxupdateStatus') }}",
            type: "GET",
            success: function (data) {
                let tableContent = `<thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Sparepart</th>
                        <th>Stok</th>
                        <th>Daily Usage</th>
                        <th>Maximum Daily Usage</th>
                        <th>Lead Time</th>
                        <th>Safety Stock</th>
                        <th>Min Stock</th>
                        <th>Max Stock</th>
                        <th>Reorder Point</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead><tbody>`;

                $.each(data.minmax, function (index, item) {
                    let satuan = item.sparepart.satuan ? item.sparepart.satuan.nama_satuan : "";

                    let restockButton = item.status === "Restock"
                        ? `<a href="/pembelian/?id_sparepart=${item.id_sparepart}&jumlah=${item.restock}" class="btn btn-primary btn-sm">Restock</a>`
                        : "";

                    let deleteForm = `<form action="/minmax/${item.id}" method="POST" style="display:inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>`;

                    tableContent += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.sparepart.nama_sparepart}</td>
                        <td>${item.sparepart.stok}</td>
                        <td>${item.daily_usage} ${satuan}</td>
                        <td>${item.max_usage} ${satuan}</td>
                        <td>${item.lead_time} hari</td>
                        <td>${item.safety_stock} ${satuan}</td>
                        <td>${item.stok_min} ${satuan}</td>
                        <td>${item.stok_max} ${satuan}</td>
                        <td>${item.restock > 0 ? item.restock : '0'} ${satuan}</td>
                        <td>${item.status === "Restock" ? '<span class="badge badge-warning">Restock</span>' :
                             (item.status === "Overstock" ? '<span class="badge badge-danger">Overstock</span>' :
                             '<span class="badge badge-success">Aman</span>')}</td>
                        <td>${restockButton} ${deleteForm}</td>
                    </tr>`;
                });

                tableContent += `</tbody>`;
                $("#minmaxTable").html(tableContent);
            },
            error: function (xhr, status, error) {
                console.error("Gagal mengambil data:", error);
            }
        });
    }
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
