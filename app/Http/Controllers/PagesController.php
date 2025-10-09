<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\Lelang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PagesController extends Controller
{
    public function landing()
    {
        // Cek apakah ada lelang yang statusnya 'Dibuka' atau 'Ditutup'
        $query = Lelang::where('lelang.status', 'Dibuka')
            ->orWhere('lelang.status', 'Ditutup');
        
        // Pastikan ada lelang sebelum menjalankan query yang kompleks
        if ($query->exists()) {
            $products = $query
                ->join('barang', 'barang.id', '=', 'lelang.id_barang')
                // LEFT JOIN ke tabel history untuk mendapatkan penawaran tertinggi
                // Kami menggunakan subquery yang disematkan untuk mendapatkan penawaran MAX
                ->leftJoin('history', function ($join) {
                    $join->on('lelang.id', '=', 'history.id_lelang')
                        // Kondisi untuk hanya mengambil baris history yang memiliki harga penawaran MAX
                        ->whereRaw('history.penawaran_harga = (
                            SELECT MAX(penawaran_harga) 
                            FROM history 
                            WHERE id_lelang = lelang.id
                        )');
                })
                // Kelompokkan berdasarkan id lelang untuk memastikan kita mendapatkan satu baris per lelang.
                // Walaupun dengan subquery join di atas ini mungkin tidak perlu, 
                // ini adalah praktik yang baik jika query history mengembalikan beberapa baris penawaran MAX yang sama.
                ->groupBy('lelang.id', 'barang.nama_barang', 'barang.harga_awal', 'barang.deskripsi_barang', 'barang.foto', 'history.penawaran_harga')
                ->select(
                    'lelang.id', 
                    'barang.nama_barang', 
                    'barang.harga_awal', 
                    'barang.deskripsi_barang', 
                    'barang.foto', 
                    // Karena kita melakukan GROUP BY, kita hanya perlu menyeleksi penawaran_harga
                    'history.penawaran_harga'
                )
                ->get(); // Ambil SEMUA hasilnya, bukan hanya satu
        } else {
            $products = collect(); // Jika tidak ada lelang, kembalikan Collection kosong
        }

        return view('pages.landing', [
            'products' => $products, // Kirim SEMUA produk ke view
            'title' => 'Lelang | Home'
        ]);
    }

    public function profile()
    {
        $telepon = User::where('users.id', Auth::user()->id)
            ->join('masyarakat', 'users.id', '=', 'masyarakat.id_user')
            ->select('masyarakat.telepon')
            ->first();

        $history = History::join('barang', 'barang.id', '=', 'history.id_barang')
            ->leftJoin('lelang', 'lelang.id', '=', 'history.id_lelang')
            ->select('history.id', 'history.penawaran_harga', 'barang.nama_barang', 'barang.harga_awal', 'lelang.harga_akhir', 'lelang.status')
            ->where('history.id_masyarakat', Auth::user()->id)
            ->get();

        return view('pages.profile-new')->with([
            'telepon' => $telepon,
            'history' => $history,
            'title' => 'Lelang | Profile'
        ]);
    }

    public function about()
    {
        return view('pages.about-new', [
            'title' => 'Lelang | About'
        ]);
    }
}
