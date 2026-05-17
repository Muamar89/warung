<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Warung Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        <div class="h-16 flex items-center justify-center border-b border-gray-700">
            <span class="text-xl font-bold text-white tracking-tight">WARUNG ADMIN</span>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('produk.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('produk.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <span class="font-medium">Produk</span>
            </a>
            <a href="{{ route('kategori.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('kategori.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <span class="font-medium">Kategori</span>
            </a>
            <a href="{{ route('user.index') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('user.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <span class="font-medium">User</span>
            </a>
            <a href="{{ route('template.edit') }}" class="flex items-center px-4 py-3 rounded-lg transition {{ request()->routeIs('template.*') ? 'text-white bg-blue-600' : 'text-gray-400 hover:bg-gray-700' }}">
                <span class="font-medium">Pengaturan</span>
            </a>
           
        </nav>
        <div class="p-4 border-t border-gray-700">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full text-center py-2 text-red-400 hover:text-red-300 font-medium">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-y-auto">
        <header class="h-16 bg-gray-800 border-b border-gray-700 flex items-center justify-between px-8">
            <h2 class="text-lg font-semibold text-white">@yield('title')</h2>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-400">Admin Panel</span>
            </div>
        </header>
        
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</body>
</html>