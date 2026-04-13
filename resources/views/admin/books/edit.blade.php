@extends('layouts.app')

@section('content')
<h2>Edit Buku</h2>

<form action="/books/{{ $book->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $book->title }}"><br><br>
    <input type="text" name="author" value="{{ $book->author }}"><br><br>
    <input type="text" name="publisher" value="{{ $book->publisher }}"><br><br>
    <input type="number" name="publication_year" value="{{ $book->publication_year }}"><br><br>
    <input type="number" name="stock" value="{{ $book->stock }}"><br><br>

    <button type="submit">Update</button>
</form>
@endsection