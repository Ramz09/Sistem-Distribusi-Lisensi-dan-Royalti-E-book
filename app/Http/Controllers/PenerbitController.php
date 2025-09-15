<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Penerbit;
use App\Models\Ebook;
use App\Models\Naskah;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\TransaksiEbook;
use App\Models\Lisensi;
use App\Models\Pembaca; 
use App\Models\Pelanggan; 
class PenerbitController extends Controller
{
    public function showLoginForm()
    {
        return view('loginpenerbit');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $penerbit = Penerbit::where('username', $request->username)->first();

    if ($penerbit && Hash::check($request->password, $penerbit->password_penerbit)) {
        Session::put('penerbit_id', $penerbit->id);
        Session::put('penerbit_username', $penerbit->username); 
        Session::put('penerbit_nama', $penerbit->nama_penerbit);
        return redirect()->route('penerbit.dashboard');
    } else {
        return back()->withErrors(['username' => 'Invalid username or password.']);
    }
}


    public function logout(Request $request)
    {
        Session::forget('penerbit_id');
        Session::forget('penerbit_nama'); 
        return redirect()->route('loginpenerbit')->with('success', 'Anda berhasil logout.');
    }
    public function deleteNaskah($id)
{
    try {
        $naskah = Naskah::findOrFail($id);
        
        
        if (Storage::exists($naskah->naskah)) {
            Storage::delete($naskah->naskah);
        }

        
        $naskah->delete();

        return redirect()->route('penerbit.showNaskahList')->with('success', 'Naskah berhasil dihapus.');
    } catch (\Exception $e) {
        return redirect()->route('penerbit.showNaskahList')->withErrors(['error' => 'Gagal menghapus naskah.']);
    }
}


    public function dashboard()
    {
        $penerbitId = Session::get('penerbit_id');
        
        
        $ebooks = Ebook::where('ebooks.penerbit_id', $penerbitId)
            ->leftJoin('penulis', 'ebooks.penulis_id', '=', 'id_penulis') 
            ->select('ebooks.*', 'penulis.namapenulis') 
            ->orderBy('created_at', 'desc') 
        ->paginate(10); 
        return view('penerbit.dashboardpenerbit', compact('ebooks'));
    }

    public function addEbook(Request $request)
    {
        try {
            $request->validate([
                'judul' => 'required|string|max:255',
                'tahun_terbit' => 'required|integer',
                'penulis' => 'required|string|max:255',
                'harga_1_bulan' => 'required|numeric',
                'harga_12_bulan' => 'required|numeric',
                'harga_permanen' => 'required|numeric',
                'cover' => 'required|image|mimes:jpg,png|max:10000',
                'link_ebook' => 'required|mimes:pdf,docx,doc|max:30000',
                'sinopsis' => 'required|string',
            ]);
    
            $penerbitId = Session::get('penerbit_id');
    
            
            $coverPath = $request->file('cover')->store('covers', 'public');
    
            
            $filePath = $request->file('link_ebook')->store('ebooks', 'public');
    
            Ebook::create([
                'judul' => $request->judul,
                'tahun_terbit' => $request->tahun_terbit,
                'penulis' => $request->penulis,
                'harga_1_bulan' => $request->harga_1_bulan,
                'harga_12_bulan' => $request->harga_12_bulan,
                'harga_permanen' => $request->harga_permanen,
                'persentase_royalti' => 0, 
                'cover' => $coverPath,
                'link_ebook' => $filePath,
                'sinopsis' => $request->sinopsis,
                'penerbit_id' => $penerbitId,
            ]);
    
            return redirect()->route('penerbit.dashboard')->with('upload_success', 'Ebook berhasil ditambahkan');
        } catch (\Exception $e) {
            Log::error('Error adding ebook: ' . $e->getMessage());
            return back()->withErrors(['error' => 'There was an error saving the ebook.']);
        }
    }

