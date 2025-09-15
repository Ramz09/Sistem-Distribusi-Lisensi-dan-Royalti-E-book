<?php

namespace App\Http\Controllers;

use App\Models\Pembaca;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\Ebook;
use App\Models\TransaksiEbook;
use Illuminate\Support\Facades\Log;
use App\Models\Lisensi;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
class PembacaController extends Controller
{

    public function landingpembaca()
    {
       
        $ebooks = Ebook::inRandomOrder()->take(8)->get();

        
        return view('landingpembaca', compact('ebooks'));
    }

    
    public function showSignupForm()
    {
        return view('signuppembaca');  
    }

    
    public function showLoginForm()
    {
        return view('loginpembaca');  
    }

    public function dashboardpembaca()
    {
        $pembaca = Session::get('pembaca'); 
        $ebooks = Ebook::inRandomOrder()->take(8)->get();

        
        return view('pembaca.dashboardpembaca', compact('ebooks'));
    }

   
    public function signup(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|unique:pembaca,username_pembaca',
            'email' => 'required|email|unique:pembaca,email_pembaca',
            'password' => 'required|min:6',
            'nama' => 'required'
        ], [
            'username.unique' => 'Username ini sudah terdaftar.',
            'email.unique' => 'Email ini sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'password.min' => 'Password minimal harus 6 karakter.'
        ]);

        // Simpan data pembaca
        Pembaca::create([
            'username_pembaca' => $validatedData['username'],
            'email_pembaca' => $validatedData['email'],
            'password_pembaca' => $validatedData['password'],  
            'nama_pembaca' => $validatedData['nama']
        ]);

        
        return redirect()->route('loginpembaca')->with('success', 'Akun berhasil dibuat, silakan login.');
    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

       
        $pembaca = Pembaca::where('username_pembaca', $request->username)->first();

        
        if ($pembaca && Hash::check($request->password, $pembaca->password_pembaca)) {
            
            Session::put('pembaca', $pembaca);

          
            return redirect()->route('pembaca.dashboardpembaca');
        } else {
            
            return back()->withErrors(['login_error' => 'Username atau password salah.']);
        }
    }

   
    public function dashboard()
    {
          
        if (Session::has('pembaca')) {
            return view('pembaca/dashboardpembaca');  
        } else {
            return redirect()->route('loginpembaca'); 
        }
    }

   
    public function logout()
    {
       
        Session::forget('pembaca');

        
        return redirect()->route('loginpembaca')->with('success', 'Anda berhasil logout.');
    }
    public function showEbookDetail($id)
    {
        $ebook = Ebook::findOrFail($id);
        return view('pembaca.detailitem', compact('ebook'));
    }
    public function submitPayment(Request $request, $ebookId)
    {

        $request->validate([
            'qty1' => 'required|integer|min:0',
            'qty12' => 'required|integer|min:0',
            'qtyP' => 'required|integer|min:0',
            'bukti_pembayaran' => 'required|file|mimes:pdf,jpg,jpeg,png',
        ]);
    
        $pembaca = Session::get('pembaca');    
        if (!$pembaca) {
            Log::error('Pembaca tidak ditemukan dalam session');
            return response()->json([
                'success' => false,
                'message' => 'Pembaca tidak ditemukan dalam session'
            ]);
        } 
        $ebook = Ebook::findOrFail($ebookId);

        $totalHarga = ($request->input('qty1') * $ebook->harga_1_bulan) +
                      ($request->input('qty12') * $ebook->harga_12_bulan) +
                      ($request->input('qtyP') * $ebook->harga_permanen);
    
        
        $buktiPembayaran = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
    
        
        TransaksiEbook::create([
            'user_id' => $pembaca->id, 
            'role_user' => 'pembaca',   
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
    
    

public function dashboardPembacaTransaksi()
{
    $pembaca = Session::get('pembaca');
    
    
    $transaksi = TransaksiEbook::where('user_id', $pembaca->id)
        ->where('role_user', 'pembaca')
        ->with('ebook.penerbit')
        ->orderBy('created_at', 'desc') 
        ->paginate(10); 

    return view('pembaca.dashboardpembacatransaksi', compact('transaksi'));
}
public function dashboardPembacaLisensi()
{
    $pembaca = Session::get('pembaca'); 
//  Carbon::setTestNow(Carbon::now()->addMonth());
    if (!$pembaca) {
        return redirect()->route('loginpembaca')->withErrors(['error' => 'Anda harus login terlebih dahulu.']);
    }

    // Mengambil lisensi yang dimiliki oleh pembaca berdasarkan user_id
    $licenses = Lisensi::where('user_id', $pembaca->id)
        ->where('jumlah', '>', 0) // Hanya menampilkan lisensi yang jumlahnya > 0
        ->with('ebook') // Memuat relasi ke ebook
        ->orderBy('waktu_mulai', 'desc')
        ->paginate(10); // Pagination 10 per halaman
        
    // Update status untuk lisensi yang sudah kadaluarsa
    foreach ($licenses as $license) {
        if ($license->waktu_berakhir && now()->greaterThan($license->waktu_berakhir)) {
            $license->status = 'expired';
            $license->save();
        }
    }

    return view('pembaca.dashboardpembacalisensi', compact('licenses'));
    //         Carbon::setTestNow(); // Reset the test time
    // return response($view);
}

public function bacaEbook($license_id)
{
    
    $pembaca = Session::get('pembaca');

    
    $license = Lisensi::where('id', $license_id)
        ->where('user_id', $pembaca->id) 
        ->where('role_user', 'pembaca')  
        ->first();

    
    if (!$license) {
        return redirect()->back()->withErrors(['error' => 'Lisensi tidak ditemukan atau tidak valid.']);
    }

    // Cek apakah lisensi sudah expired
    if ($license->status === 'expired' || ($license->waktu_berakhir && now()->greaterThan($license->waktu_berakhir))) {
        // Perbarui status lisensi menjadi expired jika sudah kadaluwarsa
        $license->status = 'expired';
        $license->save();

        return redirect()->back()->withErrors(['error' => 'Lisensi Anda telah kedaluwarsa dan Anda tidak dapat mengakses eBook ini lagi.']);
    }

    
    $ebook = $license->ebook;
    $linkEbook = Storage::url($license->link_ebook); 

    
    return view('pembaca.dashboardpembacabacabuku', compact('ebook', 'linkEbook'));
}

public function dashboardPembacaLengkap(Request $request)
{
    $search = $request->input('search');
    $sortOption = $request->input('sort');

    
    $query = Ebook::query();

    
    if ($search) {
        $query->where('judul', 'LIKE', '%' . $search . '%');
    }

    
    if ($sortOption === 'name-asc') {
        $query->orderBy('judul', 'asc');
    } elseif ($sortOption === 'name-desc') {
        $query->orderBy('judul', 'desc');
    } elseif ($sortOption === 'price-asc') {
        $query->orderBy('harga_1_bulan', 'asc');
    } elseif ($sortOption === 'price-desc') {
        $query->orderBy('harga_1_bulan', 'desc');
    }

    
    $ebooks = $query->get();

    
    return view('pembaca.dashboardpembacamenu', compact('ebooks'));
}

public function editProfile()
{
    $pembaca = Session::get('pembaca');
    return view('pembaca.dashboardpembacaakun', compact('pembaca'));
}

public function updateProfile(Request $request)
{
    $pembaca = Session::get('pembaca');
    $validatedData = $request->validate([
        'nama' => 'required|string|max:255',
        'email' => 'required|email|unique:pembaca,email_pembaca,' . $pembaca->id,
        'password' => 'nullable|min:6'
    ]);

    
    $pembaca->nama_pembaca = $validatedData['nama'];
    $pembaca->email_pembaca = $validatedData['email'];
    
    
    if ($request->filled('password')) {
        $pembaca->password_pembaca = bcrypt($validatedData['password']);
    }

    $pembaca->save();

    
    Session::put('pembaca', $pembaca);

    return redirect()->route('pembaca.dashboardpembacaakun')->with('success_profile', 'Profil berhasil diperbarui.');
}

}
