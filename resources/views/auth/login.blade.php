<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - StokKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .dot-pattern {
            background-color: #060d1f;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px),
                radial-gradient(ellipse at 40% 30%, rgba(14, 78, 160, 0.85) 0%, rgba(6, 18, 48, 0.7) 55%, transparent 75%);
            background-size: 24px 24px, 100% 100%;
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4 md:p-8">

    <!-- Card Container -->
    <div class="flex flex-col md:flex-row w-full max-w-5xl bg-white rounded-[1.5rem] shadow-[0_20px_50px_rgba(8,_112,_184,_0.1)] overflow-hidden min-h-[600px]">
        
        <!-- Left Side (Dark with Pattern) -->
        <div class="md:w-[45%] dot-pattern text-white p-10 md:p-14 flex flex-col justify-between relative overflow-hidden">
            <!-- Background Gradient overlay for deeper bottom & left effect -->
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[#020b1a]/40 to-[#010812]/90 pointer-events-none"></div>
            
            <div class="relative z-10">
                <!-- Logo -->
                <div class="flex items-center space-x-3 mb-12">
                    <div class="w-10 h-10 bg-[#1ba1f5] rounded flex items-center justify-center font-bold text-xl shadow-lg shadow-blue-500/30">
                        S
                    </div>
                    <span class="text-2xl font-bold tracking-wide">STOK<span class="text-[#1ba1f5]">KITA</span></span>
                </div>

                <!-- Text content -->
                <h1 class="text-4xl md:text-[2.75rem] font-bold mb-6 leading-[1.15]">Manajemen Stok<br/>Terbaik.</h1>
                <p class="text-gray-300 text-[15px] md:text-base max-w-sm leading-relaxed">
                    Bergabunglah dengan ribuan pengguna lainnya dan mulai kelola inventaris barangmu hari ini.
                </p>
            </div>

            <!-- Bottom Box -->
            <div class="relative z-10 mt-12 bg-white/5 border border-white/10 backdrop-blur-md p-6 rounded-2xl shadow-xl">
                <div class="flex items-center space-x-2 text-yellow-400 font-bold mb-3 text-sm tracking-wide">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                    <span>SISTEM TERPADU</span>
                </div>
                <p class="text-gray-300/90 text-sm italic leading-relaxed">
                    "Mengelola stok secara manual itu berat, bersama StokKita jadi lebih mudah dan efisien."
                </p>
            </div>
        </div>

        <!-- Right Side (Form) -->
        <div class="md:w-[55%] bg-white p-10 md:p-16 flex flex-col justify-center">
            
            <div class="w-full max-w-sm mx-auto">
                <div class="mb-10">
                    <h2 class="text-[1.75rem] font-bold text-gray-900 mb-2 flex items-center">
                        <svg class="w-6 h-6 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                        Login ke Akun
                    </h2>
                    <p class="text-gray-500 text-sm">Masukkan email dan password untuk masuk.</p>
                </div>

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">Email Terdaftar</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path></svg>
                            </div>
                            <input type="email" id="email" name="email" 
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-[#1ba1f5] focus:ring-2 focus:ring-[#1ba1f5]/20 transition-all duration-200" 
                                placeholder="contoh@email.com" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="password">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                            </div>
                            <input type="password" id="password" name="password" 
                                class="w-full pl-11 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:border-[#1ba1f5] focus:ring-2 focus:ring-[#1ba1f5]/20 transition-all duration-200" 
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" 
                        class="w-full bg-[#1ba1f5] hover:bg-[#158ddb] active:bg-[#127dbd] text-white font-bold py-3.5 px-4 rounded-lg transition-all duration-200 shadow-lg shadow-[#1ba1f5]/30">
                        Login Sekarang
                    </button>
                    
                    <div class="mt-8 pt-8 border-t border-gray-100 flex flex-col items-center justify-center space-y-4 text-sm">
                        <a href="#" class="text-gray-500 hover:text-gray-800 transition"></a>
                        <p class="text-gray-400">&copy; 2026 StokKita Team</p>
                    </div>
                </form>
            </div>
            
        </div>
    </div>

</body>
</html>