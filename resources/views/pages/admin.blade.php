@extends('layout.main')

@section('content')
<div class="min-h-screen bg-slate-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">Dashboard Monitoring</h1>
            <p class="mt-2 text-sm text-slate-600">Pantau semua aktivitas lelang secara real-time</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Users</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalUsers ?? 0 }}</p>
                        <p class="text-xs text-slate-500 mt-1">
                            <span class="text-green-600">Masyarakat: {{ $totalMasyarakat ?? 0 }}</span>
                        </p>
                    </div>
                    <div class="bg-blue-100 rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-blue-600"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                </div>
            </div>

            <!-- Total Barang -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Barang</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalBarang ?? 0 }}</p>
                        <p class="text-xs text-slate-500 mt-1">Item tersedia</p>
                    </div>
                    <div class="bg-purple-100 rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-600"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                    </div>
                </div>
            </div>

            <!-- Lelang Aktif -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Lelang Aktif</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $lelangAktif ?? 0 }}</p>
                        <p class="text-xs text-slate-500 mt-1">Sedang berlangsung</p>
                    </div>
                    <div class="bg-green-100 rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-600"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                </div>
            </div>

            <!-- Total Transaksi -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-600">Total Transaksi</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">{{ $totalHistory ?? 0 }}</p>
                        <p class="text-xs text-slate-500 mt-1">Penawaran dibuat</p>
                    </div>
                    <div class="bg-orange-100 rounded-full p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-orange-600"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            
            <!-- Recent Users -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Users Terbaru</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($recentUsers ?? [] as $user)
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="bg-slate-200 rounded-full p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-600"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-slate-900">{{ $user->nama }}</p>
                                    <p class="text-xs text-slate-500">@ {{ $user->username }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 text-xs font-medium rounded-full 
                                @if($user->level == 'Administrator') bg-red-100 text-red-700
                                @elseif($user->level == 'Petugas') bg-blue-100 text-blue-700
                                @else bg-green-100 text-green-700
                                @endif">
                                {{ $user->level }}
                            </span>
                        </div>
                        @empty
                        <p class="text-sm text-slate-500 text-center py-4">Belum ada user terdaftar</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Lelang Status -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h2 class="text-lg font-semibold text-slate-900">Status Lelang</h2>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        @forelse($lelangList ?? [] as $lelang)
                        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-slate-900">{{ $lelang->barang->nama_barang ?? 'N/A' }}</p>
                                <p class="text-xs text-slate-500 mt-1">
                                    Harga Awal: Rp {{ number_format($lelang->barang->harga_awal ?? 0, 0, ',', '.') }}
                                </p>
                                @if($lelang->harga_akhir)
                                <p class="text-xs text-green-600 mt-1">
                                    Harga Akhir: Rp {{ number_format($lelang->harga_akhir, 0, ',', '.') }}
                                </p>
                                @endif
                            </div>
                            <span class="px-3 py-1 text-xs font-medium rounded-full whitespace-nowrap
                                @if($lelang->status == 'Dibuka') bg-green-100 text-green-700
                                @elseif($lelang->status == 'Ditutup') bg-red-100 text-red-700
                                @else bg-slate-100 text-slate-700
                                @endif">
                                {{ $lelang->status == '0' ? 'Pending' : $lelang->status }}
                            </span>
                        </div>
                        @empty
                        <p class="text-sm text-slate-500 text-center py-4">Belum ada lelang tersedia</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- History Transaksi -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">History Penawaran Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Barang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Penawar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Penawaran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-600 uppercase tracking-wider">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($historyList ?? [] as $history)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">#{{ $history->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-slate-900">{{ $history->barang->nama_barang ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-slate-900">{{ $history->masyarakat->nama ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-500">@ {{ $history->masyarakat->username ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-green-600">
                                    Rp {{ number_format($history->penawaran_harga ?? 0, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
                                {{ $history->created_at ? $history->created_at->diffForHumans() : 'N/A' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                Belum ada history penawaran
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Barang List -->
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 mt-6">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">Daftar Barang</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
                @forelse($barangList ?? [] as $barang)
                <div class="bg-slate-50 rounded-xl overflow-hidden hover:shadow-lg transition-shadow border border-slate-200">
                    <div class="aspect-video bg-slate-200 relative overflow-hidden">
                        @if($barang->foto)
                        <img src="{{ asset('img/barang/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-900 mb-2">{{ $barang->nama_barang }}</h3>
                        <p class="text-sm text-slate-600 mb-3 line-clamp-2">{{ $barang->deskripsi_barang ?? 'Tidak ada deskripsi' }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-semibold text-green-600">
                                Rp {{ number_format($barang->harga_awal, 0, ',', '.') }}
                            </span>
                            <span class="text-xs text-slate-500">
                                {{ $barang->created_at->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-full text-center py-8">
                    <p class="text-sm text-slate-500">Belum ada barang tersedia</p>
                </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection