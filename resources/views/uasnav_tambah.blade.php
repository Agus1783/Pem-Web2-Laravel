@extends('layouts.admin')

@section('title', 'Tambah Menu')
@section('page-title', 'Tambah Menu')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Tambah Menu Navigasi</h3>
        </div>

        <form action="{{ url('/uasnav/tambah_simpan') }}" method="POST">
            @csrf
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group mb-3">
                    <label for="subbidang">SUbbidang</label>
                    <input type="text" name="subbidang" id="subbidang" class="form-control"
                           value="{{ old('subbidang') }}" placeholder="Nama subbidang, contoh: Home" required>
                </div>

                <select name="id_bidang" class="form-select" required>
                    <option value="">-- Pilih Bidang --</option>
                    @foreach ($indukOptions as $induk)
                        <option value="{{ $induk->id_bidang }}" {{ old('id_bidang') == $induk->id_bidang ? 'selected' : '' }}>
                            {{ $induk->bidang }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/uasnav') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
