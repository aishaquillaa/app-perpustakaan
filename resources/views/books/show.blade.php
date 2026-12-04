@extends('layouts.app')
@section('title', 'Detail Buku')
@section('content')
    <h1>Detail Buku</h1>
    <a href="{{ route('books.index') }}">← Kembali ke daftar buku</a>
    <p><strong>Judul:</strong> {{ $book['judul'] }}</p>
    <p><strong>Penulis:</strong> {{ $book['penulis'] }}</p>
    <p><strong>Penerbit:</strong> {{ $book['penerbit'] }}</p>
    <p><strong>Tahun Terbit:</strong> {{ $book['tahun_terbit'] }}</p>
    <p><strong>Kategori:</strong> {{ $book['category']['nama_kategori'] }}</p>
@endsection
            <th>Kategori</th>
            <td>{{ $book['category']['nama_kategori'] }}</td>
        @endforeach
    </ul>
    {{ $books->links() }}
@endsection