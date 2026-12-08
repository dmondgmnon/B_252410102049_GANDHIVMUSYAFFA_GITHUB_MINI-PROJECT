@extends('layouts.app')

@section('title', 'Pengelolaan Bahan Baku')

@section('content')
    <h1>Pengelolaan Bahan Baku</h1>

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
            <h3>Tambah Bahan Baku</h3>
            <form action="{{ route('bahan.store') }}" method="POST" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                @csrf
                <select name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                    @endforeach
                </select>
                <input type="text" name="nama" placeholder="Nama bahan" required>
                <input type="number" name="jumlah" placeholder="Jumlah" min="0" required>
                <input type="text" name="satuan" placeholder="Satuan (kg, liter, butir)" required>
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
                <th>Kategori</th>
                <th>Nama Bahan</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                @if(auth()->user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($bahan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->category->nama_kategori ?? '-' }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->satuan }}</td>
                    @if(auth()->user()->role === 'admin')
                        <td>
                            <form action="{{ route('bahan.update', $item) }}" method="POST" style="display:inline-flex;gap:4px;flex-wrap:wrap;">
                                @csrf
                                @method('PUT')
                                <select name="category_id" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $item->category_id == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                <input type="text" name="nama" value="{{ $item->nama }}" required style="width:110px;">
                                <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="0" required style="width:70px;">
                                <input type="text" name="satuan" value="{{ $item->satuan }}" required style="width:70px;">
                                <button type="submit">Simpan</button>
                            </form>
                            <form action="{{ route('bahan.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color:red;">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">Belum ada data bahan baku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
