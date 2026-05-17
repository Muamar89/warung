@extends('admin.layout')

@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 p-8">
        <h3 class="font-bold text-lg text-white mb-6">{{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
        
        <form action="{{ route('kategori.store') }}" method="POST" id="kategoriForm" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @if(isset($kategori))
                <input type="hidden" name="id_kategori" value="{{ $kategori->id_kategori }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Gambar Kategori</label>
                    <input type="file" name="image" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                    @if(isset($kategori) && $kategori->gambar_kategori)
                        <div class="mt-4">
                            <img src="{{ asset('assets/gambar/kategori/' . $kategori->gambar_kategori) }}" alt="{{ $kategori->nama_kategori }}" class="w-32 h-32 object-cover rounded-xl border border-gray-600">
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('kategori.index') }}" class="text-gray-400 hover:text-white px-6 py-3">Batal</a>
                <button type="submit" id="btnSubmit" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition flex items-center gap-2">
                    <span id="btnText">Simpan Kategori</span>
                    <svg id="btnSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('kategoriForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            const text = document.getElementById('btnText');
            const spinner = document.getElementById('btnSpinner');
            
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            text.innerText = 'Menyimpan...';
            spinner.classList.remove('hidden');
        });
    </script>
@endsection
