<!--@extends('layouts.admin')-->

@section('title', 'Menu Navigasi')
@section('page-title', 'Menu Navigasi')

@section('content')
    @if (session('sukses'))
        <div class="alert alert-success">{{ session('sukses') }}</div>
    @endif

    <a href="{{ url('/uasnav/tambah') }}" class="btn btn-primary mb-3">Baru</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>SuBidang</th>
                <th>Bidang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subbidangs as $subbidang)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $subbidang->subbidang }}</td>
                <td>{{ $subbidang->indukBidang?->bidang ?? '-' }}</td>
                <td>
                    <a href="{{ url('/uasnav/edit?id=' . $subbidang->id_subbidang) }}">Edit</a> |
                    <a href="{{ url('/uasnav/hapus?id=' . $subbidang->id_subbidang) }}"
                       onclick="return confirm('Yakin hapus subbidang ini?')">Hapus</a>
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
