@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
    <h1>Edit Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Daftar Buku</a></li>
            <li class="breadcrumb-item active">Edit Buku</li>
        </ol>
    </nav>
</div>
@endsection

@section('main')
<div class="container my-5">
    <h1 class="my-4">Edit Buku</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('books.update', $book->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Judul Buku</label>
                    <input type="text" name="title" id="title" class="form-control" value="{{ $book->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="author" class="form-label">Penulis</label>
                    <input type="text" name="author" id="author" class="form-control" value="{{ $book->author }}" required>
                </div>
                <div class="mb-3">
                    <label for="publisher" class="form-label">Penerbit</label>
                    <input type="text" name="publisher" id="publisher" class="form-control" value="{{ $book->publisher }}" required>
                </div>
                <div class="mb-3">
                    <label for="year" class="form-label">Tahun Terbit</label>
                    <input type="number" name="year" id="year" class="form-control" value="{{ $book->year }}" required>
                </div>
                <div class="mb-3">
                    <label for="publisher" class="form-label">Kategori</label>
                    <input type="text" name="category" id="category" class="form-control" value="{{ $book->category }}" required>
                </div>
                <div class="mb-3">
                    <label for="quantity" class="form-label">Jumlah Buku</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="{{ $book->quantity }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
