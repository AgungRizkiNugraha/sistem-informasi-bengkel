@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">{{ $title ?? __('tambah metode min max') }}</h1>
    <form action="{{ route('minmaxstore') }}" method="post">
        @csrf
    <!-- Main Content goes here -->
     <!-- Input pencarian sparepart -->

    <div class="card">
        <div class="card-body">
     <div class="form-group">
        <label for="search_sparepart">Cari Sparepart</label>
        <input type="text" class="form-control" id="search_sparepart" placeholder="Ketik nama sparepart...">
    </div>

    <div class="form-group">
        <label for="id_sparepart">Nama Sparepart</label>
        <select class="form-control @error('id_sparepart') is-invalid @enderror"
            name="id_sparepart" id="id_sparepart">
            <option value="">Pilih Sparepart</option>
            @foreach ($spareparts as $sparepart)
                <option value="{{ $sparepart->id_sparepart }}" stok="{{ $sparepart->stok }}"
                    {{ old('id_sparepart') == $sparepart->id_sparepart ? 'selected' : '' }}>
                    {{ $sparepart->nama_sparepart }}
                </option>
            @endforeach
        </select>
        @error('id_sparepart')
            <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="text" class="form-control" name="stok" id="stok" value="{{ old('stok') }}" readonly>
                </div>


              <!-- Field Daily Usage (otomatis, terlihat) -->
        <div class="form-group">
            <label for="daily_usage">Daily Usage (Rata-rata penggunaan harian)</label>
            <input type="text" class="form-control @error('daily_usage') is-invalid @enderror" name="daily_usage" id="daily_usage" placeholder="Akan terisi otomatis" autocomplete="off" value="{{ old('daily_usage') }}" readonly>
            @error('daily_usage')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Field Max Usage (otomatis, terlihat) -->
        <div class="form-group">
            <label for="max_usage">Maximum Daily Usage (Permintaaan maksimum harian)</label>
            <input type="text" class="form-control @error('max_usage') is-invalid @enderror" name="max_usage" id="max_usage" placeholder="Akan terisi otomatis" autocomplete="off" value="{{ old('max_usage') }}" readonly>
            @error('max_usage')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Input Lead Time -->
        <div class="form-group">
            <label for="lead_time">Lead Time (hari)</label>
            <input type="text" class="form-control @error('lead_time') is-invalid @enderror" name="lead_time" id="lead_time" placeholder="" autocomplete="off" value="{{ old('lead_time') }}">
            @error('lead_time')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- Informasi -->
        <div class="form-group">
            <p class="text-info">
                Catatan: Nilai Daily Usage dan Max Usage akan diisi otomatis berdasarkan data penjualan.
            </p>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('minmaxindex') }}" class="btn btn-default">Kembali</a>
    </form>
        </div>
    </div>




        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <script>
            document.getElementById("id_sparepart").addEventListener("change", function () {
                var selectedOption = this.options[this.selectedIndex];
                var stok = selectedOption.getAttribute("stok"); // Ambil data stok dari atribut stok
                document.getElementById("stok").value = stok ? stok : ""; // Set nilai stok
            });

            document.getElementById("search_sparepart").addEventListener("input", function () {
            var searchValue = this.value.toLowerCase();
            var selectBox = document.getElementById("id_sparepart");
            var options = selectBox.getElementsByTagName("option");

            for (var i = 0; i < options.length; i++) {
                var optionText = options[i].textContent.toLowerCase();
                if (optionText.includes(searchValue) || options[i].value === "") {
                    options[i].style.display = "";
                } else {
                    options[i].style.display = "none";
                }
            }
        });
            </script>

<script>
    // Saat sparepart dipilih, isi field stok dan ambil daily & max usage via AJAX
    $('#id_sparepart').on('change', function () {
        var selectedOption = this.options[this.selectedIndex];
        var stok = selectedOption.getAttribute("stok");
        $('#stok').val(stok ? stok : "");

        var idSparepart = $(this).val();
        if (idSparepart) {
            $.ajax({
                url: "{{ route('minmaxgetUsage') }}",
                type: "GET",
                data: { id_sparepart: idSparepart },
                success: function (data) {
                    // Response harus dalam format: { daily_usage: <nilai>, max_usage: <nilai> }
                    $('#daily_usage').val(data.daily_usage);
                    $('#max_usage').val(data.max_usage);
                },
                error: function (xhr, status, error) {
                    console.error("Gagal mengambil data usage:", error);
                    $('#daily_usage').val("");
                    $('#max_usage').val("");
                }
            });
        } else {
            $('#daily_usage').val("");
            $('#max_usage').val("");
        }
    });


</script>




    <!-- End of Main Content -->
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
