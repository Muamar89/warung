@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-700 hover:border-blue-500 transition-all">
            <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Total Pesanan</h3>
            <p class="text-3xl font-bold text-white mt-2">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-700 hover:border-blue-500 transition-all">
            <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Lunas</h3>
            <p class="text-3xl font-bold text-green-400 mt-2">{{ $stats['lunas'] }}</p>
        </div>
        <div class="bg-gray-800 p-6 rounded-2xl shadow-xl border border-gray-700 hover:border-blue-500 transition-all">
            <h3 class="text-gray-400 text-xs font-semibold uppercase tracking-wider">Belum Lunas</h3>
            <p class="text-3xl font-bold text-yellow-400 mt-2">{{ $stats['belum_lunas'] }}</p>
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
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Ya, hapus!',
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
