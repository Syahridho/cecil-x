<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\Lelang;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $lelang = Lelang::where('status', 'Dibuka')
            ->join('barang', 'barang.id', '=', 'lelang.id_barang')
            // ->leftJoin('history', 'history.id_lelang', '=', 'lelang.id')
            ->leftJoin('history', function ($join) {
                $join->on('lelang.id', '=', 'history.id_lelang')
                    ->whereRaw('history.penawaran_harga = (SELECT MAX(penawaran_harga) FROM history WHERE id_lelang = lelang.id)');
            })
            ->select('lelang.id', 'lelang.created_at', 'barang.nama_barang', 'barang.harga_awal', 'barang.foto', 'history.penawaran_harga')
            ->where(function ($query) {
                $query->whereNull('history.id_lelang')
                    ->orWhere('history.penawaran_harga', function ($subquery) {
                        $subquery->select('penawaran_harga')
                            ->from('history')
                            ->whereColumn('id_lelang', 'lelang.id')
                            ->orderByDesc('penawaran_harga')
                            ->limit(1);
                    });
            })
            ->orderBy('lelang.updated_at', 'desc')
            ->get();

        return view('gallery.index')->with([
            'lelang' => $lelang,
            'title' => 'Lelang | Galeri Lelang',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // 1. Validasi input dasar
        $request->validate([
            'id_lelang' => 'required|numeric',
            'id_masyarakat' => 'required|numeric',
            'penawaran_harga' => 'required|numeric|min:1',
        ]);


        // 2. Verifikasi Kunci Asing (Foreign Key): Cek apakah ID Lelang benar-benar ada
        $lelang = Lelang::find($request->id_lelang);

        if (!$lelang) {
            // Jika Lelang tidak ditemukan, kembalikan error
            return back()->withInput()->withErrors(['id_lelang' => 'ID Lelang tidak valid atau tidak ditemukan.']);
        }
        
        // 3. Ambil ID Barang yang benar dari objek Lelang, BUKAN dari Request
        $id_barang = $lelang->id_barang; // Menggunakan id_barang yang terikat di tabel lelang

        

        // 4. Siapkan data untuk disimpan
        $history = [
            'id_lelang'       => $lelang->id, // Menggunakan ID yang sudah terverifikasi dari objek $lelang
            'id_barang'       => $id_barang, // Menggunakan ID Barang yang benar
            'id_masyarakat'   => $request->id_masyarakat,
            'penawaran_harga' => $request->penawaran_harga,
        ];

        // 5. Simpan ke tabel history
        History::create($history);

        // 6. Redirect dan Notifikasi
        // Ubah 'toast' menjadi notifikasi yang didukung (misalnya, with('success'))
        return redirect('gallery/' . $lelang->id)->with('success', 'Berhasil Melakukan Penawaran!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // Query untuk mengambil detail lelang dan penawaran tertinggi saat ini
        $lelang = Lelang::where('lelang.id', $id)
            ->join('barang', 'barang.id', '=', 'lelang.id_barang')
            ->leftJoin('history', function ($join) {
                $join->on('lelang.id', '=', 'history.id_lelang')
                    ->whereRaw('history.penawaran_harga = (SELECT MAX(penawaran_harga) FROM history WHERE id_lelang = lelang.id)');
            })
            ->select(
                'lelang.id', 
                'lelang.created_at', 
                'lelang.id_barang', 
                // Ambil id_masyarakat lelang (pemenang)
                'lelang.id_masyarakat AS id_pemenang', 
                'lelang.status', 
                'barang.id AS id_barang_original', // Alias untuk menghindari konflik ID
                'barang.nama_barang', 
                'barang.harga_awal', 
                'barang.deskripsi_barang', 
                'barang.foto', 
                'history.penawaran_harga AS harga_tawar_tertinggi' // Alias untuk harga tertinggi
            )
            ->where(function ($query) {
                $query->whereNull('history.id_lelang')
                    ->orWhere('history.penawaran_harga', function ($subquery) {
                        $subquery->select('penawaran_harga')
                            ->from('history')
                            ->whereColumn('id_lelang', 'lelang.id')
                            ->orderByDesc('penawaran_harga')
                            ->limit(1);
                    });
            })
            ->first();

        // Query untuk mengambil riwayat penawaran (tawaran) dari history, join ke users melalui masyarakat
        $tawaran = History::where('history.id_lelang', $lelang->id)
        // Gunakan LEFT JOIN agar data history tetap diambil meskipun tidak ada di masyarakat
        ->leftJoin('masyarakat', 'masyarakat.id', '=', 'history.id_masyarakat') 
        // Gunakan LEFT JOIN agar data history tetap diambil meskipun tidak ada di users
        ->leftJoin('users', 'users.id', '=', 'masyarakat.id_user') 
        ->select(
            'history.penawaran_harga', 
            'history.created_at', 
            'users.nama AS nama_penawar', 
            'users.level AS level_penawar' 
        )
        ->orderBy('history.penawaran_harga', 'desc')
        ->get();


        return view('gallery.detail')->with([
            'lelang' => $lelang,
            'tawaran' => $tawaran, 
            'title' => 'Lelang | Detail Lelang'
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
