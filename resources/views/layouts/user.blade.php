<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Ikan Bakar Nusantara') }}</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
        /* Custom scrollbar */
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #374151; border-radius: 10px; }
    </style>
</head>

<body class="bg-gray-100 antialiased">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white hidden md:flex flex-col transition-transform duration-300 ease-in-out transform md:translate-x-0 md:static md:inset-0">
            <!-- Brand -->
            <div class="p-6 border-b border-gray-800">
                <a href="/" class="text-2xl font-bold text-orange-500 tracking-tight flex items-center gap-2">
                    IkanBakar <span class="text-xs font-normal text-gray-400 mt-1">User</span>
                </a>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-grow p-4 space-y-2 overflow-y-auto custom-scroll">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-orange-600' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }} transition-colors">
                    <i class="fas fa-home w-8 text-center"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <a href="{{ route('user.orders.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.orders.*') ? 'bg-orange-600' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }} transition-colors">
                    <i class="fas fa-receipt w-8 text-center"></i>
                    <span class="font-medium">Riwayat Pesanan</span>
                </a>

                <a href="{{ route('user.address.index') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('user.address.*') ? 'bg-orange-600' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }} transition-colors">
                    <i class="fas fa-map-marker-alt w-8 text-center"></i>
                    <span class="font-medium">Alamat Saya</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('profile.*') ? 'bg-orange-600' : 'hover:bg-gray-800 text-gray-300 hover:text-white' }} transition-colors">
                    <i class="fas fa-user-cog w-8 text-center"></i>
                    <span class="font-medium">Pengaturan Profil</span>
                </a>

                <a href="/" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-800 text-gray-300 hover:text-white transition-colors">
                    <i class="fas fa-globe w-8 text-center"></i>
                    <span class="font-medium">Ke Beranda</span>
                </a>
            </nav>

            <!-- User Profile & Logout -->
            <div class="p-4 border-t border-gray-800 bg-gray-900/50">
                <div class="flex items-center space-x-3 px-4 py-2 mb-2">
                    <div class="w-8 h-8 rounded-full bg-gray-700 flex items-center justify-center text-gray-300">
                        <i class="fas fa-user text-sm"></i>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full flex items-center space-x-3 px-4 py-2 rounded-lg text-red-400 hover:bg-red-500/10 hover:text-red-300 transition-colors text-sm font-medium">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 w-full overflow-y-auto bg-gray-50">
            <!-- Mobile Toggle (Visible only on small screens) -->
            <div class="md:hidden bg-white p-4 flex justify-between items-center shadow-sm sticky top-0 z-40">
                <span class="font-bold text-orange-600">IkanBakar</span>
                <button class="text-gray-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div class="max-w-7xl mx-auto p-6 md:p-8">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm flex justify-between items-center animate-fade-in-down" role="alert">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-check-circle text-lg"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="fas fa-times"></i></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm flex justify-between items-center animate-fade-in-down" role="alert">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-exclamation-circle text-lg"></i>
                            <p>{{ session('error') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
