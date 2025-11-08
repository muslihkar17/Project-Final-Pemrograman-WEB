@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
    <h1>General Tables</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Catalog</li>
      </ol>
    </nav>
  </div>
@endsection

@section('main')
<div class="container my-5">
    <h1 class="my-4">Daftar Buku</h1>
    @if (Auth::check() && Auth::user()->role === 'admin' || Auth::check() && Auth::user()->role === 'pegawai' ) 
        <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NO</th>
                <th>JUDUL</th>
                <th>PENULIS</th>
                <th>PENERBIT</th>
                <th>TAHUN TERBIT</th>
                <th>KATEGORI</th>
                <th>JUMLAH BUKU</th>
                 <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($books as $book)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->publisher }}</td>
                    <td>{{ $book->year }}</td>
                    <td>{{ $book->category }}</td>
                    <td>{{ $book->quantity }}</td>
                    <td>
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-info btn-sm">Detail</a>
                        @if (Auth::check() && Auth::user()->role === 'mahasiswa')
                        <form action="{{ route('loans.store_2') }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" class="btn btn-primary btn-sm">Pinjam</button>
                        </form>
                        @endif

                        @if (Auth::check() && Auth::user()->role === 'Admin' || Auth::check() && Auth::user()->role === 'Pegawai' )
                            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                        @endif

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
