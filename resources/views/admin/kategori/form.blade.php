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
                <button type="button" onclick="confirmSave()" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition">Simpan Kategori</button>
            </div>
        </form>
    </div>

    <script>
        function confirmSave() {
            Swal.fire({
                title: 'Simpan data?',
                text: "Apakah data kategori sudah benar?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Simpan!',
                background: '#1f2937',
                color: '#f3f4f6',
                customClass: {
                    title: 'text-white',
                    htmlContainer: 'text-gray-300'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('kategoriForm').submit();
                }
            })
        }
    </script>
@endsection
