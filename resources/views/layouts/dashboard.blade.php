@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div>
@endsection

@section('main')
<div class="container my-5">
    <h1>Dashboard</h1>
    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-2">Total Buku Tersedia: </h3>
                    <p class="card-text fs-1 text-dark ">{{ $totalBooks }}</p> 
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <div class="card-body">
                    <h3 class="card-title mb-3 fs-2">Total Pengguna: </h3>
                    <p class="card-text fs-1 text-dark ">{{ $totalUsers }}</p> 
                </div>
            </div>
    </div>
</div>
@endsection
