@extends('layouts.admin')

@section('title', 'Edit Menu')
@section('page-title', 'Edit Menu')

@section('content')
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Edit Menu Navigasi</h3>
        </div>

        <form action="{{ url('/menunav/edit_simpan') }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $menu->id_menu }}">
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
                    <label for="menu">Menu</label>
                    <input type="text" name="menu" id="menu" class="form-control"
                           value="{{ old('menu', $menu->menu) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="link">Link</label>
                    <input type="text" name="link" id="link" class="form-control"
                           value="{{ old('link', $menu->link) }}">
                </div>

                <div class="form-group mb-3">
                    <label for="urutan">Urutan</label>
                    <input type="number" name="urutan" id="urutan" class="form-control"
                           value="{{ old('urutan', $menu->urutan) }}" min="0" required>
                </div>

                <div class="form-group mb-3">
                    <label for="id_induk">Induk</label>
                    <select name="id_induk" id="id_induk" class="form-control">
                        <option value="0">-- Tanpa Induk --</option>
                        @foreach ($indukOptions as $induk)
                            <option value="{{ $induk->id_menu }}"
                                {{ old('id_induk', $menu->id_induk) == $induk->id_menu ? 'selected' : '' }}>
                                {{ $induk->menu }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group mb-3">
                    <label for="target">Target</label>
                    <select name="target" id="target" class="form-control">
                        <option value="">-- Buka di tab yang sama --</option>
                        <option value="_blank" {{ old('target', $menu->target) == '_blank' ? 'selected' : '' }}>_blank (tab baru)</option>
                        <option value="_self" {{ old('target', $menu->target) == '_self' ? 'selected' : '' }}>_self</option>
                        <option value="_parent" {{ old('target', $menu->target) == '_parent' ? 'selected' : '' }}>_parent</option>
                        <option value="_top" {{ old('target', $menu->target) == '_top' ? 'selected' : '' }}>_top</option>
                    </select>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/menunav') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
@endsection
