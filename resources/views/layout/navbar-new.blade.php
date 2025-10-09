<!-- Header dengan z-index lebih tinggi -->
<header class="fixed top-0 left-0 right-0 z-[100] bg-white border-b border-slate-200 shadow-sm">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            
            <!-- Logo Section -->
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
                    <span class="text-xl font-bold text-slate-800 group-hover:text-slate-600 transition-colors">Lelang</span>
                </a>
            </div>

            <!-- Navigation -->
            @if (Auth::check())
                <!-- User Authenticated -->
                @if (Auth::user()->level === 'Masyarakat')
                    <!-- Masyarakat Navigation -->
                    <nav class="hidden lg:flex items-center space-x-8">
                        <a href="{{ url('/') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">Home</a>
                        <a href="{{ url('/gallery') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">Lelang</a>
                        <a href="{{ url('/about') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">About</a>
                    </nav>
                    
                    <nav class="flex items-center space-x-4">
                        <!-- User Profile Dropdown -->
                        <div class="relative">
                            <button onclick="toggleDropdown(event)" class="flex items-center space-x-3 px-3 py-2 rounded-xl hover:bg-slate-100 transition-all duration-200 group">
                                <!-- Avatar -->
                                <div class="relative">
                                    <img src="{{ asset('img/avatar-masyarakat.png') }}" alt="Profile" class="h-10 w-10 rounded-full ring-2 ring-slate-200 group-hover:ring-slate-300 transition-all">
                                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-400 ring-2 ring-white"></span>
                                </div>
                                
                                <!-- User Info (Hidden on mobile) -->
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ Auth::user()->level }}</p>
                                </div>
                                
                                <!-- Dropdown Arrow -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200" id="dropdownArrow"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-slate-200 py-2 z-[110]">
                                <!-- User Info Header -->
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->level }}</p>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-2">
                                    <a href="{{ url('/profile') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-400 group-hover:text-slate-600"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <span class="group-hover:text-slate-900">Profil Saya</span>
                                    </a>
                                    <a href="{{ url('/profile') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-400 group-hover:text-slate-600"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span class="group-hover:text-slate-900">Riwayat Lelang</span>
                                    </a>

                                    <!-- Mobile Menu Links -->
                                    <div class="lg:hidden border-t border-slate-100 mt-2 pt-2">
                                        <a href="{{ url('/') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-500 group-hover:text-slate-600"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                                            <span class="group-hover:text-slate-900">Beranda</span>
                                        </a>
                                        <a href="{{ url('/gallery') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-500 group-hover:text-slate-700"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                                            <span class="group-hover:text-slate-900">Lelang</span>
                                        </a>
                                        <a href="{{ url('/about') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-500 group-hover:text-slate-700"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                                            <span class="group-hover:text-slate-900">Tentang</span>
                                        </a>
                                    </div>
                                    
                                    <div class="my-1 border-t border-slate-100"></div>
                                    
                                    <a href="{{ url('/logout') }}" class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-red-500"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                        <span class="group-hover:text-red-700 font-medium">Log Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </nav>
                @else
                    <!-- Administrator & Petugas Navigation -->
                    <nav class="flex items-center space-x-4">
                        <!-- Toggle Sidebar Button (Mobile) -->
                        <button type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition-colors" onclick="toggleSidebar()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                        </button>

                        <!-- User Profile Dropdown -->
                        <div class="relative">
                            <button onclick="toggleDropdown(event)" class="flex items-center space-x-3 px-3 py-2 rounded-xl hover:bg-slate-100 transition-all duration-200 group">
                                <!-- Avatar -->
                                <div class="relative">
                                    @if (Auth::user()->level === 'Administrator')
                                        <img src="{{ asset('img/avatar-admin.png') }}" alt="Profile" class="h-10 w-10 rounded-full ring-2 ring-slate-200 group-hover:ring-slate-300 transition-all">
                                    @else
                                        <img src="{{ asset('img/avatar-petugas.png') }}" alt="Profile" class="h-10 w-10 rounded-full ring-2 ring-slate-200 group-hover:ring-slate-300 transition-all">
                                    @endif
                                    <span class="absolute bottom-0 right-0 block h-3 w-3 rounded-full bg-green-400 ring-2 ring-white"></span>
                                </div>
                                
                                <!-- User Info (Hidden on mobile) -->
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ Auth::user()->level }}</p>
                                </div>
                                
                                <!-- Dropdown Arrow -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="transition-transform duration-200" id="dropdownArrow"><path d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-slate-200 py-2 z-[110]">
                                <!-- User Info Header -->
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-sm font-semibold text-slate-800">{{ Auth::user()->nama }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ Auth::user()->level }}</p>
                                </div>

                                <!-- Menu Items -->
                                <div class="py-2">
                                    <a href="{{ url('/profile') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition-colors group">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-slate-400 group-hover:text-slate-600"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                        <span class="group-hover:text-slate-900">Profil Saya</span>
                                    </a>
                                    
                                    <div class="my-1 border-t border-slate-100"></div>
                                    
                                    <a href="{{ url('/logout') }}" class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors group">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-3 text-red-500"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
                                        <span class="group-hover:text-red-700 font-medium">Log Out</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </nav>
                @endif
            @else
                <!-- Guest User Navigation -->
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="{{ url('/') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">Beranda</a>
                    <a href="{{ url('/gallery') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">Lelang</a>
                    <a href="{{ url('/about') }}" class="text-slate-700 hover:text-slate-900 font-medium transition-colors">Tentang</a>
                </nav>
                
                <!-- Guest User Actions -->
                <div class="flex items-center space-x-3">
                    <!-- Mobile Menu Button (Hamburger) -->
                    <button onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
                    </button>

                    <!-- Desktop Auth Buttons -->
                    <div class="hidden lg:flex items-center space-x-2">
                        <a href="{{ url('/login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-all duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                            Masuk
                        </a>
                        <a href="{{ url('/register') }}" class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 rounded-lg shadow-sm hover:shadow transition-all duration-200 transform hover:scale-105 active:scale-95">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                            Daftar
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</header>