    public function editEbook(Request $request, $id)
    {
        try {
            $request->validate([
                'judul' => 'required|string|max:255',
                'tahun_terbit' => 'required|integer',
                'harga_1_bulan' => 'required|numeric',
                'harga_12_bulan' => 'required|numeric',
                'harga_permanen' => 'required|numeric',
                'persentase_royalti' => 'required|numeric|min:0|max:100', 
                'cover' => 'sometimes|image|mimes:jpg,png',
                'link_ebook' => 'sometimes|mimes:pdf',
                'sinopsis' => 'required|string',
            ]);
    
            $ebook = Ebook::findOrFail($id);
    
            if ($request->hasFile('cover')) {
                Storage::disk('public')->delete($ebook->cover);
                $coverPath = $request->file('cover')->store('covers', 'public');
                $ebook->cover = $coverPath;
            }
    
            if ($request->hasFile('link_ebook')) {
                Storage::disk('public')->delete($ebook->link_ebook);
                $filePath = $request->file('link_ebook')->store('ebooks', 'public');
                $ebook->link_ebook = $filePath;
            }
    
            $ebook->update([
                'judul' => $request->judul,
                'tahun_terbit' => $request->tahun_terbit,
                'harga_1_bulan' => $request->harga_1_bulan,
                'harga_12_bulan' => $request->harga_12_bulan,
                'harga_permanen' => $request->harga_permanen,
                'persentase_royalti' => $request->persentase_royalti, 
                'sinopsis' => $request->sinopsis,
            ]);
    
            return redirect()->route('penerbit.dashboard')->with('update_success', 'Naskah berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()->with('error_edit', 'Edit Ebook Gagal');
        }
    }
    

    public function deleteEbook($id)
    {
        $ebook = Ebook::findOrFail($id);
        Storage::disk('public')->delete($ebook->cover);
        Storage::disk('public')->delete($ebook->link_ebook);
        $ebook->delete();

        return redirect()->route('penerbit.dashboard')->with('delete_success', 'Naskah berhasil diperbarui');
    }
    public function getEbook($id)
{
    try {
        $ebook = Ebook::findOrFail($id);
        return response()->json($ebook);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ebook not found'], 404);
    }
}
public function showNaskahList()
{
    $penerbitId = Session::get('penerbit_id');

    // Filter naskah berdasarkan penerbit yang sedang login
    $naskahs = Naskah::where('penerbit_id', $penerbitId) // Tambahkan filter penerbit_id
                     ->with('penulis','ebook')
                     ->orderBy('created_at', 'desc') // Urutkan berdasarkan waktu terbaru
                     ->paginate(10); // Paginate dengan 10 data per halaman

    return view('penerbit.dashboardpenerbitnaskah', compact('naskahs'));
}


public function updateNaskahLink(Request $request, $id)
{
    $request->validate([
        'link_ebook' => 'required|string|max:255',
    ]);

    $naskah = Naskah::findOrFail($id);

    
    if ($naskah->penerbit_id !== Session::get('penerbit_id')) {
        return back()->withErrors(['error' => 'Anda tidak memiliki izin untuk mengedit naskah ini.']);
    }

    
    $naskah->link_ebook = $request->link_ebook;
    $naskah->save();

    return redirect()->route('penerbit.showNaskahList')->with('success', 'Link Ebook berhasil diperbarui');
}

public function addEbookFromNaskah(Request $request)
{
    try {
        $existingEbook = Ebook::where('naskah_id', $request->naskah_id)->first();
        if ($existingEbook) {
            return redirect()->back()->with('error', 'Ebook untuk naskah ini sudah ada.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'harga_1_bulan' => 'required|numeric',
            'harga_12_bulan' => 'required|numeric',
            'harga_permanen' => 'required|numeric',
            'persentase_royalti' => 'required|numeric|min:0|max:100',
            'sinopsis' => 'required|string',
            'cover' => 'required|image|mimes:jpg,png',
            'link_ebook' => 'required|mimes:pdf', 
        ]);

        $penerbitId = Session::get('penerbit_id');
        $naskah = Naskah::findOrFail($request->naskah_id);

        
        $coverPath = $request->file('cover')->store('covers', 'public');

        
        $ebookPath = $request->file('link_ebook')->store('ebooks', 'public');

        
        Ebook::create([
            'judul' => $request->judul,
            'tahun_terbit' => $request->tahun_terbit,
            'penulis_id' => $naskah->penulis_id,
            'naskah_id' => $naskah->id,
            'harga_1_bulan' => $request->harga_1_bulan,
            'harga_12_bulan' => $request->harga_12_bulan,
            'harga_permanen' => $request->harga_permanen,
            'persentase_royalti' => $request->persentase_royalti,
            'cover' => $coverPath,
            'link_ebook' => $ebookPath,
            'sinopsis' => $request->sinopsis,
            'penerbit_id' => $penerbitId,
        ]);

        return redirect()->route('penerbit.showNaskahList')->with('upload_success', 'Ebook Berhasil Ditambahkan');
    } catch (\Exception $e) {

        
        return redirect()->back()->with('upload_error', 'Ebook Gagal Ditambahkan');
    }
}
 

public function showTransaksiList()
{
    $penerbitId = Session::get('penerbit_id');

    // Ambil semua transaksi milik penerbit yang sedang login
    $transaksis = TransaksiEbook::where('penerbit_id', $penerbitId)
        ->with('ebook') // Memuat relasi ebook
        ->orderBy('created_at', 'desc') // Urutkan berdasarkan waktu transaksi
        ->paginate(10); // 10 data per halaman

    foreach ($transaksis as $transaksi) {
        // Cek role_user untuk menentukan relasi yang digunakan
        if ($transaksi->role_user === 'pembaca') {
            $transaksi->user = Pembaca::find($transaksi->user_id);
        } else {
            $transaksi->user = Pelanggan::find($transaksi->user_id);
        }
    }

    return view('penerbit.dashboardpenerbittransaksi', compact('transaksis'));
}




public function approveTransaksi($id)
{
    $transaksi = TransaksiEbook::findOrFail($id);
    $transaksi->status = 'Berhasil';
    $transaksi->save();

    $ebook = $transaksi->ebook;

    // Membuat lisensi jika lebih dari 1 bulan
    if ($transaksi->jumlah_1_bulan > 0) {
        $this->generateLicenses($transaksi, $ebook, $transaksi->jumlah_1_bulan, 1); // 1 Bulan
    }

    if ($transaksi->jumlah_12_bulan > 0) {
        $this->generateLicenses($transaksi, $ebook, $transaksi->jumlah_12_bulan, 12); // 12 Bulan
    }

    if ($transaksi->jumlah_permanen > 0) {
        $this->generateLicenses($transaksi, $ebook, $transaksi->jumlah_permanen, 0); // Permanen
    }

    return redirect()->back()->with('success', 'Transaksi berhasil disetujui.');
}


public function rejectTransaksi($id)
{
    $transaksi = TransaksiEbook::findOrFail($id);
    $transaksi->status = 'Ditolak';
    $transaksi->save();

    return redirect()->back()->with('success', 'Transaksi berhasil ditolak.');
}
public function dashboardRoyalti()
{
    // Carbon::setTestNow(Carbon::now()->addMonth());
    $penerbitId = Session::get('penerbit_id');
    
    // Ambil semua transaksi 'Berhasil' untuk perhitungan total pendapatan dan royalti
    $allTransaksis = TransaksiEbook::where('penerbit_id', $penerbitId)
        ->where('status', 'Berhasil')
        ->with('ebook') // Memuat data ebook termasuk persentase royalti
        ->orderBy('created_at', 'desc')
        ->get();
    
    // Total Pendapatan dan Royalti per Penulis
    $totalPendapatan = $allTransaksis->sum('total_harga');
    $totalRoyalti = 0;
    $royaltiPerPenulis = [];
    $royaltiPerPenulisPerBulan = [];

    // Menghitung royalti dan pendapatan
    foreach ($allTransaksis as $transaksi) {
        $royalti = $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
        $totalRoyalti += $royalti;

        // Nama penulis
        $penulis = $transaksi->ebook->penulis->namapenulis ?? 'Unknown';
        if (!isset($royaltiPerPenulis[$penulis])) {
            $royaltiPerPenulis[$penulis] = 0;
        }
        $royaltiPerPenulis[$penulis] += $royalti;

        // Hitung royalti per penulis per bulan
        $bulan = $transaksi->created_at->format('Y-m');
        if (!isset($royaltiPerPenulisPerBulan[$penulis][$bulan])) {
            $royaltiPerPenulisPerBulan[$penulis][$bulan] = 0;
        }
        $royaltiPerPenulisPerBulan[$penulis][$bulan] += $royalti;
    }

    // Kelompokkan transaksi per bulan untuk pendapatan bulanan
    $pendapatanBulanan = $allTransaksis->groupBy(function ($transaksi) {
        return $transaksi->created_at->format('Y-m');
    })->map(function ($group) {
        return [
            'total_pendapatan' => $group->sum('total_harga'),
            'total_royalti' => $group->sum(function ($transaksi) {
                return $transaksi->ebook->persentase_royalti / 100 * $transaksi->total_harga;
            }),
        ];
    });

    // Ambil transaksi terbaru untuk ditampilkan dengan pagination
    $transaksis = TransaksiEbook::where('penerbit_id', $penerbitId)
        ->where('status', 'Berhasil')
        ->with(['ebook']) // Memuat relasi ebook dan user
        ->orderBy('created_at', 'desc')
        ->paginate(10); // Paginasi 10 data per halaman

    return view('penerbit.dashboardpenerbitroyalti', compact(
        'totalPendapatan',
        'totalRoyalti',
        'transaksis',
        'royaltiPerPenulis',
        'pendapatanBulanan',
        'royaltiPerPenulisPerBulan'
    ));
    //  Carbon::setTestNow();
    
}


private function generateLicenses($transaksi, $ebook, $quantity, $durasi)
{
    
    if ($quantity <= 0) {
        return; 
    }

    
    $existingLicense = Lisensi::where('transaksi_id', $transaksi->id)
        ->where('user_id', $transaksi->user_id)
        ->where('ebook_id', $ebook->id)
        ->where('durasi', $durasi)
        ->first();

    if ($existingLicense) {
       
        $existingLicense->jumlah += $quantity;
        $existingLicense->save();
    } else {
      
        $waktuMulai = now();
        $waktuBerakhir = $durasi === 0 ? null : $waktuMulai->copy()->addMonths($durasi);

        Lisensi::create([
            'transaksi_id' => $transaksi->id,
            'user_id' => $transaksi->user_id, 
            'role_user' => $transaksi->role_user, 
            'ebook_id' => $ebook->id,
            'link_ebook' => $ebook->link_ebook,
            'waktu_mulai' => $waktuMulai,
            'waktu_berakhir' => $waktuBerakhir,
            'status' => 'valid',
            'durasi' => $durasi,
            'jumlah' => $quantity,
        ]);
    }
}




public function editProfile()
{
    $penerbitId = Session::get('penerbit_id');
    $penerbit = Penerbit::findOrFail($penerbitId);
    return view('penerbit.dashboardpenerbitakun', compact('penerbit'));
}



public function updateProfile(Request $request)
{
    $penerbitId = Session::get('penerbit_id');
    $penerbit = Penerbit::findOrFail($penerbitId);

    $request->validate([
        'alamat_penerbit' => 'nullable|string|max:255',
        'no_telepon_penerbit' => 'nullable|string|max:15',
        'email_penerbit' => 'nullable|email|max:255',
        'password' => 'nullable|string|min:8', 
    ]);

    
    $penerbit->update([
        'alamat_penerbit' => $request->alamat_penerbit,
        'no_telepon_penerbit' => $request->no_telepon_penerbit,
        'email_penerbit' => $request->email_penerbit,
    ]);

    
    if ($request->filled('password')) {
        $penerbit->password_penerbit = Hash::make($request->password);
        $penerbit->save();
    }

    return redirect()->route('penerbit.dashboardpenerbitakun')->with('success', 'Akun berhasil diperbarui');
}





}

