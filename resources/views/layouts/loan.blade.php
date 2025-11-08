@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
    <h1>Daftar Peminjaman</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">Home</li>
            <li class="breadcrumb-item active">Loan</li>
        </ol>
    </nav>
</div>
@endsection

@section('main')
<div class="container my-5">
    <h1 class="my-4">Daftar Peminjaman</h1>

    @if (Auth::user()->role === 'mahasiswa')
        @if ($currentLoans < $maxLoans)
            <!-- Tampilkan tombol Pinjam Buku jika belum mencapai batas maksimal -->
            <a href="{{ route('loan.create') }}" class="btn btn-primary mb-3">Pinjam Buku</a>
        @else
            <!-- Tampilkan pesan jika sudah mencapai batas peminjaman -->
            <div class="alert alert-warning mb-3">
                Anda telah mencapai batas maksimal peminjaman buku ({{ $maxLoans }} buku).
            </div>
        @endif
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Buku</th>
                <th>Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Status Konfirmasi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->user->name }}</td>
                    <td>{{ $loan->loan_date ?? '-' }}</td>
                    <td>{{ ucfirst($loan->confirmation_status) }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                    <td>
                        @if (Auth::user()->role === 'pegawai')
                            @if ($loan->confirmation_status === 'pending')
                                <form action="{{ route('loans.confirm', $loan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="confirmation_status" value="accepted">
                                    <button type="submit" class="btn btn-success btn-sm">Terima</button>
                                </form>
                                <form action="{{ route('loans.confirm', $loan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="confirmation_status" value="rejected">
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @elseif ($loan->status === 'return_pending')
                                <form action="{{ route('loans.returnConfirm', $loan->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi Pengembalian</button>
                                </form>
                            @endif
                        @elseif (Auth::user()->role === 'mahasiswa' && $loan->status === 'borrowed')
                            <form action="{{ route('loans.returnRequest', $loan->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm">Ajukan Pengembalian</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
