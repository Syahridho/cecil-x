<aside id="sidebar" class="sidebar fixed top-16 bottom-0 w-72 bg-white border-r border-slate-200 shadow-lg z-40 transition-all duration-300 ease-in-out overflow-y-auto
    @if(Auth::check() && Auth::user()->level !== 'Masyarakat')
        hidden lg:block
    @else
        hidden
    @endif">
    <nav class="">
        <ul class="space-y-1">
            <!-- Dashboard/Home -->
            <li>
                @if (Auth::check() && Auth::user()->level === 'Masyarakat')
                    <a href="{{ url('/') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group {{ Request::is('/') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        <span class="font-medium">Home</span>
                    </a>
                @else
                    @if (Auth::check() && Auth::user()->level === 'Administrator')
                        <a href="{{ url('/admin/dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group {{ Request::is('admin/dashboard') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    @elseif (Auth::check() && Auth::user()->level === 'Petugas')
                        <a href="{{ url('/') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group {{ Request::is('/') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    @else
                        <a href="{{ url('/') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group {{ Request::is('/') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span class="font-medium">Dashboard</span>
                        </a>
                    @endif
                @endif
            </li>

            @if (Auth::check())
                <!-- Profile -->
                <li>
                    <a href="{{ url('/profile') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group {{ Request::is('profile') ? 'bg-slate-100 text-slate-900 font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span class="font-medium">Profil Saya</span>
                    </a>
                </li>

                <!-- Section Header -->
                <li class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Your Menu</p>
                </li>

                @if (Auth::user()->level === 'Administrator')
                    <!-- Data Lelang (with submenu) -->
                    <li>
                        <button onclick="toggleSubmenu('adminData')" class="w-full flex items-center justify-between px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                            <div class="flex items-center space-x-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/></svg>
                                <span class="font-medium">Data Lelang</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 transition-transform duration-200" id="adminDataArrow"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <ul id="adminData" class="hidden mt-1 ml-4 space-y-1">
                            <li>
                                <a href="{{ url('/masyarakat') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                                    <span>Data Masyarakat</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/petugas') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                                    <span>Data Petugas</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/barang') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                                    <span>Data Barang</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Print Laporan -->
                    <li>
                        <a href="{{ url('/laporan') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                            <span class="font-medium">Print Laporan</span>
                        </a>
                    </li>

                @elseif (Auth::user()->level === 'Petugas')
                    <!-- Data Lelang (with submenu) -->
                    <li>
                        <button onclick="toggleSubmenu('petugasData')" class="w-full flex items-center justify-between px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                            <div class="flex items-center space-x-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/></svg>
                                <span class="font-medium">Data Lelang</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 transition-transform duration-200" id="petugasDataArrow"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <ul id="petugasData" class="hidden mt-1 ml-4 space-y-1">
                            <li>
                                <a href="{{ url('/masyarakat') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                                    <span>Data Masyarakat</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('/barang') }}" class="flex items-center space-x-3 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/></svg>
                                    <span>Data Barang</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Aktivasi Lelang -->
                    <li>
                        <a href="{{ url('/lelang') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                            <span class="font-medium">Aktivasi Lelang</span>
                        </a>
                    </li>

                    <!-- Print Laporan -->
                    <li>
                        <a href="{{ url('/laporan') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/></svg>
                            <span class="font-medium">Print Laporan</span>
                        </a>
                    </li>
                @endif

                <!-- Section Header -->
                <li class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Others</p>
                </li>
            @else
                <!-- Lelang for Guest (formerly Gallery Lelang) -->
                <li>
                    <a href="{{ url('/gallery') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                        <span class="font-medium">Lelang</span>
                    </a>
                </li>

                <!-- Section Header -->
                <li class="pt-4 pb-2">
                    <p class="px-4 text-xs font-semibold text-slate-400 uppercase tracking-wider">Others</p>
                </li>
            @endif

            <!-- About -->
            <li>
                <a href="{{ url('/about') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors group">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500 group-hover:text-slate-700"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                    <span class="font-medium">About</span>
                </a>
            </li>

            @if (Auth::check())
                <!-- Logout -->
                <li>
                    <a href="{{ url('/logout') }}" class="flex items-center space-x-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition-colors group">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                        <span class="font-medium">Log Out</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
</aside>
<style>
    /* Sidebar positioning */
    .sidebar {
        left: 0;
    }

    /* Mobile: sidebar slides from right, hidden by default */
    @media (max-width: 1023px) {
        .sidebar {
            left: auto;
            right: -18rem;
            border-left: 1px solid #e2e8f0;
            border-right: none;
        }
        
        .sidebar.sidebar-open {
            right: 0;
        }
        
        /* Hide hamburger button on desktop */
        .lg\:hidden {
            display: block;
        }
    }


    @media (max-width: 1023px) {
        /* ... kode CSS untuk mobile tetap sama ... */
        .sidebar.sidebar-open {
            right: 0;
            display: block;
        }
        

        .sidebar {
            left: auto;
            right: -18rem;
            border-left: 1px solid #e2e8f0;
            border-right: none;
            display: none; /* TAMBAHKAN INI */
        }
    
        /* body {{ (Auth::check() && Auth::user()->level !== 'Masyarakat') ? 'padding-left: 18rem;' : '' }} */
        
        
        /* ... */
    }

    /* Desktop: sidebar always visible on left */
    @media (min-width: 1024px) {
        .sidebar {
            left: 0 !important;
            right: auto !important;
            transform: none !important;
        }
        
        /* Remove sidebar-open class effect on desktop */
        .sidebar.sidebar-open {
            left: 0 !important;
            right: auto !important;
        }
        
        /* >>> TAMBAHKAN ATAU UBAH INI (18rem = w-72) <<< */
        /* 
        #main {
            margin-left: 18rem;
        }
        
        */
        /* Hide overlay on desktop */
        #sidebarOverlay {
            display: none !important;
        }
    }

    /* Smooth scrollbar */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.3);
        border-radius: 2px;
    }
    
    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(148, 163, 184, 0.5);
    }
</style>

<script>
    // Toggle submenu function
    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        const arrow = document.getElementById(id + 'Arrow');
        
        if (submenu) {
            submenu.classList.toggle('hidden');
        }
        
        if (arrow) {
            arrow.classList.toggle('rotate-180');
        }
    }
</script>