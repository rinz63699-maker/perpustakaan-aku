@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Daftar Buku</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(session('error'))
        <p style="color:red">{{ session('error') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        @foreach($books as $b)
        <tr>
            <td>{{ $b->title }}</td>
            <td>{{ $b->author }}</td>
            <td>{{ $b->stock }}</td>
            <td>

                @if(auth()->user()->role == 'peminjam')
                    <a href="{{ route('pinjam', $b->id) }}">📥 Pinjam</a>
                @endif

                @if(auth()->user()->role == 'admin')
                    <a href="/books/{{ $b->id }}/edit">Edit</a>
                @endif

            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection