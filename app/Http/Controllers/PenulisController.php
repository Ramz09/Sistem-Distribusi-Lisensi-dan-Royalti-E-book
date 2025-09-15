<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penulis;
use App\Models\Naskah;
use App\Models\Penerbit;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\TransaksiEbook;
class PenulisController extends Controller
{
    public function showSignupForm()
    {
        return view('signuppenulis');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'nomorTelepon' => 'required',
            'email' => 'required|email|unique:penulis,emailpenulis',
        ]);

        Penulis::create([
            'usernamepenulis' => $request->username,
            'namapenulis' => $request->nama,
            'alamatpenulis' => $request->alamat,
            'noteleponpenulis' => $request->nomorTelepon,
            'emailpenulis' => $request->email,
            'passwordpenulis' => Hash::make($request->password),
        ]);

        Session::flash('success', 'Pendaftaran berhasil');
        return redirect()->route('loginpenulis');
    }

    public function showLoginForm()
    {
        return view('loginpenulis');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $penulis = Penulis::where('usernamepenulis', $request->username)->first();

        if ($penulis && Hash::check($request->password, $penulis->passwordpenulis)) {
            Session::put('id_penulis', $penulis->id_penulis);
            Session::put('usernamepenulis', $penulis->usernamepenulis);
            Session::put('namapenulis', $penulis->namapenulis);

            return redirect()->route('penulis.dashboardpenulis');
        }

        return back()->withErrors(['loginError' => 'Username atau password salah']);
    }

    public function logout()
    {
        Session::forget(['id_penulis', 'usernamepenulis']);
        return redirect()->route('loginpenulis')->with('success', 'Anda berhasil logout.');
    }

    public function dashboard()
{
    // Dapatkan semua naskah yang dimiliki oleh penulis yang sedang login, beserta data penerbit
    $naskahs = Naskah::where('penulis_id', Session::get('id_penulis'))
                     ->with('penerbit', 'ebook')  // Memuat relasi penerbit dan ebook
                     ->orderBy('created_at', 'desc')  // Mengurutkan dari yang terbaru
                     ->paginate(10); // Menampilkan 10 naskah per halaman

    return view('penulis.dashboardpenulis', compact('naskahs'));
}

public function addNaskah(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'naskah' => 'required',
        'nama_penerbit' => 'required|string|max:255', // Input nama penerbit
    ]);

    
    $penerbit = Penerbit::where('nama_penerbit', $request->nama_penerbit)->first();

    
    if (!$penerbit) {
        return back()->with('error', 'Penerbit tidak ditemukan');
    }

   
    $filePath = $request->file('naskah')->store('naskahs', 'public');

    
    Naskah::create([
        'penulis_id' => Session::get('id_penulis'),
        'judul' => $request->judul,
        'naskah' => $filePath,
        'penerbit_id' => $penerbit->id, 
    ]);

    return redirect()->route('penulis.dashboardpenulis')->with('success', 'Naskah berhasil ditambahkan dan dikirim ke penerbit');
}



public function editNaskah(Request $request, $id)
{
    $naskah = Naskah::where('penulis_id', Session::get('id_penulis'))->findOrFail($id);

    $request->validate([
        'judul' => 'required|string|max:255',
        'naskah' => 'nullable',
        // 'link_ebook' => 'nullable|string',
    ]);

    if ($request->hasFile('naskah')) {
        
        Storage::disk('public')->delete($naskah->naskah);

        
        $filePath = $request->file('naskah')->store('naskahs', 'public');
        $naskah->update(['naskah' => $filePath]);
    }

    $naskah->update([
        'judul' => $request->judul,
        // 'link_ebook' => $request->link_ebook,
    ]);

    return redirect()->route('penulis.dashboardpenulis')->with('update_success', 'Naskah berhasil diperbarui');
}

public function deleteNaskah($id)
{
    $naskah = Naskah::where('penulis_id', Session::get('id_penulis'))->findOrFail($id);

    
    Storage::disk('public')->delete($naskah->naskah);

    
    $naskah->delete();

    return response()->json(['message' => 'Naskah berhasil dihapus'], 200);
}
public function getNaskah($id)
{
    $naskah = Naskah::where('penulis_id', Session::get('id_penulis'))->findOrFail($id);

    return response()->json($naskah);
}

