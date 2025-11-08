@extends('layouts.app')

@section('pagetitle')
<div class="pagetitle">
  <h1>HOME</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item active">Home</li>
    </ol>
  </nav>
</div><!-- End Page Title -->
@endsection

@section('main')

  <section class="section">
    <div class="row">


        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Informasi </h5>
            <p>Library System adalah sistem yang digunakan untuk mengelola koleksi buku, pengguna, dan aktivitas yang berkaitan dengan perpustakaan, seperti peminjaman, pengembalian, dan pencarian koleksi. Sistem ini biasanya digunakan di perpustakaan sekolah, universitas, atau institusi lain.

            </p>
          </div>
        </div>

 



        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Peraturan</h5>
            <p>Perpustakaan online memiliki aturan untuk memastikan layanan berjalan tertib. 
               Pengguna harus terdaftar dengan akun unik, dengan peran seperti admin, pegawai, atau mahasiswa.
               Setiap pengguna dapat meminjam maksimal 3 buku selama 7 hari, dengan opsi perpanjangan jika buku tidak dipesan pengguna lain.
               Proses peminjaman diawali dengan memilih buku, mengajukan permohonan, lalu menunggu verifikasi dari pegawai. 
               Buku harus dikembalikan tepat waktu melalui permohonan pengembalian, yang juga diverifikasi oleh pegawai. 
               Jika terlambat, pengguna dikenakan denda Rp. 1.000 per hari. Sistem ini bertujuan untuk menjaga efisiensi dan aksesibilitas layanan perpustakaan.</p>
          </div>
        </div>

    </div>
  </section>

<!-- End #main -->
@endsection