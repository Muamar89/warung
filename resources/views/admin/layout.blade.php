<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - {{ $template->nama_toko ?? 'Warung Admin' }}</title>
    @if($template && $template->gambar_logo)
        <link rel="icon" href="{{ asset('assets/gambar/logo/' . $template->gambar_logo) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                    }
                }
            }
        }
    </script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_processing, .dataTables_wrapper .dataTables_paginate { color: #9ca3af !important; }
        .dataTables_wrapper .dataTables_filter input { background-color: #374151 !important; border: 1px solid #4b5563 !important; border-radius: 8px; color: white; padding: 5px 10px; }
        .dataTables_wrapper .dataTables_length select { background-color: #374151 !important; color: white; border-radius: 8px; }
        .dataTables_wrapper .dataTables_paginate .paginate_button { color: #9ca3af !important; background: #374151 !important; border-radius: 6px !important; border: none !important; }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current { background: #3b82f6 !important; color: white !important; }
        table.dataTable tbody tr:hover { background-color: #374151 !important; transition: background 0.2s ease; }
        table.dataTable.no-footer { border-color: #374151 !important; }
        table.dataTable thead th { border-bottom: 1px solid #374151 !important; }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 border-r border-gray-700 hidden md:flex flex-col">
        <div class="h-16 flex items-center justify-center border-b border-gray-700 px-4">
            <span class="text-xl font-bold text-white tracking-tight truncate">{{ $template->nama_toko ?? 'WARUNG ADMIN' }}</span>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <i class="fa fa-chart-line w-6"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('produk.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('produk.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <i class="fa fa-box w-6"></i>
                <span class="font-medium">Produk</span>
            </a>
            <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('kategori.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <i class="fa fa-tags w-6"></i>
                <span class="font-medium">Kategori</span>
            </a>
            <a href="{{ route('user.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('user.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <i class="fa fa-users w-6"></i>
                <span class="font-medium">User</span>
            </a>
            <a href="{{ route('template.edit') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('template.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <i class="fa fa-cog w-6"></i>
                <span class="font-medium">Pengaturan</span>
            </a>
           
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-y-auto">
        <header class="flex-shrink-0 h-16 bg-gray-800 border-b border-gray-700 flex items-center justify-between px-8 shadow-sm">
            <h2 class="text-lg font-bold text-white tracking-wide">@yield('title')</h2>
            
            <div class="flex items-center gap-6">
                <!-- Notifications Placeholder -->
                <button class="text-gray-400 hover:text-white transition">
                    <i class="fa fa-bell text-lg"></i>
                </button>
                
                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center gap-3 pl-6 border-l border-gray-700">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-bold text-white">Administrator</p>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider">Online</p>
                        </div>
                        <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold shadow-lg">
                            A
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-gray-800 border border-gray-700 rounded-xl shadow-2xl py-2 z-50">
                        <a href="{{ route('profile.password') }}" class="block px-4 py-2 text-gray-300 hover:bg-gray-700 hover:text-white transition">
                            <i class="fa fa-key mr-2"></i> Ubah Password
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-red-400 hover:bg-gray-700 hover:text-red-300 transition">
                                <i class="fa fa-sign-out-alt mr-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>
        
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</body>
</html>