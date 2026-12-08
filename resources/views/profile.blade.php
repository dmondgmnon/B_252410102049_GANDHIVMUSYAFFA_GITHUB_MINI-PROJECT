@extends('layouts.app')

@section('title', 'Profile - Gudang Bahan Baku')

@section('content')
    <h1>Profile Pengguna</h1>
    <table>
        <tr>
            <th>Nama</th>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <th>Username</th>
            <td>{{ $user->username }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <th>Role</th>
            <td>{{ strtoupper($user->role) }}</td>
        </tr>
        <tr>
            <th>Tempat</th>
            <td>{{ $tempat }}</td>
        </tr>
    </table>
@endsection
