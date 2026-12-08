@extends('layouts.admin')

@section('title', 'Menu Navigasi')
@section('page-title', 'Menu Navigasi')

@section('content')
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <a href="{{ url('/menunav/tambah') }}" class="btn btn-primary mb-3">Baru</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Menu</th>
                <th>Link</th>
                <th>Urutan</th>
                <th>Induk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $menu)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $menu->menu }}</td>
                    <td>{{ $menu->link ?? '-' }}</td>
                    <td>{{ $menu->urutan }}</td>
                    <td>{{ $menu->indukMenu->menu ?? '-' }}</td>
                    <td>
                        <a href="{{ url('/menunav/edit?id=' . $menu->id_menu) }}">Edit</a>
                        |
                        <a href="{{ url('/menunav/hapus?id=' . $menu->id_menu) }}"
                           onclick="return confirm('Hapus menu {{ $menu->menu }}?')">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada menu. Klik tombol Baru untuk menambah.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
