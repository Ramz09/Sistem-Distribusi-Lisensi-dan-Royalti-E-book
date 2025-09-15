<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenulisController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PenerbitController;
use App\Models\Penerbit;
use App\Http\Controllers\PembacaController;
use App\Models\Penulis;
use App\Http\Controllers\PelangganController;
use App\Http\Middleware\PembacaAuth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/landingpage', function () {
    return view('landing');
});
Route::get('/pelanggan', function () {
    return view('pelanggan/dashboardpelangganmenu');
});

Route::get('/signuppenulis', [PenulisController::class, 'showSignupForm']);
Route::post('/signuppenulis', [PenulisController::class, 'register'])->name('penulis.signup');
Route::get('/loginpenulis', [PenulisController::class, 'showLoginForm'])->name('loginpenulis');
Route::post('/loginpenulis', [PenulisController::class, 'login'])->name('penulis.login');

Route::middleware(['penulis.auth'])->group(function () {
    Route::get('/penulis/dashboardpenulis', [PenulisController::class, 'dashboard'])->name('penulis.dashboardpenulis');
    Route::post('/penulis/logout', [PenulisController::class, 'logout'])->name('penulis.logout');
    Route::post('penulis/add-naskah', [PenulisController::class, 'addNaskah'])->name('penulis.addNaskah');
Route::put('penulis/edit-naskah/{id}', [PenulisController::class, 'editNaskah'])->name('penulis.editNaskah');
// Route::delete('penulis/delete-naskah/{id}', [PenulisController::class, 'deleteNaskah'])->name('penulis.deleteNaskah');
Route::get('penulis/naskah/{id}', [PenulisController::class, 'getNaskah'])->name('penulis.getNaskah');
Route::get('penulis/dashboardpenulisroyalti', [PenulisController::class, 'dashboardRoyalti'])->name('penulis.dashboardpenulisroyalti');
Route::get('/penulis/search-penerbit', [PenulisController::class, 'searchPenerbit']);
Route::get('/penulis/dashboardpenulisebook', [PenulisController::class, 'dashboardEbook'])->name('penulis.dashboardpenulisebook');
Route::get('/penulis/edit-profile', [PenulisController::class, 'editProfile'])->name('penulis.dashboardpenulisakun');
    Route::put('/penulis/update-profile', [PenulisController::class, 'updateProfile'])->name('penulis.updateProfile');
});

Route::get('/signupadmin', [AdminController::class, 'showSignupForm'])->name('signupadmin');
Route::post('/signupadmin', [AdminController::class, 'signup'])->name('admin.signup');
Route::get('/loginadmin', [AdminController::class, 'showLoginForm'])->name('loginadmin');
Route::post('/loginadmin', [AdminController::class, 'login'])->name('admin.login');
Route::post('/logoutadmin', [AdminController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin.auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/publisher/add', [AdminController::class, 'addPublisher'])->name('admin.publisher.add');
    Route::post('/admin/publisher/edit/{id}', [AdminController::class, 'editPublisher'])->name('admin.publisher.edit');
    Route::post('/admin/publisher/delete/{id}', [AdminController::class, 'deletePublisher'])->name('admin.publisher.delete');
    Route::get('/admin/publisher/{id}', [AdminController::class, 'getPublisher']);
    Route::get('/admin/dashboardroyalti', [AdminController::class, 'showRoyalties'])->name('admin.dashboardadminroyalti');
    Route::put('/admin/edit-royalti/{id}', [AdminController::class, 'updateRoyalti'])->name('admin.editRoyalti');
    Route::get('/admin/royalti/{id}', [AdminController::class, 'getRoyalti'])->name('admin.getRoyalti');

});


Route::get('/loginpenerbit', [PenerbitController::class, 'showLoginForm'])->name('loginpenerbit');
Route::post('/loginpenerbit', [PenerbitController::class, 'login'])->name('penerbit.login');
Route::post('/logoutpenerbit', [PenerbitController::class, 'logout'])->name('penerbit.logout');

Route::middleware(['penerbit.auth'])->group(function () {
    Route::get('penerbit/dashboard', [PenerbitController::class, 'dashboard'])->name('penerbit.dashboard');
    Route::post('penerbit/add-ebook', [PenerbitController::class, 'addEbook'])->name('penerbit.addEbook');
    Route::put('penerbit/edit-ebook/{id}', [PenerbitController::class, 'editEbook'])->name('penerbit.editEbook');
    Route::delete('penerbit/delete-ebook/{id}', [PenerbitController::class, 'deleteEbook'])->name('penerbit.deleteEbook');
    Route::get('penerbit/ebook/{id}', [PenerbitController::class, 'getEbook'])->name('penerbit.getEbook'); // API untuk mengambil data eBook tertentu
    Route::get('penerbit/naskah-list', [PenerbitController::class, 'showNaskahList'])->name('penerbit.showNaskahList');
    Route::put('penerbit/update-naskah/{id}', [PenerbitController::class, 'updateNaskahLink'])->name('penerbit.updateNaskahLink');
    Route::post('penerbit/add-ebook-from-naskah', [PenerbitController::class, 'addEbookFromNaskah'])->name('penerbit.addEbookFromNaskah');
    Route::get('/penerbit/transaksi', [PenerbitController::class, 'showTransaksiList'])->name('penerbit.transaksi');
    Route::get('/penerbit/transaksi/approve/{id}', [PenerbitController::class, 'approveTransaksi']);
    Route::get('/penerbit/transaksi/reject/{id}', [PenerbitController::class, 'rejectTransaksi']);
    Route::get('/penerbit/dashboardroyalti', [PenerbitController::class, 'dashboardRoyalti'])->name('penerbit.dashboardroyalti');
    Route::delete('penerbit/delete-naskah/{id}', [PenerbitController::class, 'deleteNaskah'])->name('penerbit.deleteNaskah');
    Route::get('/penerbit/edit-akun', [PenerbitController::class, 'editProfile'])->name('penerbit.dashboardpenerbitakun');
    Route::put('/penerbit/update-akun', [PenerbitController::class, 'updateProfile'])->name('penerbit.updateProfile');
});


