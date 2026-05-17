@extends('admin.layout')

@section('title', 'Produk')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 overflow-hidden p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-white">Daftar Produk</h3>
            <div class="flex gap-2">
                <button onclick="openImportModal()" class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa fa-file-excel"></i> Import Excel
                </button>
                <a href="{{ route('produk.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                    <i class="fa fa-plus"></i> Tambah Produk
                </a>
            </div>
        </div>

        <!-- Import Modal -->
        <div id="importModal" class="fixed inset-0 z-50 hidden flex items-center justify-center">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeImportModal()"></div>
            <div class="relative bg-gray-800 border border-gray-700 p-8 rounded-2xl shadow-2xl w-full max-w-md">
                <h3 class="text-xl font-bold text-white mb-4">Import Produk (Excel)</h3>
                <p class="text-gray-400 text-sm mb-4">Pastikan file .xlsx/.xls memiliki urutan kolom: <br> <b>Nama, Stok, Harga, Kategori, Berat</b></p>
                <a href="{{ route('produk.template') }}" class="inline-block text-blue-400 hover:text-blue-300 text-sm font-bold mb-6">
                    <i class="fa fa-download"></i> Download Template Excel
                </a>
                
                <form action="{{ route('produk.import') }}" method="POST" enctype="multipart/form-data" id="importForm">
                    @csrf
                    <input type="file" name="fileExcel" required class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600 mb-6">
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="closeImportModal()" id="btnCancelImport" class="text-gray-400 hover:text-white px-4 py-2">Batal</button>
                        <button type="submit" id="btnSubmitImport" class="bg-green-600 hover:bg-green-500 text-white px-6 py-2 rounded-xl font-bold transition flex items-center gap-2">
                            <span id="importText">Mulai Import</span>
                            <svg id="importSpinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <table id="produkTable" class="w-full text-left text-gray-300">
                <thead class="text-gray-400">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">No</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Nama</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Kategori</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Harga</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Berat</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Stok</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    <!-- Data loaded via AJAX -->
                </tbody>
        </table>
    </div>

    <script>
    function openImportModal() {
        $('#importModal').removeClass('hidden');
    }

    function closeImportModal() {
        $('#importModal').addClass('hidden');
    }

    document.getElementById('importForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmitImport');
        const cancelBtn = document.getElementById('btnCancelImport');
        const text = document.getElementById('importText');
        const spinner = document.getElementById('importSpinner');
        
        btn.disabled = true;
        cancelBtn.classList.add('hidden');
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        text.innerText = 'Sedang Import...';
        spinner.classList.remove('hidden');
    });

    $(document).ready(function () {
        $('#produkTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('produk.index') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'nama_produk', name: 'nama_produk' },
                { data: 'nama_kategori', name: 'kategori.nama_kategori' },
                { data: 'formatted_harga', name: 'harga' },
                { data: 'berat', name: 'berat' },
                { data: 'stok', name: 'stok' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ],
            language: {
                search: "Cari produk:",
                lengthMenu: "Tampilkan _MENU_ data"
            }
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus produk?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Ya, hapus!',
            background: '#1f2937',
            color: '#f3f4f6',
            customClass: {
                title: 'text-white',
                htmlContainer: 'text-gray-300'
            }
        }).then((result) => {            if (result.isConfirmed) {
                document.getElementById('delete-' + id).submit();
            }
        })
    }
    </script>
@endsection
