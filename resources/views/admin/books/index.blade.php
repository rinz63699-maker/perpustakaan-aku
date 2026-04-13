@extends('layouts.app')

@section('content')
<h2>Daftar Buku</h2>

@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

<a href="/books/create">+ Tambah Buku</a>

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

            {{-- PEMINJAM --}}
            @if(auth()->user()->role == 'peminjam')
                <a href="{{ route('pinjam', $b->id) }}">Pinjam</a>
            @endif

            {{-- ADMIN --}}
            @if(auth()->user()->role == 'admin')
                <a href="/books/{{ $b->id }}/edit">Edit</a>

                <form action="/books/{{ $b->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            @endif

        </td>
    </tr>
    @endforeach

</table>
@endsection