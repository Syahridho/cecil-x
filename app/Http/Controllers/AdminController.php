<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Barang;
use App\Models\Lelang;
use App\Models\History;
use App\Models\Masyarakat;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (Auth::user()->level !== 'Administrator') {
            toast('Akses ditolak! Hanya untuk Administrator.', 'error');
            return redirect('/');
        }

        // Get statistics
        $totalUsers = User::count();
        $totalMasyarakat = User::where('level', 'Masyarakat')->count();
        $totalBarang = Barang::count();
        $lelangAktif = Lelang::where('status', 'Dibuka')->count();
        $totalHistory = History::count();

        // Get recent users (last 5)
        $recentUsers = User::orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get lelang list with barang
        $lelangList = Lelang::with('barang')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get history with relations
        $historyList = History::with(['barang', 'masyarakat', 'lelang'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Get all barang
        $barangList = Barang::orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $title = 'Lelang | Admin Dashboard';

        return view('pages.admin', compact(
            'title',
            'totalUsers',
            'totalMasyarakat',
            'totalBarang',
            'lelangAktif',
            'totalHistory',
            'recentUsers',
            'lelangList',
            'historyList',
            'barangList'
        ));
    }

    // Optional: Realtime data untuk AJAX refresh
    public function getStats()
    {
        return response()->json([
            'totalUsers' => User::count(),
            'totalMasyarakat' => User::where('level', 'Masyarakat')->count(),
            'totalBarang' => Barang::count(),
            'lelangAktif' => Lelang::where('status', 'Dibuka')->count(),
            'totalHistory' => History::count(),
        ]);
    }

    // Get recent activities for realtime update
    public function getRecentActivities()
    {
        $recentHistory = History::with(['barang', 'masyarakat'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return response()->json($recentHistory);
    }
}