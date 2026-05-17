@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Pesanan -->
        <div class="relative bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-3xl shadow-lg border border-gray-700 hover:border-blue-500 transition-all duration-300 group overflow-hidden">
            <div class="absolute -right-4 -top-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fa fa-shopping-cart text-8xl text-blue-500"></i>
            </div>
            <h3 class="text-gray-400 text-sm font-semibold uppercase tracking-widest">Total Pesanan</h3>
            <p class="text-4xl font-black text-white mt-3">{{ $stats['total'] }}</p>
        </div>
        
        <!-- Lunas -->
        <div class="relative bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-3xl shadow-lg border border-gray-700 hover:border-green-500 transition-all duration-300 group overflow-hidden">
            <div class="absolute -right-4 -top-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fa fa-check-circle text-8xl text-green-500"></i>
            </div>
            <h3 class="text-gray-400 text-sm font-semibold uppercase tracking-widest">Pesanan Lunas</h3>
            <p class="text-4xl font-black text-green-400 mt-3">{{ $stats['lunas'] }}</p>
        </div>

        <!-- Belum Lunas -->
        <div class="relative bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-3xl shadow-lg border border-gray-700 hover:border-yellow-500 transition-all duration-300 group overflow-hidden">
            <div class="absolute -right-4 -top-4 opacity-10 group-hover:opacity-20 transition-opacity">
                <i class="fa fa-clock text-8xl text-yellow-500"></i>
            </div>
            <h3 class="text-gray-400 text-sm font-semibold uppercase tracking-widest">Belum Lunas</h3>
            <p class="text-4xl font-black text-yellow-400 mt-3">{{ $stats['belum_lunas'] }}</p>
        </div>
    </div>

    <!-- Data Table Card -->
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 overflow-hidden">
        <div class="p-6 border-b border-gray-700 flex justify-between items-center">
            <h3 class="font-bold text-lg text-white">Daftar Pesanan Terbaru</h3>
        </div>
        <div class="p-6 overflow-x-auto">
            <table id="pemesanTable" class="w-full text-left text-gray-300">
                <thead class="text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">No</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Nama</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Kontak</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Alamat</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Pesan</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Total</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Produk</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
    $(document).ready(function () {
        $('#pemesanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('dashboard') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'nama_pemesan', name: 'nama_pemesan' },
                { data: 'no_hp', name: 'no_hp' },
                { data: 'alamat', name: 'alamat' },
                { data: 'pesan', name: 'pesan' },
                { data: 'formatted_total', name: 'total' }, // sorting by 'total' column in DB
                { data: 'produk_list', name: 'produk_list', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            language: {
                search: "Cari data:",
                lengthMenu: "Tampilkan _MENU_ data"
            },
            order: []
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#4b5563',            confirmButtonText: 'Ya, hapus!',
            background: '#1f2937',
            color: '#f3f4f6',
            customClass: {
                title: 'text-white',
                htmlContainer: 'text-gray-300'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-' + id).submit();
            }
        })
    }

    function confirmLunas(id) {
        Swal.fire({
            title: 'Konfirmasi Lunas',
            text: "Tandai pesanan ini lunas?",
            icon: 'question',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Lunas!',
            background: '#1f2937',
            color: '#f3f4f6',
            customClass: {
                title: 'text-white',
                htmlContainer: 'text-gray-300'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('lunas-' + id).submit();
            }
        })
    }
    </script>
@endsection
