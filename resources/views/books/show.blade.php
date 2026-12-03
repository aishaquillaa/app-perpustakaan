@extends('layouts.app')
@section('title', 'Daftar Buku')
@section('content')
    <h1>Daftar Buku</h1>
    <a href="{{ route('books.create') }}">Tambah Buku</a>
    <ul>
        @foreach($books as $book)
            <th>ID Kategori</th>
            <td>{{ $book->category_id }}</td>
        @endforeach
    </ul>
    {{ $books->links() }}
@endsection