Route::get('/loginpelanggan', [PelangganController::class, 'showLoginForm'])->name('loginpelanggan');
Route::get('/landingpelanggan', [PelangganController::class, 'landingpelanggan'])->name('landingpelanggan');
Route::get('/signuppelanggan', [PelangganController::class, 'showSignupForm'])->name('signuppelanggan');
Route::post('/signuppelanggan', [PelangganController::class, 'register'])->name('pelanggan.register');
Route::post('/loginpelanggan', [PelangganController::class, 'login'])->name('pelanggan.login');
Route::post('/logoutpelanggan', [PelangganController::class, 'logout'])->name('pelanggan.logout');
Route::middleware(['pelanggan.auth'])->group(function () {
    Route::get('/dashboardpelanggan', [PelangganController::class, 'dashboardpelanggan'])->name('pelanggan.dashboardpelanggan');
    Route::get('/ebook/{id}', [PelangganController::class, 'showEbookDetail'])->name('ebook.detail');
    Route::post('/submit-payment/{ebook}', [PelangganController::class, 'submitPayment'])->name('pelanggan.submitPayment');
    Route::get('/dashboardpelanggantransaksi', [PelangganController::class, 'dashboardPelangganTransaksi'])->name('pelanggan.transaksi');
    Route::get('/dashboardpelangganlisensi', [PelangganController::class, 'dashboardPelangganLisensi'])->name('pelanggan.lisensi');
    // Route::get('/download-ebook/{license_id}', [PelangganController::class, 'downloadEbook'])->name('pelanggan.downloadEbook');
    Route::post('/bagikan-lisensi/{license_id}', [PelangganController::class, 'bagikanLisensi'])->name('pelanggan.bagikanLisensi');
Route::delete('/hapus-lisensi/{license_id}', [PelangganController::class, 'hapusLisensi'])->name('pelanggan.hapusLisensi');
Route::get('/baca-ebook/{license_id}', [PelangganController::class, 'bacaEbook'])->name('pelanggan.bacaEbook');
Route::get('/dashboardpelangganlengkap', [PelangganController::class, 'dashboardPelangganLengkap'])->name('pelanggan.dashboardpelangganlengkap');
Route::get('/pelanggan/search-username', [PelangganController::class, 'searchUsername'])->name('pelanggan.searchUsername');
Route::get('/dashboardpelanggan/edit-profile', [PelangganController::class, 'editProfile'])->name('pelanggan.dashboardpelangganakun');
Route::put('/dashboardpelanggan/update-profile', [PelangganController::class, 'updateProfile'])->name('pelanggan.updateProfile');


});

Route::get('/landingpembaca', [PembacaController::class, 'landingpembaca'])->name('landingpembaca');
Route::get('/signuppembaca', [PembacaController::class, 'showSignupForm'])->name('signuppembaca');
Route::get('/loginpembaca', [PembacaController::class, 'showLoginForm'])->name('loginpembaca');
Route::post('/signuppembaca', [PembacaController::class, 'signup'])->name('pembaca.signup');
Route::post('/loginpembaca', [PembacaController::class, 'login'])->name('pembaca.login');
Route::post('/logoutpembaca', [PembacaController::class, 'logout'])->name('pembaca.logout');
Route::middleware(['pembaca.auth'])->group(function () {
    Route::get('/dashboardpembaca', [PembacaController::class, 'dashboardpembaca'])->name('pembaca.dashboardpembaca');
    Route::get('/pembaca-ebook/{id}', [PembacaController::class, 'showEbookDetail'])->name('ebook.detailpembaca');
    Route::get('/dashboardpembacatransaksi', [PembacaController::class, 'dashboardPembacaTransaksi'])->name('pembaca.dashboardPembacaTransaksi');
    Route::post('/submit-payment-pembaca/{ebook}', [PembacaController::class, 'submitPayment'])->name('pembaca.submitPayment');
    Route::get('/dashboardpembacalisensi', [PembacaController::class, 'dashboardPembacaLisensi'])->name('pembaca.dashboardpembacalisensi');
    // Route::get('/download-ebook-pembaca/{license_id}', [PembacaController::class, 'downloadEbook'])->name('pembaca.downloadEbook');
    Route::get('/baca-ebook-pembaca/{license_id}', [PembacaController::class, 'bacaEbook'])->name('pembaca.bacaEbook');
    Route::get('/dashboardpembacalengkap', [PembacaController::class, 'dashboardPembacaLengkap'])->name('pembaca.dashboardpembacalengkap');
    Route::get('/dashboardpembaca/edit-profile', [PembacaController::class, 'editProfile'])->name('pembaca.dashboardpembacaakun');
    Route::put('/dashboardpembaca/update-profile', [PembacaController::class, 'updateProfile'])->name('pembaca.updateProfile');
});