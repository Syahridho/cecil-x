<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/brand-logo-new-2.png') }}">
  <link rel="icon" href="{{ asset('img/brand-logo-new-2.png') }}">
  <title>Lelang | Daftar Admin</title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            'inter': ['Inter', 'sans-serif'],
          },
          animation: {
            'fade-in': 'fadeIn 0.5s ease-in-out',
            'slide-up': 'slideUp 0.5s ease-out',
            'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
          },
          keyframes: {
            fadeIn: {
              '0%': { opacity: '0', transform: 'translateY(10px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            },
            slideUp: {
              '0%': { opacity: '0', transform: 'translateY(20px)' },
              '100%': { opacity: '1', transform: 'translateY(0)' },
            }
          }
        }
      }
    }
  </script>

  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
    
    .bg-grid {
      background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
      background-size: 40px 40px;
    }

    .glass-effect {
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
    }

    .btn-loading::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 16px;
      height: 16px;
      margin: -8px 0 0 -8px;
      border: 2px solid transparent;
      border-top-color: currentColor;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    @keyframes blob {
      0% { transform: translate(0px, 0px) scale(1); }
      33% { transform: translate(30px, -50px) scale(1.1); }
      66% { transform: translate(-20px, 20px) scale(0.9); }
      100% { transform: translate(0px, 0px) scale(1); }
    }
    
    .animate-blob {
      animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
      animation-delay: 2s;
    }
    
    .animation-delay-4000 {
      animation-delay: 4s;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 4px;
    }
    
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    
    ::-webkit-scrollbar-thumb {
      background: rgba(255,255,255,0.2);
      border-radius: 2px;
    }

    /* Custom select dropdown */
    select {
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 0.75rem center;
      background-size: 1.25rem;
    }
  </style>
</head>

