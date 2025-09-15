<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ebook;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\TransaksiEbook;
use App\Models\Lisensi;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;
use Carbon\Carbon;
use App\Models\Pembaca;
class PelangganController extends Controller
{
    public function landingpelanggan()
    {
        // Mengambil 8 ebook secara acak dari database
        $ebooks = Ebook::inRandomOrder()->take(8)->get();

        // Mengirimkan data ebook ke view landingpelanggan
        return view('landingpelanggan', compact('ebooks'));
    }

    public function dashboardpelanggan()
    {
        $pelanggan = Session::get('pelanggan');
        // Mengambil 8 ebook secara acak dari database
        $ebooks = Ebook::inRandomOrder()->take(8)->get();

        // Mengirimkan data ebook ke view landingpelanggan
        return view('pelanggan.dashboardpelanggan', compact('ebooks'));
    }

    public function showSignupForm()
    {
        return view('signuppelanggan');
    }

    public function showLoginForm()
    {
        return view('loginpelanggan');
    }

    public function register(Request $request)
{
    
    $request->validate([
        'username' => 'required|unique:pelanggans,username_pelanggan|max:255',
        'password' => 'required|min:8',
        'email' => 'required|email|unique:pelanggans,email_pelanggan',
        'nama' => 'required|max:255',
    ]);

    
    $pelanggan = new Pelanggan();
    $pelanggan->username_pelanggan = $request->input('username');
    $pelanggan->password_pelanggan = Hash::make($request->input('password'));
    $pelanggan->email_pelanggan = $request->input('email');
    $pelanggan->nama_pelanggan = $request->input('nama');
    $pelanggan->save();
    
    
    return redirect()->route('loginpelanggan')->with('success', 'Pendaftaran berhasil');
}


    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $pelanggan = Pelanggan::where('username_pelanggan', $request->input('username'))->first();

        if ($pelanggan && Hash::check($request->input('password'), $pelanggan->password_pelanggan)) {
            // Set session
            Session::put('pelanggan', $pelanggan);
            return redirect()->route('pelanggan.dashboardpelanggan');
        } else {
            return redirect()->back()->withErrors(['Username atau password salah']);
        }
    }

    public function logout()
    {
        Session::forget('pelanggan');
        return redirect()->route('loginpelanggan')->with('success', 'Anda berhasil logout.');
    }
    public function showEbookDetail($id)
{
    $ebook = Ebook::findOrFail($id);
    return view('pelanggan.detailitem', compact('ebook'));
}
public function submitPayment(Request $request, $ebookId)
{
    $request->validate([
        'qty1' => 'required|integer|min:0',
        'qty12' => 'required|integer|min:0',
        'qtyP' => 'required|integer|min:0',
        'bukti_pembayaran' => 'required|file|mimes:pdf,jpg,jpeg,png',
    ]);

    $pelanggan = Session::get('pelanggan'); 
    $ebook = Ebook::findOrFail($ebookId);

    $totalHarga = ($request->input('qty1') * $ebook->harga_1_bulan) +
                  ($request->input('qty12') * $ebook->harga_12_bulan) +
                  ($request->input('qtyP') * $ebook->harga_permanen);

    // Upload bukti pembayaran
    $buktiPembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

    // Buat transaksi baru
    TransaksiEbook::create([
        'user_id' => $pelanggan->id,        
        'role_user' => 'pelanggan',         
        'ebook_id' => $ebook->id,
        'penerbit_id' => $ebook->penerbit_id,
        'jumlah_1_bulan' => $request->input('qty1'),
        'jumlah_12_bulan' => $request->input('qty12'),
        'jumlah_permanen' => $request->input('qtyP'),
        'bukti_pembayaran' => $buktiPembayaran,
        'total_harga' => $totalHarga,
        'status' => 'Pending'
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Pembayaran berhasil di-submit.'
    ]);
}


public function dashboardPelangganTransaksi()
{
    $pelanggan = Session::get('pelanggan');
    
    // Mengambil transaksi yang terkait dengan pelanggan yang sedang login
    $transaksi = TransaksiEbook::where('user_id', $pelanggan->id) // Menggunakan user_id
        ->where('role_user', 'pelanggan') // Tambahkan role_user untuk filter
        ->with(['ebook.penerbit']) // Memuat relasi penerbit dari ebook
        ->orderBy('created_at', 'desc') // Data terbaru di atas
        ->paginate(10); // Menampilkan 10 data per halaman


    // Menampilkan view dengan data transaksi
    return view('pelanggan.dashboardpelanggantransaksi', compact('transaksi'));
}


public function dashboardPelangganLisensi()
{
    $pelanggan = Session::get('pelanggan');
    // Carbon::setTestNow(Carbon::now()->addMonth()); // Mengeset waktu sekarang ke waktu yang akan datang untuk testing
    // Mengambil semua lisensi yang terkait dengan pelanggan yang sedang login
    $licenses = Lisensi::where('user_id', $pelanggan->id) // Menggunakan user_id
        ->where('role_user', 'pelanggan') // Tambahkan role_user untuk filter
        ->where('jumlah', '>', 0) // Memastikan lisensi dengan jumlah > 0
        ->with('ebook')
        ->orderBy('waktu_mulai', 'asc')
        ->paginate(10); // Menampilkan 10 data per halaman

    // Update status untuk lisensi yang expired
    foreach ($licenses as $license) {
        if ($license->waktu_berakhir && now()->greaterThan($license->waktu_berakhir)) {
            $license->status = 'expired';
            $license->save();
        }
    }

    return view('pelanggan.dashboardpelangganlisensi', compact('licenses'));
        // Carbon::setTestNow(); // Reset waktu test
    // return response($view);
}


