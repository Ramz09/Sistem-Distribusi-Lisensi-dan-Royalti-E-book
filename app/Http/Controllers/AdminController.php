<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Penerbit;
use App\Models\Ebook;

class AdminController extends Controller
{

    public function showSignupForm()
    {
        return view('signupadmin');
    }

    public function signup(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:admins',
            'password' => 'required|min:6',
        ]);

        $admin = new Admin();
        $admin->username = $request->username;
        $admin->password = Hash::make($request->password);
        $admin->password = $request->password;
        $admin->save();

        Session::flash('success', 'Pendaftaran berhasil');
        return redirect()->route('loginadmin');
    }

    public function showLoginForm()
    {
        return view('loginadmin');
    }

    public function login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $admin = Admin::where('username', $request->username)->first();

    if ($admin && Hash::check($request->password, $admin->password)) {
        Session::put('id', $admin->id);
        return redirect()->route('admin.dashboard');
    } else {
        return back()->withErrors(['username' => 'Username atau password salah']);
    }
}


    public function logout()
    {
        Session::flush();
        return redirect()->route('loginadmin')->with('success', 'Anda berhasil logout.');
    }
    public function dashboard()
    {
        $penerbits = Penerbit::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.dashboardadmin', compact('penerbits'));
   
    }

    public function addPublisher(Request $request)
{

    $validatedData = $request->validate([
        'username' => 'required|string|max:255|unique:penerbits',
        'nama_penerbit' => 'required|string|max:255|unique:penerbits',
        'alamat_penerbit' => 'required|string|max:255',
        'no_telepon_penerbit' => 'required|string|max:15',
        'email_penerbit' => 'required|string|email|max:255|unique:penerbits',
        'password_penerbit' => 'required|string|min:8',
    ]);
    
    Penerbit::create([
        'username' => $validatedData['username'],
        'nama_penerbit' => $validatedData['nama_penerbit'],
        'alamat_penerbit' => $validatedData['alamat_penerbit'],
        'no_telepon_penerbit' => $validatedData['no_telepon_penerbit'],
        'email_penerbit' => $validatedData['email_penerbit'],
        'password_penerbit' => Hash::make($validatedData['password_penerbit']),
    ]);

    return redirect()->route('admin.dashboard')->with('success', 'Penerbit added successfully.');
}


public function editPublisher(Request $request, $id)
{
    $penerbit = Penerbit::findOrFail($id);
    
    $validatedData = $request->validate([
        'username' => 'required|string|max:255|unique:penerbits,username,' . $id,
        'nama_penerbit' => 'required|string|max:255|unique:penerbits,nama_penerbit,' . $id,
        'alamat_penerbit' => 'required|string|max:255',
        'no_telepon_penerbit' => 'required|string|max:15',
        'email_penerbit' => 'required|string|email|max:255|unique:penerbits,email_penerbit,' . $id,
        'password_penerbit' => 'nullable|string|min:8',
    ]);
    
    $penerbit->username = $validatedData['username'];
    $penerbit->nama_penerbit = $validatedData['nama_penerbit'];
    $penerbit->alamat_penerbit = $validatedData['alamat_penerbit'];
    $penerbit->no_telepon_penerbit = $validatedData['no_telepon_penerbit'];
    $penerbit->email_penerbit = $validatedData['email_penerbit'];
    
    if (!empty($validatedData['password_penerbit'])) {
        $penerbit->password_penerbit = Hash::make($validatedData['password_penerbit']);
    }
    
    $penerbit->save();

    return redirect()->route('admin.dashboard')->with('success', 'Penerbit updated successfully.');
}


    public function deletePublisher($id)
    {
        $penerbit = Penerbit::findOrFail($id);
        $penerbit->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Penerbit deleted successfully.');
    }
    public function getPublisher($id)
{
    $penerbit = Penerbit::findOrFail($id);
    return response()->json($penerbit);
}


}