<body class="min-h-screen bg-white relative overflow-x-hidden">

  <!-- Animated Background -->
  <div class="absolute inset-0 bg-grid opacity-10"></div>
  <div class="absolute top-0 -left-4 w-72 h-72 bg-slate-800 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-blob"></div>
  <div class="absolute top-0 -right-4 w-72 h-72 bg-slate-700 rounded-full mix-blend-multiply filter blur-xl opacity-15 animate-blob animation-delay-2000"></div>
  <div class="absolute -bottom-8 left-20 w-72 h-72 bg-black rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>

  <!-- Main Container -->
  <div class="relative min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-8">
    
    <!-- Register Admin Card -->
    <div class="w-full max-w-md space-y-8 animate-fade-in">

      <!-- Form Container -->
      <div class="bg-slate-800 rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-700 p-6 sm:p-8 animate-slide-up">

        <div class="text-center mb-6">
          <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-slate-700 to-slate-900 rounded-2xl mb-4 shadow-lg">
            <i data-lucide="shield-check" class="h-8 w-8 text-white"></i>
          </div>
          <h2 class="text-3xl font-extrabold text-white">Buat Akun Admin</h2>
          <p class="mt-2 text-sm text-slate-400">Registrasi untuk akses administrator</p>
        </div>

        <!-- Register Admin Form -->
        <form role="form" method="post" action="{{ url('/register-admin/auth') }}" id="registerAdminForm" class="space-y-5">
          @csrf
          
          <!-- Nama Field -->
          <div class="space-y-2">
            <label for="nama" class="block text-sm font-medium text-white">Nama Lengkap</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="user" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="text" 
                id="nama"
                name="nama" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('nama') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('nama', Session::get('nama')) }}"
                placeholder="Masukkan nama lengkap"
                required
              >
            </div>
            @error('nama')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Username Field -->
          <div class="space-y-2">
            <label for="username" class="block text-sm font-medium text-white">Username</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="at-sign" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="text" 
                id="username"
                name="username" 
                class="block w-full pl-11 pr-4 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('username') border-red-400 focus:ring-red-500 @enderror" 
                value="{{ old('username', Session::get('username')) }}"
                placeholder="Pilih username admin"
                required
              >
            </div>
            @error('username')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Password Field -->
          <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-white">Password</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="lock" class="h-5 w-5 text-slate-400"></i>
              </div>
              <input 
                type="password" 
                id="password"
                name="password" 
                class="block w-full pl-11 pr-12 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('password') border-red-400 focus:ring-red-500 @enderror" 
                placeholder="Buat password yang kuat"
                required
              >
              <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <i data-lucide="eye" class="h-5 w-5 text-slate-400 hover:text-slate-500 transition-colors cursor-pointer" id="eyeIcon"></i>
              </button>
            </div>
            @error('password')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Level Field -->
          <div class="space-y-2">
            <label for="level" class="block text-sm font-medium text-white">Level Akses</label>
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i data-lucide="shield" class="h-5 w-5 text-slate-400"></i>
              </div>
              <select 
                    id="level"
                    name="level" 
                    class="block w-full pl-11 pr-10 py-3 bg-white border border-slate-300 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-800 focus:border-transparent transition-all duration-200 @error('level') border-red-400 focus:ring-red-500 @enderror" 
                    required
                >
                    <option value="Petugas" selected>Petugas</option>
                    <option value="Administrator" disabled>Administrator</option>
                </select>
            </div>
            @error('level')
            <p class="text-sm text-red-400 flex items-center">
              <i data-lucide="alert-circle" class="h-4 w-4 mr-1.5"></i>
              {{ $message }}
            </p>
            @enderror
          </div>

          <!-- Info Box -->
          <div class="bg-slate-700/50 border border-slate-600 rounded-xl p-4">
            <div class="flex items-start">
              <i data-lucide="info" class="h-5 w-5 text-blue-400 mr-3 mt-0.5 flex-shrink-0"></i>
              <p class="text-sm text-slate-300">
                Akun admin memiliki akses penuh ke sistem. Pastikan password Anda kuat dan aman.
              </p>
            </div>
          </div>

          <!-- Submit Button -->
          <button 
            type="submit" 
            id="submitBtn"
            class="relative w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl text-sm font-semibold text-white bg-black hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black focus:ring-offset-slate-800 transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98] shadow-lg shadow-black/25 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <span id="btnText" class="flex items-center">
              <i data-lucide="user-plus" class="h-5 w-5 mr-2"></i>
              Buat Akun Admin
            </span>
          </button>
        </form>

        <!-- Login Link -->
        <div class="mt-6 text-center">
          <p class="text-sm text-slate-300">
            Sudah punya akun?
            <a href="{{ url('/login') }}" class="font-medium text-white hover:text-slate-300 transition-colors ml-1">
              Masuk
            </a>
          </p>
        </div>
      </div>

      <!-- Footer -->
      <div class="text-center text-xs text-slate-500">
        <p>&copy; 2024 Lelang. All rights reserved.</p>
      </div>
    </div>
  </div>

  <script>
    // Initialize Lucide icons
    lucide.createIcons();

    // Password toggle functionality
    document.getElementById('togglePassword').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');

      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.setAttribute('data-lucide', 'eye-off');
      } else {
        passwordInput.type = 'password';
        eyeIcon.setAttribute('data-lucide', 'eye');
      }

      // Render ulang icon yang baru diganti
      lucide.createIcons();
    });

    // Form submission with loading state
    document.getElementById('registerAdminForm').addEventListener('submit', function(e) {
      const submitBtn = document.getElementById('submitBtn');
      const btnText = document.getElementById('btnText');
      
      submitBtn.classList.add('btn-loading', 'pointer-events-none');
      btnText.innerHTML = '<i data-lucide="loader" class="h-5 w-5 mr-2 animate-spin"></i> Membuat Akun...';
      lucide.createIcons();
      submitBtn.style.paddingRight = '2.5rem';
    });

    // Remove error states on input
    document.querySelectorAll('input[type="text"], input[type="password"], select').forEach(input => {
      input.addEventListener('input', function() {
        if (this.classList.contains('border-red-400')) {
          this.classList.remove('border-red-400', 'focus:ring-red-500');
          this.classList.add('border-slate-300', 'focus:ring-slate-800');
          
          const errorMsg = this.closest('.space-y-2').querySelector('.text-red-400');
          if (errorMsg) {
            errorMsg.remove();
          }
        }
      });
    });

    // Add ripple effect to button
    document.querySelectorAll('button[type="submit"]').forEach(button => {
      button.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('absolute', 'bg-white/20', 'rounded-full', 'animate-ping', 'pointer-events-none');

        this.appendChild(ripple);

        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    passwordInput.addEventListener('input', function() {
      const password = this.value;
      let strength = 0;
      
      if (password.length >= 8) strength++;
      if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
      if (password.match(/[0-9]/)) strength++;
      if (password.match(/[^a-zA-Z0-9]/)) strength++;
      
      // Anda bisa menambahkan indikator visual di sini jika diperlukan
    });
  </script>
</body>

</html>