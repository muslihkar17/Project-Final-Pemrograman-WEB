<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    // Daftar semua peminjaman
    public function index()
    {
        $loans = Loan::with('user', 'book')->get();
        return view('layouts.loan', compact('loans'));
    }

    // Form peminjaman
    public function create()
    {
        $books = Book::where('quantity', '>', 0)->get();
        return view('layouts.loan.create', compact('books'));
    }

    // Proses pengajuan peminjaman
    public function store(Request $request)
{
    // Mendapatkan pengguna yang sedang login
    $user = Auth::user();
    $maxLoans = 3; // Maksimal peminjaman buku
    $book = Book::findOrFail($request->book_id); // Mencari buku berdasarkan ID

    // Validasi batas maksimal peminjaman
    $currentLoans = Loan::where('user_id', $user->id)
                        ->whereIn('status', ['borrowed', 'pending'])
                        ->count();
    if ($currentLoans >= $maxLoans) {
        // Jika jumlah peminjaman saat ini sudah mencapai batas maksimal
        return redirect()->back()->withErrors(['error' => 'Anda telah mencapai batas maksimal peminjaman.']);
    }

    // Validasi ketersediaan buku
    if ($book->quantity <= 0) {
        // Jika jumlah buku yang tersedia kurang dari atau sama dengan 0
        return redirect()->back()->withErrors(['error' => 'Buku tidak tersedia untuk dipinjam.']);
    }

    // Kurangi jumlah buku yang tersedia setelah peminjaman
    $book->quantity -= 1;
    $book->save();

    // Buat permintaan peminjaman
    Loan::create([
        'user_id' => $user->id,
        'book_id' => $book->id,
        'loan_date' => now(), // Menambahkan tanggal peminjaman
        'status' => 'borrowed',
        'confirmation_status' => 'pending', // Status peminjaman adalah pending sampai disetujui
    ]);

    // Kembali ke halaman dengan pesan sukses
    return redirect()->route('loans.index')->with('success', 'Permintaan peminjaman berhasil diajukan.');
}


    // Konfirmasi peminjaman oleh pegawai
    public function confirm(Request $request, $id)
    {
        $request->validate([
            'confirmation_status' => 'required|in:accepted,rejected',
        ]);

        $loan = Loan::findOrFail($id);
        $loan->update(['confirmation_status' => $request->confirmation_status]);

        if ($request->confirmation_status === 'accepted') {
            $loan->update(['status' => 'borrowed', 'loan_date' => now()]);
            $loan->book->decrement('quantity');
        } else {
            $loan->update(['status' => 'rejected']);
        }

        return redirect()->route('loans.index')->with('success', 'Konfirmasi berhasil diperbarui.');
    }

    // Pengajuan pengembalian oleh mahasiswa
    public function returnRequest($id)
    {
        $loan = Loan::findOrFail($id);
        if ($loan->user_id != Auth::id() || $loan->status != 'borrowed') {
            abort(403);
        }

        $loan->update(['status' => 'p']);

        return redirect()->route('loans.index')->with('success', 'Pengajuan pengembalian berhasil diajukan.');
    }

    // Konfirmasi pengembalian oleh pegawai
    public function returnConfirm($id)
    {
        $loan = Loan::findOrFail($id);

        if (Auth::user()->role !== 'pegawai') {
            abort(403);
        }

        $loan->update(['status' => 'returned']);
        $loan->book->increment('quantity');

        return redirect()->route('loans.index')->with('success', 'Pengembalian buku berhasil dikonfirmasi.');
    }
}

