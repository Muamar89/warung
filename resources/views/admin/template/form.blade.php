@extends('admin.layout')

@section('title', 'Store Settings')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 p-8">
        <h3 class="font-bold text-lg text-white mb-6">Store Settings (Template)</h3>
        
        <form action="{{ route('template.update') }}" method="POST" id="templateForm" class="space-y-6" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nama Toko</label>
                    <input type="text" name="nama_toko" value="{{ $template->nama_toko }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Logo Toko</label>
                    <input type="file" name="logo" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                    @if($template->gambar_logo)
                        <div class="mt-4">
                            <img src="{{ asset('assets/gambar/logo/' . $template->gambar_logo) }}" alt="Logo" class="w-32 h-32 object-contain rounded-xl border border-gray-600 bg-white p-2">
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Banner/Slide</label>
                    <input type="file" name="slide" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-gray-700 file:text-white hover:file:bg-gray-600">
                    @if($template->gambar_slide)
                        <div class="mt-4">
                            <img src="{{ asset('assets/gambar/slide/' . $template->gambar_slide) }}" alt="Banner" class="w-full h-32 object-cover rounded-xl border border-gray-600">
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Alamat Toko</label>
                    <textarea name="alamat_toko" rows="3" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">{{ $template->alamat_toko }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Biaya Ongkir (Flat)</label>
                    <input type="number" name="store_ongkir" value="{{ $template->store_ongkir }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">WhatsApp Admin (Format: 628...)</label>
                    <input type="text" name="store_admin_phone" value="{{ $template->store_admin_phone }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Pesan Pembuka WhatsApp</label>
                    <input type="text" name="store_opened_message" value="{{ $template->store_opened_message }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Facebook Toko (URL)</label>
                    <input type="text" name="fb_toko" value="{{ $template->fb_toko }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Instagram Toko (Username)</label>
                    <input type="text" name="ig_toko" value="{{ $template->ig_toko }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Cara Order</label>
                    <textarea name="cara_order" rows="5" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">{{ $template->cara_order }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-400 mb-2">Hubungi Kami</label>
                    <textarea name="hubungi_kami" rows="3" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500">{{ $template->hubungi_kami }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <button type="button" onclick="confirmSave()" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition">Update Settings</button>
            </div>
        </form>
    </div>

    <script>
        function confirmSave() {
            Swal.fire({
                title: 'Simpan perubahan?',
                text: "Update pengaturan toko?",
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
                    document.getElementById('templateForm').submit();
                }
            })
        }
    </script>
@endsection