public function dashboardRoyalti()
{
    $penulisId = Session::get('id_penulis');

    // Mengambil transaksi yang statusnya 'Berhasil' dan terkait dengan penulis yang sedang login, dengan paginasi
    $transaksis = TransaksiEbook::whereHas('ebook', function ($query) use ($penulisId) {
        $query->where('penulis_id', $penulisId);
    })
    ->where('status', 'Berhasil')
    ->with(['ebook.penerbit']) 
    ->orderBy('created_at', 'desc')// Memuat relasi penerbit
    ->paginate(10); // Menggunakan paginate untuk membatasi hasil per halaman

    // Query tanpa paginasi untuk menghitung total royalti
    $allTransaksis = TransaksiEbook::whereHas('ebook', function ($query) use ($penulisId) {
        $query->where('penulis_id', $penulisId);
    })
    ->where('status', 'Berhasil')
    ->with(['ebook.penerbit']) // Memuat relasi penerbit
    ->orderBy('created_at', 'desc')
    ->get(); // Mengambil semua data tanpa paginasi

    // Total royalti penulis
    $totalRoyalti = $allTransaksis->sum(function ($transaksi) {
        return $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
    });

    // Royalti bulanan
    $royaltiBulanan = $allTransaksis->groupBy(function ($transaksi) {
        return $transaksi->created_at->format('Y-m');
    })->map(function ($group) {
        return $group->sum(function ($transaksi) {
            return $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
        });
    });
    

    // Royalti per buku
    $royaltiPerBuku = $allTransaksis->groupBy('ebook_id')->map(function ($group) {
        $transaksi = $group->first();
        return [
            'judul' => $transaksi->ebook->judul,
            'penerbit' => $transaksi->ebook->penerbit->nama_penerbit,
            'total_royalti' => $group->sum(function ($transaksi) {
                return $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
            })
        ];
    });

    // Royalti per buku per bulan
    $royaltiPerBukuPerBulan = $allTransaksis->groupBy('ebook_id')->map(function ($group) {
        return $group->groupBy(function ($transaksi) {
            return $transaksi->created_at->format('Y-m'); // Grouping by month
        })->map(function ($groupPerBulan) {
            return $groupPerBulan->sum(function ($transaksi) {
                return $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
            });
        });
    });

    // Memeriksa role_user untuk setiap transaksi di halaman yang dipaginate dan menambahkan nama pengguna
    foreach ($transaksis as $transaksi) {
        if ($transaksi->role_user === 'pembaca') {
            $transaksi->user = \App\Models\Pembaca::find($transaksi->user_id);
        } else {
            $transaksi->user = \App\Models\Pelanggan::find($transaksi->user_id);
        }
    }

    
    return view('penulis.dashboardpenulisroyalti', compact('totalRoyalti', 'royaltiPerBukuPerBulan', 'royaltiBulanan', 'royaltiPerBuku', 'transaksis'));
}



public function searchPenerbit(Request $request)
{
    $query = $request->get('query');

    // Mencari penerbit yang namanya sesuai dengan query
    $penerbits = Penerbit::where('nama_penerbit', 'like', "%{$query}%")
                          ->limit(5) // Batasi hasil pencarian maksimal 5 penerbit
                          ->get();

    return response()->json($penerbits);
}

public function dashboardEbook()
{
    
    $naskahs = Naskah::where('penulis_id', Session::get('id_penulis'))
                     ->with(['ebook', 'ebook.penerbit'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(10); 

    return view('penulis.dashboardpenulisebook', compact('naskahs'));
}


public function editProfile()
{
    
    $penulis = Penulis::findOrFail(Session::get('id_penulis'));
    return view('penulis.dashboardpenulisakun', compact('penulis'));
}

public function updateProfile(Request $request)
{
    $penulis = Penulis::findOrFail(Session::get('id_penulis'));

    $request->validate([
        'nama' => 'required|string|max:255',
        'alamat' => 'required|string',
        'nomorTelepon' => 'required|string|max:15',
        'email' => 'required|email|unique:penulis,emailpenulis,' . $penulis->id_penulis . ',id_penulis',
        'password' => 'nullable|string|min:6',
    ]);

    $penulis->namapenulis = $request->nama;
    $penulis->alamatpenulis = $request->alamat;
    $penulis->noteleponpenulis = $request->nomorTelepon;
    $penulis->emailpenulis = $request->email;

    if ($request->password) {
        $penulis->passwordpenulis = Hash::make($request->password);
    }

    $penulis->save();

    return redirect()->route('penulis.dashboardpenulisakun')->with('success_profile', 'Profil berhasil diperbarui.');
}




}
