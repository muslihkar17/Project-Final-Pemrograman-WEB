@extends('layouts.app')

@section('main')
<div class="container my-5">
    <h1 class="my-4">Pinjam Buku</h1>
    <form action="{{ route('loans.store_1') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="book_id">Pilih Buku</label>
            <select name="book_id" id="book_id" class="form-control" required>
                <option value="">-- Pilih Buku --</option>
                @foreach ($books as $book)
                    <option value="{{ $book->id }}">{{ $book->title }} (Tersisa: {{ $book->quantity }})</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Pinjam</button>
    </form>
</div>
@endsection
