@extends('admin.layout')

@section('title', isset($produk) ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 p-8">
        <h3 class="font-bold text-lg text-white mb-6">{{ isset($produk) ? 'Edit Produk' : 'Tambah Produk' }}</h3>
        
        <form action="{{ route('produk.store') }}" method="POST" id="produkForm" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @if(isset($produk))
                <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Kategori</label>
                    <select name="id_kategori" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id_kategori }}" {{ (isset($produk) && $produk->id_kategori == $k->id_kategori) ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ $produk->nama_produk ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Harga</label>
                    <input type="number" name="harga" value="{{ $produk->harga ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ $produk->stok ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Satuan</label>
                    <input type="text" name="berat" value="{{ $produk->berat ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Gambar Produk</label>
                    <input type="file" name="image" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                    @if(isset($produk) && $produk->gambar_produk)
                        <div class="mt-4">
                            <img src="{{ asset('assets/gambar/produk/' . $produk->gambar_produk) }}" alt="{{ $produk->nama_produk }}" class="w-32 h-32 object-cover rounded-xl border border-gray-600">
                        </div>
                    @endif
                </div>

                <div class="flex items-center gap-4">
                    <label class="flex items-center space-x-2 text-gray-300">
                        <input type="checkbox" name="promo" id="promo" value="1" {{ (isset($produk) && $produk->promo == '1') ? 'checked' : '' }} onclick="promoCheck()" class="w-5 h-5 rounded border-gray-600 bg-gray-900 text-blue-600">
                        <span>Promo</span>
                    </label>
                    <input type="number" name="harga_coret" id="harga_coret" value="{{ $produk->harga_coret ?? '' }}" placeholder="Harga Coret" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white {{ (isset($produk) && $produk->promo == '1') ? '' : 'opacity-50' }}" {{ (isset($produk) && $produk->promo == '1') ? '' : 'readonly' }}>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('produk.index') }}" class="text-gray-400 hover:text-white px-6 py-3">Batal</a>
                <button type="submit" id="btnSubmit" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition flex items-center gap-2">
                    <span id="btnText">Simpan Produk</span>
                    <svg id="btnSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        function promoCheck() {
            var checkBox = document.getElementById("promo");
            var inputCoret = document.getElementById("harga_coret");
            if (checkBox.checked == true) {
                inputCoret.readOnly = false;
                inputCoret.classList.remove('opacity-50');
            } else {
                inputCoret.readOnly = true;
                inputCoret.classList.add('opacity-50');
            }
        }

        document.getElementById('produkForm').addEventListener('submit', function() {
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