public function bagikanLisensi(Request $request, $license_id)
{

    $request->validate([
        'username_pembaca' => 'required|exists:pembaca,username_pembaca'
    ], [
        'username_pembaca.exists' => 'Username pembaca tidak ditemukan.'
    ]);

    $license = Lisensi::where('id', $license_id)
        ->where('user_id', Session::get('pelanggan')->id)
        ->first();

    if (!$license || $license->jumlah <= 0) {
        return redirect()->back()->withErrors(['error' => 'Lisensi tidak valid atau jumlah lisensi tidak cukup.']);
    }

    // Kurangi jumlah lisensi pelanggan
    $license->jumlah -= 1;

    // Jika jumlah lisensi mencapai 0, hapus lisensi
    if ($license->jumlah == 0) {
        $license->delete();
    } else {
        // Jika tidak, simpan perubahan jumlah lisensi
        $license->save();
    }

    // Cari pembaca berdasarkan username
    $pembaca = Pembaca::where('username_pembaca', $request->input('username_pembaca'))->first();

    // Periksa apakah pembaca sudah memiliki lisensi untuk ebook ini dengan waktu aktivasi dan expired yang sama
    $existingLicense = Lisensi::where('user_id', $pembaca->id)
        ->where('ebook_id', $license->ebook_id)
        ->where('waktu_mulai', $license->waktu_mulai)
        ->where('waktu_berakhir', $license->waktu_berakhir)
        ->first();

    if ($existingLicense) {
        // Jika lisensi sudah ada, tambahkan jumlah lisensi
        $existingLicense->jumlah += 1;
        $existingLicense->save();
    } else {
        // Jika lisensi belum ada, buat lisensi baru untuk pembaca
        Lisensi::create([
            'transaksi_id' => $license->transaksi_id,
            'user_id' => $pembaca->id,
            'role_user' => 'pembaca',
            'ebook_id' => $license->ebook_id,
            'link_ebook' => $license->link_ebook,
            'waktu_mulai' => $license->waktu_mulai,
            'waktu_berakhir' => $license->waktu_berakhir,
            'status' => 'valid',
            'durasi' => $license->durasi,
            'jumlah' => 1
        ]);
    }


    return redirect()->back()->with('success', 'Lisensi berhasil dibagikan.');
}


public function hapusLisensi($license_id)
{

    $license = Lisensi::where('id', $license_id)
        ->where('user_id', Session::get('pelanggan')->id)
        ->first();

    if (!$license) {
        return redirect()->back()->withErrors(['error' => 'Lisensi tidak ditemukan.']);
    }


    $license->delete();

    return redirect()->back()->with('success', 'Lisensi berhasil dihapus.');
}

public function bacaEbook($license_id)
{
    
    $license = Lisensi::where('id', $license_id)
        ->where('user_id', Session::get('pelanggan')->id)
        ->first();

    if (!$license) {
        return redirect()->back()->withErrors(['error' => 'Lisensi tidak ditemukan atau tidak valid.']);
    }

    if ($license->status === 'expired' || ($license->waktu_berakhir && now()->greaterThan($license->waktu_berakhir))) {
        $license->status = 'expired';
        $license->save();
        return redirect()->back()->withErrors(['error' => 'Lisensi Anda telah kedaluwarsa dan Anda tidak dapat mengakses eBook ini lagi.']);
    }

    $ebook = $license->ebook;
    $linkEbook = Storage::url($license->link_ebook); 

    return view('pelanggan.dashboardpelangganbacabuku', compact('ebook', 'linkEbook'));
}

public function dashboardPelangganLengkap(Request $request)
{
    $search = $request->input('search');
    $sortOption = $request->input('sort');

    // Query untuk mengambil semua eBooks
    $query = Ebook::query();

    // Filter berdasarkan pencarian jika ada input pencarian
    if ($search) {
        $query->where('judul', 'LIKE', '%' . $search . '%');
    }

    // Sorting berdasarkan pilihan sortOption
    if ($sortOption === 'name-asc') {
        $query->orderBy('judul', 'asc');
    } elseif ($sortOption === 'name-desc') {
        $query->orderBy('judul', 'desc');
    } elseif ($sortOption === 'price-asc') {
        $query->orderBy('harga_1_bulan', 'asc');
    } elseif ($sortOption === 'price-desc') {
        $query->orderBy('harga_1_bulan', 'desc');
    }

    // Ambil semua eBooks dari database
    $ebooks = $query->get();

    // Mengirimkan data eBooks ke view
    return view('pelanggan.dashboardpelangganmenu', compact('ebooks'));
}


public function searchUsername(Request $request)
{
    $search = $request->input('query');
    $usernames = Pembaca::where('username_pembaca', 'LIKE', '%' . $search . '%')
        ->take(5) 
        ->pluck('username_pembaca'); 
    return response()->json($usernames);
}

public function editProfile()
{
    $pelanggan = Session::get('pelanggan'); 
    return view('pelanggan.dashboardpelangganakun', compact('pelanggan')); 
}

public function updateProfile(Request $request)
{
    
    $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:pelanggans,email_pelanggan,' . Session::get('pelanggan')->id,
        'password' => 'nullable|min:8',
    ]);

    
    $pelanggan = Pelanggan::find(Session::get('pelanggan')->id);

    
    $pelanggan->nama_pelanggan = $request->input('nama');
    $pelanggan->email_pelanggan = $request->input('email');

    
    if ($request->filled('password')) {
        $pelanggan->password_pelanggan = Hash::make($request->input('password'));
    }

    
    $pelanggan->save();

    
    Session::put('pelanggan', $pelanggan);

    return redirect()->route('pelanggan.dashboardpelangganakun')->with('success_profile', 'Profil berhasil diperbarui.');
}


}

