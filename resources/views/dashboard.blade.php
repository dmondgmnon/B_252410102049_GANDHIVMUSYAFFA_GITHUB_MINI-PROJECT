@extends('layouts.app')

@section('title', 'Dashboard - Gudang Bahan Baku')

@section('content')
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong> (Role: <strong>{{ strtoupper(auth()->user()->role) }}</strong>).</p>

    <div style="display:flex;gap:16px;flex-wrap:wrap;margin-top:16px;">
        <div style="border:1px solid #ddd;padding:16px;border-radius:8px;min-width:180px;">
            <h3>Total Jenis Bahan</h3>
            <p style="font-size:24px;font-weight:bold;">{{ $totalBahan }}</p>
        </div>
        <div style="border:1px solid #ddd;padding:16px;border-radius:8px;min-width:180px;">
            <h3>Total Kategori</h3>
            <p style="font-size:24px;font-weight:bold;">{{ $totalKategori }}</p>
        </div>
        <div style="border:1px solid #ddd;padding:16px;border-radius:8px;min-width:180px;">
            <h3>Total Jumlah Stok</h3>
            <p style="font-size:24px;font-weight:bold;">{{ $totalStok }}</p>
        </div>
    </div>
@endsection
