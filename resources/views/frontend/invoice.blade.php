<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $pemesan->uuid }} - {{ $template->nama_toko ?? 'Warung Q-Ta' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-900 p-4 md:p-8">

    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl overflow-hidden">
        <div class="bg-green-600 p-8 text-white text-center">
            @if($template->gambar_logo)
                <img src="{{ asset('assets/gambar/logo/' . $template->gambar_logo) }}" class="h-16 mx-auto mb-4 bg-white rounded-xl p-2" alt="Logo">
            @endif
            <h1 class="text-2xl font-bold uppercase tracking-widest">Pesanan Selesai</h1>
            <p class="opacity-80 text-sm mt-1">Terima kasih telah berbelanja di {{ $template->nama_toko ?? 'Warung Q-Ta' }}</p>
        </div>

        <div class="p-8 space-y-6">
            <div class="flex justify-between items-start border-b border-gray-100 pb-6">
                <div>
                    <h2 class="text-xs font-bold text-gray-400 uppercase">Dikirim Ke:</h2>
                    <p class="font-bold text-lg mt-1">{{ $pemesan->nama_pemesan }}</p>
                    <p class="text-sm text-gray-500">{{ $pemesan->no_hp }}</p>
                    <p class="text-sm text-gray-500 mt-2 italic leading-relaxed">{{ $pemesan->alamat }}</p>
                </div>
                <div class="text-right">
                    <h2 class="text-xs font-bold text-gray-400 uppercase">Tanggal:</h2>
                    <p class="font-bold mt-1 text-sm">{{ date('d M Y', strtotime($pemesan->tanggal)) }}</p>
                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $pemesan->lunas ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                        {{ $pemesan->lunas ? 'Lunas' : 'Menunggu Pembayaran' }}
                    </span>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-bold text-gray-400 uppercase mb-4">Rincian Produk:</h2>
                <div class="space-y-3">
                    @foreach($pemesan->transaksi as $t)
                    <div class="flex justify-between items-center bg-gray-50 p-3 rounded-2xl">
                        <div class="flex-1">
                            <p class="font-bold text-sm text-gray-800">{{ $t->produk->nama_produk ?? 'Produk Dihapus' }}</p>
                            <p class="text-xs text-gray-500">{{ $t->qty }} x Rp {{ number_format($t->produk->harga ?? 0, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-sm text-green-600">
                            Rp {{ number_format(($t->produk->harga ?? 0) * $t->qty, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-6 border-t border-gray-100 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-800">Rp {{ number_format($pemesan->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Ongkos Kirim</span>
                    <span class="font-medium text-gray-800">Rp {{ number_format($pemesan->total - $pemesan->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-xl font-black pt-4 border-t border-gray-100 mt-4">
                    <span class="text-gray-800">TOTAL</span>
                    <span class="text-green-600">Rp {{ number_format($pemesan->total, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($pemesan->pesan)
            <div class="bg-blue-50 p-4 rounded-2xl">
                <h2 class="text-xs font-bold text-blue-400 uppercase mb-1">Catatan:</h2>
                <p class="text-sm text-blue-700 italic">"{{ $pemesan->pesan }}"</p>
            </div>
            @endif

            <div class="text-center pt-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-green-600 font-bold hover:underline transition">
                    <i class="fa fa-arrow-left"></i> Kembali Belanja
                </a>
            </div>
        </div>
        
        <div class="bg-gray-50 p-6 text-center text-[10px] text-gray-400 uppercase tracking-widest font-bold">
            {{ $template->nama_toko ?? 'Warung Q-Ta' }} - Invoice Digital
        </div>
    </div>

</body>
</html>
