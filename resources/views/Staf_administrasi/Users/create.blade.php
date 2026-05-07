@extends('Staf_administrasi.layouts.adminn')

@section('main-content')
    <!-- Page Heading -->


    <!-- Main Content goes here -->

    <div class="card">
        <div class="card-body">
            <form action="{{ route('usersstore') }}" method="post">
                @csrf

                <div class="form-group">
                  <label for="name">Nama Lengkap</label>
                  <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" id="name" placeholder="Masukan nama lengkap" autocomplete="off" value="{{ old('name') }}">
                  @error('name')
                    <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>


                <div class="form-group">
                  <label for="email">Email</label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" placeholder="Email" autocomplete="off" value="{{ old('email') }}">
                  @error('email')
                    <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>

                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Password" autocomplete="off">
                  @error('password')
                    <span class="text-danger">{{ $message }}</span>
                  @enderror
                </div>

                <label for="level">role</label>

                <div class="form-group">
                    <div class="form-check form-check-inline">
                        <input id="role" class="form-check-input" type="radio" name="role" value="pemilik" {{(old('role') == 'pemilik') ? 'checked' : ''}}>
                        <label class="form-check-label">pemilik</label>
                    </div>

            
                  <div class="form-check form-check-inline">
                      <input id="role" class="form-check-input" type="radio" name="role" value="staf_administrasi" {{(old('role') == 'staf_administrasi') ? 'checked' : ''}}>
                      <label class="form-check-label">staf administrasi</label>
                  </div>
                  <div class="form-check form-check-inline">
                      <input id="role" class="form-check-input" type="radio" name="role" value="bagian_gudang"  {{(old('role') == 'bagian_gudang') ? 'checked' : ''}}>
                      <label class="form-check-label">bagian gudang</label>
                  </div>
                  <div class="form-check form-check-inline">
                      <input id="role" class="form-check-input" type="radio" name="role" value="kasir"  {{(old('role') == 'kasir') ? 'checked' : ''}}>
                      <label class="form-check-label">Kasir</label>
                  </div>

                      <div class="invalid-feedback">
                       &emsp;{{$errors->first('role')}}
                      </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('usersindex') }}" class="btn btn-default">Kembali</a>

            </form>
        </div>


    <!-- End of Main Content -->
@endsection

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