<!-- Mobile Menu for Guest Users -->
<div id="mobileMenu" class="fixed inset-0 z-[95] hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" onclick="toggleMobileMenu()"></div>
    
    <!-- Menu Panel -->
    <div class="fixed top-16 right-0 bottom-0 w-72 bg-white shadow-xl transform transition-transform">
        <nav class="p-4 space-y-2">
            <a href="{{ url('/') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span class="font-medium">Beranda</span>
            </a>
            <a href="{{ url('/gallery') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
                <span class="font-medium">Lelang</span>
            </a>
            <a href="{{ url('/about') }}" class="flex items-center space-x-3 px-4 py-3 text-slate-700 hover:bg-slate-100 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-slate-500"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/></svg>
                <span class="font-medium">Tentang</span>
            </a>
            
            <div class="pt-4 border-t border-slate-200 space-y-2">
                <a href="{{ url('/login') }}" class="flex items-center justify-center space-x-2 w-full px-4 py-3 text-sm font-medium text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200 rounded-lg transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                    <span>Masuk</span>
                </a>
                <a href="{{ url('/register') }}" class="flex items-center justify-center space-x-2 w-full px-4 py-3 text-sm font-semibold text-white bg-slate-800 hover:bg-slate-900 rounded-lg shadow-sm hover:shadow transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" x2="19" y1="8" y2="14"/><line x1="22" x2="16" y1="11" y2="11"/></svg>
                    <span>Daftar</span>
                </a>
            </div>
        </nav>
    </div>
</div>

<style>
    #userDropdown {
        position: absolute !important;
        z-index: 9999 !important;
        pointer-events: auto !important;
    }

    /* Fix dropdown links */
    #userDropdown a {
        cursor: pointer;
        pointer-events: auto;
    }

    #userDropdown a:active {
        background-color: rgb(248 250 252) !important;
    }

    /* Adjust dropdown position on mobile */
    @media (max-width: 768px) {
        #userDropdown {
            right: 1rem !important;
            left: auto !important;
            width: calc(100vw - 2rem) !important;
            max-width: 20rem;
        }
    }

    /* Mobile menu animation */
    #mobileMenu.show {
        display: block;
    }

    #mobileMenu.show > div:last-child {
        transform: translateX(0);
    }

    #mobileMenu > div:last-child {
        transform: translateX(100%);
    }
</style>

<!-- Overlay for Sidebar -->
<!-- <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-[90] opacity-0 invisible transition-all duration-300" onclick="toggleSidebar()"></div> -->

<script>
    // Toggle dropdown
    function toggleDropdown(event) {
        if (event) event.stopPropagation();
        const dropdown = document.getElementById('userDropdown');
        const arrow = document.getElementById('dropdownArrow');
        
        if (dropdown) {
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden');
            
            // Close mobile menu if open
            const mobileMenu = document.getElementById('mobileMenu');
            if (mobileMenu && mobileMenu.classList.contains('show')) {
                mobileMenu.classList.remove('show');
                document.body.style.overflow = '';
            }
        }
        if (arrow) arrow.classList.toggle('rotate-180');
    }

    // Toggle mobile menu for guest users
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        if (menu) {
            menu.classList.toggle('show');
            // Prevent body scroll when menu is open
            if (menu.classList.contains('show')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const button = event.target.closest('button[onclick*="toggleDropdown"]');
        
        // Don't close if clicking inside dropdown or on the button
        if (!button && dropdown && !dropdown.contains(event.target) && !dropdown.classList.contains('hidden')) {
            dropdown.classList.add('hidden');
            const arrow = document.getElementById('dropdownArrow');
            if (arrow) arrow.classList.remove('rotate-180');
        }
    });

    // Toggle sidebar (for admin/petugas on mobile)
    function toggleSidebar() {
        if (window.innerWidth < 1024) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar) sidebar.classList.toggle('sidebar-open');
            
            if (sidebar && sidebar.classList.contains('sidebar-open')) {
                if (overlay) {
                    overlay.classList.remove('invisible', 'opacity-0');
                    overlay.classList.add('visible', 'opacity-100');
                }
                document.body.style.overflow = 'hidden';
            } else {
                if (overlay) {
                    overlay.classList.add('invisible', 'opacity-0');
                    overlay.classList.remove('visible', 'opacity-100');
                }
                document.body.style.overflow = '';
            }
        }
    }

    // Toggle submenu function
    function toggleSubmenu(id) {
        const submenu = document.getElementById(id);
        const arrow = document.getElementById(id + 'Arrow');
        
        if (submenu) submenu.classList.toggle('hidden');
        if (arrow) arrow.classList.toggle('rotate-180');
    }

    // Close sidebar/menu on window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1024) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (sidebar) sidebar.classList.remove('sidebar-open');
            if (overlay) {
                overlay.classList.add('invisible', 'opacity-0');
                overlay.classList.remove('visible', 'opacity-100');
            }
            if (mobileMenu) mobileMenu.classList.remove('show');
            document.body.style.overflow = '';
        }
    });
</script>