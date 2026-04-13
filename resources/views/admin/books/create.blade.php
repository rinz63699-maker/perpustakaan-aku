@extends('layouts.app')

@section('content')
<h2>Tambah Buku</h2>

<form action="/books" method="POST">
    @csrf

    <input type="text" name="title" placeholder="Judul"><br><br>
    <input type="text" name="author" placeholder="Penulis"><br><br>
    <input type="text" name="publisher" placeholder="Penerbit"><br><br>
    <input type="number" name="publication_year" placeholder="Tahun"><br><br>
    <input type="number" name="stock" placeholder="Stok"><br><br>

    <button type="submit">Simpan</button>
</form>
@endsection