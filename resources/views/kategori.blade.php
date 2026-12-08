@extends('layouts.app')

@section('title', 'Kategori Bahan Baku')

@section('content')
    <h1>Kategori Bahan Baku</h1>

    @if(session('success'))
        <p style="color:green;font-weight:bold;">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <ul style="color:red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if(auth()->user()->role === 'admin')
        <section style="margin-bottom:24px;padding:16px;border:1px solid #ddd;border-radius:8px;">
            <h3>Tambah Kategori</h3>
            <form action="{{ route('kategori.store') }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                @csrf
                <input type="text" name="nama_kategori" placeholder="Nama kategori" required>
                <input type="text" name="keterangan" placeholder="Keterangan (opsional)">
                <button type="submit">Tambah</button>
            </form>
        </section>
    @else
        <p><em>Anda login sebagai User/Staf (hanya dapat melihat data).</em></p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Jumlah Bahan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $index => $cat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $cat->nama_kategori }}</td>
                    <td>{{ $cat->keterangan ?? '-' }}</td>
                    <td>{{ $cat->bahans_count }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <form action="{{ route('kategori.update', $cat) }}" method="POST" style="display:inline-flex;gap:4px;flex-wrap:wrap;">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama_kategori" value="{{ $cat->nama_kategori }}" required style="width:130px;">
                                <input type="text" name="keterangan" value="{{ $cat->keterangan }}" placeholder="Keterangan" style="width:160px;">
                                <button type="submit">Simpan</button>
                            </form>
                            <form action="{{ route('kategori.destroy', $cat) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini? Semua bahan di dalamnya juga akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color:red;">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 5 : 4 }}">Belum ada kategori.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
