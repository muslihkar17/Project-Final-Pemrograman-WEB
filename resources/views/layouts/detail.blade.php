@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
    <h1>Detail Buku</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('books.index') }}">Daftar Buku</a></li>
            <li class="breadcrumb-item active">Detail Buku</li>
        </ol>
    </nav>
</div>
@endsection

@section('main')
<div class="container my-5">
    <h1 class="my-4">Detail Buku</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $book->title }}</h5>
            <p class="card-text"><strong>Penulis:</strong> {{ $book->author }}</p>
            <p class="card-text"><strong>Penerbit:</strong> {{ $book->publisher }}</p>
            <p class="card-text"><strong>Tahun Terbit:</strong> {{ $book->year }}</p>
            <p class="card-text"><strong>Kategori:</strong> {{ $book->category }}</p>
            <p class="card-text"><strong>Jumlah Buku:</strong> {{ $book->quantity }}</p>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
