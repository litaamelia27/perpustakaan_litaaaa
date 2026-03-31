<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Perpustakaan Digital</title>
    <meta name="description" content="Sistem Perpustakaan Digital - Kelola buku, peminjaman, dan koleksi Anda dengan mudah">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-slate-100 font-sans">
    <div class="flex h-full">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 w-72 bg-gradient-to-b from-slate-900 to-zinc-900 z-50 flex flex-col">
            <div class="p-5 overflow-y-auto flex-1 scrollbar-hide pb-20">
            <!-- Logo -->
            <div class="flex items-center gap-3 p-4 mb-8 bg-white/5 rounded-2xl backdrop-blur-sm">
                <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-xl flex items-center justify-center text-white text-xl shadow-lg">
                    <i class="fas fa-book-open"></i>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg">Perpustakaan</h1>
                    <span class="text-slate-400 text-xs">Digital Library System</span>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="space-y-1">
                <a href="{{ auth()->user()->Role == 'administrator' ? route('dashboard.admin') : route('dashboard.peminjam') }}" 
              class="sidebar-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">

                    <i class="fas fa-chart-pie w-5 text-center"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('buku.index') }}" class="sidebar-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    <i class="fas fa-swatchbook w-5 text-center"></i>
                    <span>Katalog Buku</span>
                </a>
                <a href="{{ route('peminjaman.index') }}" class="sidebar-link {{ request()->routeIs('peminjaman.*') && !in_array(request('status'), ['menunggu_persetujuan', 'menunggu_pengembalian', 'dikembalikan']) ? 'active' : '' }}">
                    <i class="fas fa-clipboard-list w-5 text-center"></i>
                    <span>Peminjaman</span>
                </a>
                @if(auth()->user()->isPeminjam())
                <a href="{{ route('peminjaman.index', ['status' => 'dikembalikan']) }}" class="sidebar-link {{ request()->fullUrlIs(route('peminjaman.index', ['status' => 'dikembalikan'])) ? 'active' : '' }}">
                    <i class="fas fa-clock-rotate-left w-5 text-center"></i>
                    <span>Riwayat Pengembalian</span>
                </a>
                @endif
            </nav>

            @if(auth()->user()->canManageBooks())
            <div class="mt-8 pt-6 border-t border-white/10">
                <p class="px-4 mb-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Manajemen</p>
                <nav class="space-y-1">
                    <a href="{{ route('kategori.index') }}" class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                        <i class="fas fa-bookmark w-5 text-center"></i>
                        <span>Kategori</span>
                    </a>
                    <a href="{{ route('peminjaman.index', ['status' => 'menunggu_persetujuan']) }}" class="sidebar-link {{ request()->fullUrlIs(route('peminjaman.index', ['status' => 'menunggu_persetujuan'])) ? 'active' : '' }}">
                        <i class="fas fa-file-signature w-5 text-center"></i>
                        <span>Pengajuan Peminjaman</span>
                    </a>
                    <a href="{{ route('peminjaman.index', ['status' => 'menunggu_pengembalian']) }}" class="sidebar-link {{ request()->fullUrlIs(route('peminjaman.index', ['status' => 'menunggu_pengembalian'])) ? 'active' : '' }}">
                        <i class="fas fa-arrow-rotate-left w-5 text-center"></i>
                        <span>Pengajuan Pengembalian</span>
                    </a>
                    <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-line w-5 text-center"></i>
                        <span>Laporan</span>
                    </a>
                </nav>
            </div>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="mt-8 pt-6 border-t border-white/10">
                <p class="px-4 mb-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Administrator</p>
                <nav class="space-y-1">
                    <a href="{{ route('users.index') }}" class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-users-gear w-5 text-center"></i>
                        <span>Kelola User</span>
                    </a>
                </nav>
            </div>
            @endif

            </div>

            <!-- User Info at Bottom -->
            <div class="p-5 border-t border-white/10 bg-slate-900/50 backdrop-blur-md">
                <div class="flex items-center gap-3 p-3 bg-white/5 rounded-2xl">
                    <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-emerald-500 rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->NamaLengkap, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white font-medium text-sm truncate">{{ auth()->user()->NamaLengkap }}</p>
                        <p class="text-slate-400 text-xs capitalize">{{ auth()->user()->Role }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-white hover:bg-white/10 rounded-lg transition-colors" title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-72 min-h-screen">
            <!-- Top Header -->
            <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-lg border-b border-slate-200 px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800">@yield('title', 'Dashboard')</h1>
                        @hasSection('subtitle')
                        <p class="text-slate-500 text-sm mt-1">@yield('subtitle')</p>
                        @endif
                    </div>
                    
                    <div class="flex items-center gap-4">
                        @yield('header-actions')
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-8">
                @if(session('success'))
                    <div class="alert alert-success animate-fade-in">
                        <i class="fas fa-check-circle text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger animate-fade-in">
                        <i class="fas fa-exclamation-circle text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger animate-fade-in">
                        <i class="fas fa-exclamation-triangle text-lg"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
