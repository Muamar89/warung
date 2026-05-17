<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ $template->nama_toko ?? 'Warung Q-Ta' }}</title>
    @if($template && $template->gambar_logo)
        <link rel="icon" href="{{ asset('assets/gambar/logo/' . $template->gambar_logo) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-tap-highlight-color: transparent; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .product-card { transition: transform 0.1s active; }
        .product-card:active { transform: scale(0.98); }
        .bottom-nav { box-shadow: 0 -2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 pb-20">

    <!-- Header / Logo -->
    <header class="bg-white p-4 sticky top-0 z-30 shadow-sm border-b border-gray-100">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                @if($template->gambar_logo)
                    <img src="{{ asset('assets/gambar/logo/' . $template->gambar_logo) }}" class="h-10 w-10 object-contain" alt="Logo">
                @else
                    <div class="h-10 w-10 bg-green-500 rounded-full flex items-center justify-center text-white">
                        <i class="fa fa-shop"></i>
                    </div>
                @endif
                <h1 class="font-bold text-lg tracking-tight">{{ $template->nama_toko ?? 'Warung Q-Ta' }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="showInfo('Cara Order', `{{ addslashes($template->cara_order ?? 'Belum diatur') }}`)" class="p-2 text-gray-600 hover:text-green-600 transition">
                    <i class="fa fa-book text-xl"></i>
                </button>
                <button onclick="showInfo('Hubungi Kami', `{{ addslashes($template->hubungi_kami ?? 'Belum diatur') }}`)" class="p-2 text-gray-600 hover:text-green-600 transition">
                    <i class="fa fa-headset text-xl"></i>
                </button>
                <button onclick="openCart()" class="relative p-2 text-gray-600">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                    <span id="cart-count" class="absolute top-0 right-0 bg-red-500 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full hidden">0</span>
                </button>
            </div>
        </div>
        
        <!-- Search Bar -->
        <form action="{{ route('home') }}" method="GET" class="mt-3">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full bg-gray-100 border-none rounded-xl py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-green-500 transition">
                <i class="fa fa-search absolute left-3.5 top-3 text-gray-400"></i>
            </div>
        </form>
    </header>

    <!-- Banner / Slide -->
    @if($template->gambar_slide)
    <div class="px-4 py-3">
        <div class="rounded-2xl overflow-hidden shadow-sm">
            <img src="{{ asset('assets/gambar/slide/' . $template->gambar_slide) }}" class="w-full aspect-[2/1] object-cover" alt="Promo">
        </div>
    </div>
    @endif

    <!-- Categories -->
    <div class="sticky top-[125px] z-20 bg-gray-50/95 backdrop-blur-sm py-2 overflow-x-auto hide-scrollbar whitespace-nowrap px-4 border-b border-gray-100">
        <a href="{{ route('home') }}" class="inline-block px-5 py-2 rounded-full text-sm font-semibold transition {{ !request('kategori') ? 'bg-green-600 text-white shadow-md shadow-green-200' : 'bg-white text-gray-600 border border-gray-200' }} mr-2">
            Semua
        </a>
        @foreach($kategoris as $k)
            <a href="{{ route('home', ['kategori' => $k->id_kategori]) }}" class="inline-block px-5 py-2 rounded-full text-sm font-semibold transition {{ request('kategori') == $k->id_kategori ? 'bg-green-600 text-white shadow-md shadow-green-200' : 'bg-white text-gray-600 border border-gray-200' }} mr-2">
                {{ $k->nama_kategori }}
            </a>
        @endforeach
    </div>

    <!-- Recent Order Notification -->
    <div id="order-toast" class="fixed bottom-4 left-4 z-40 hidden transition-all duration-500 ease-in-out transform translate-x-[-100%]">
        <div class="bg-white p-3 rounded-2xl shadow-lg border border-gray-100 flex items-center gap-3 pr-6">
            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fa fa-bell text-green-600"></i>
            </div>
            <div>
                <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider">Baru saja dibeli</p>
                <p id="order-text" class="text-xs font-bold text-gray-800">Budi baru saja memesan Beras</p>
            </div>
        </div>
    </div>

    <!-- Product Grid -->
    <div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse($produks as $p)
        <div class="product-card bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 flex flex-col h-full">
            <div class="relative aspect-square w-full overflow-hidden bg-gray-100">
                @if($p->gambar_produk)
                    <img src="{{ asset('assets/gambar/produk/' . $p->gambar_produk) }}" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" alt="{{ $p->nama_produk }}">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                        <i class="fa fa-image text-3xl"></i>
                    </div>
                @endif
                @if($p->promo == '1')
                    <span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase shadow-sm">Promo</span>
                @endif
            </div>
            <div class="p-3 flex flex-col flex-1">
                <h3 class="text-xs font-medium text-gray-500 mb-1">{{ $p->kategori->nama_kategori ?? 'Umum' }}</h3>
                <h2 class="text-sm font-bold text-gray-800 line-clamp-2 leading-tight mb-2 flex-1">{{ $p->nama_produk }}</h2>
                
                <div class="flex flex-col mb-3">
                    <span class="text-green-600 font-extrabold text-base">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                    @if($p->promo == '1' && $p->harga_coret)
                        <span class="text-gray-400 text-[10px] line-through">Rp {{ number_format($p->harga_coret, 0, ',', '.') }}</span>
                    @endif
                    <span class="text-gray-400 text-[10px] mt-1">{{ $p->berat }}</span>
                </div>

                <button onclick="addToCart({{ $p->id_produk }}, '{{ addslashes($p->nama_produk) }}', {{ $p->harga }})" class="w-full bg-green-500 hover:bg-green-600 active:bg-green-700 text-white font-bold py-2 rounded-xl text-xs transition flex items-center justify-center gap-2">
                    <i class="fa fa-plus"></i> Tambah
                </button>
            </div>
        </div>
        @empty
        <div class="col-span-full py-20 text-center">
            <div class="text-gray-300 mb-4"><i class="fa-solid fa-box-open text-6xl"></i></div>
            <p class="text-gray-500 font-medium">Produk tidak ditemukan</p>
            <a href="{{ route('home') }}" class="text-green-600 font-bold text-sm mt-2 block">Lihat semua produk</a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="px-4 pb-10">
        {{ $produks->links() }}
    </div>

    <!-- Bottom Cart Bar (Floating) -->
    <div id="cart-floating" class="fixed bottom-6 right-6 z-40 hidden md:right-10">
        <button onclick="openCart()" class="bg-green-600 text-white p-4 rounded-full shadow-2xl flex items-center gap-3 animate-bounce hover:animate-none hover:scale-105 transition-all shadow-green-200">
            <div class="relative">
                <i class="fa fa-cart-shopping text-xl"></i>
                <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] font-bold px-1.5 rounded-full hidden">0</span>
            </div>
            <div class="hidden md:block text-left">
                <p id="floating-total" class="font-bold text-sm">Rp 0</p>
            </div>
        </button>
    </div>

    <!-- Mobile-specific Bottom Bar -->
    <div id="cart-floating-mobile" class="fixed bottom-4 left-4 right-4 z-40 hidden md:hidden">
        <button onclick="openCart()" class="w-full bg-green-600 text-white p-4 rounded-2xl shadow-2xl flex items-center justify-between animate-bounce shadow-green-200">
            <div class="flex items-center gap-3">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="fa fa-cart-shopping"></i>
                </div>
                <div class="text-left leading-tight">
                    <p id="floating-count-mobile" class="text-xs opacity-90">0 Item</p>
                    <p id="floating-total-mobile" class="font-bold text-sm">Rp 0</p>
                </div>
            </div>
            <div class="flex items-center gap-2 font-bold text-sm uppercase tracking-wide">
                Cek Pesanan <i class="fa fa-chevron-right text-xs"></i>
            </div>
        </button>
    </div>

    <!-- Cart Overlay / Modal -->
    <div id="cart-modal" class="fixed inset-0 z-50 hidden flex justify-end items-end md:items-stretch">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeCart()"></div>
        <div class="relative w-full md:max-w-md bg-white rounded-t-[32px] md:rounded-t-none md:rounded-l-[32px] mt-auto md:mt-0 h-[90%] md:h-full flex flex-col shadow-2xl transition-all duration-300 transform translate-y-full md:translate-y-0 md:translate-x-full" id="cart-content">
            <div class="p-6 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
                <h2 class="text-xl font-bold">Keranjang Belanja</h2>
                <button onclick="closeCart()" class="text-gray-400 p-1 hover:text-red-500 transition"><i class="fa fa-times text-xl"></i></button>
            </div>
            
            <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-4">
                <!-- Cart items list -->
            </div>

            <div class="p-6 bg-gray-50 space-y-4 border-t border-gray-200">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Subtotal</span>
                        <span id="modal-subtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-500">
                        <span>Ongkir</span>
                        <span>Rp {{ number_format($template->store_ongkir ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-lg border-t border-gray-200 pt-2 mt-2">
                        <span>Total</span>
                        <span id="modal-total" class="text-green-600">Rp 0</span>
                    </div>
                </div>

                <div class="space-y-3 pt-2">
                    <input type="text" id="cust-name" placeholder="Nama Anda" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500">
                    <input type="tel" id="cust-wa" placeholder="No. WhatsApp (Contoh: 0812...)" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500">
                    <textarea id="cust-address" placeholder="Alamat Lengkap" rows="2" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500"></textarea>
                    <textarea id="cust-note" placeholder="Catatan (Opsional)" rows="2" class="w-full p-3 rounded-xl border border-gray-300 text-sm focus:ring-2 focus:ring-green-500"></textarea>
                </div>

                <button onclick="processCheckout()" id="btn-checkout" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 rounded-2xl transition shadow-lg shadow-green-100 flex items-center justify-center gap-3">
                    <i class="fa-brands fa-whatsapp text-xl"></i> PESAN SEKARANG
                </button>
            </div>
        </div>
    </div>

    <!-- Info Drawer -->
    <div id="info-drawer" class="fixed inset-0 z-50 hidden flex justify-end items-end md:items-stretch">
        <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeInfo()"></div>
        <div class="relative w-full md:max-w-md bg-white rounded-t-[32px] md:rounded-t-none md:rounded-l-[32px] mt-auto md:mt-0 h-[90%] md:h-full flex flex-col shadow-2xl transition-all duration-300 transform translate-y-full md:translate-y-0 md:translate-x-full" id="info-content">
            <div class="p-6 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
                <h2 id="info-title" class="text-xl font-bold">Info</h2>
                <button onclick="closeInfo()" class="text-gray-400 p-1 hover:text-red-500 transition"><i class="fa fa-times text-xl"></i></button>
            </div>
            <div id="info-body" class="flex-1 overflow-y-auto p-6 text-gray-700 leading-relaxed">
                <!-- Content -->
            </div>
        </div>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem('warung_cart')) || [];
        const ongkir = {{ $template->store_ongkir ?? 0 }};

        function showInfo(title, content) {
            $('#info-title').text(title);
            $('#info-body').html(content);
            $('#info-drawer').removeClass('hidden').addClass('flex');
            setTimeout(() => {
                $('#info-content').removeClass('translate-y-full md:translate-x-full').addClass('translate-y-0 md:translate-x-0');
            }, 10);
            $('body').addClass('overflow-hidden');
        }

        function closeInfo() {
            $('#info-content').addClass('translate-y-full md:translate-x-full').removeClass('translate-y-0 md:translate-x-0');
            setTimeout(() => {
                $('#info-drawer').addClass('hidden').removeClass('flex');
                $('body').removeClass('overflow-hidden');
            }, 300);
        }

        $(document).ready(function() {
            updateCartUI();
            startOrderNotifications();
        });

        function startOrderNotifications() {
            const names = ['Budi', 'Siti', 'Andi', 'Dewi', 'Rudi', 'Eka', 'Fani'];
            const products = ['Beras 5kg', 'Minyak Goreng', 'Telur 1kg', 'Gula Pasir', 'Indomie', 'Sabun Cuci'];
            
            setInterval(() => {
                const randomName = names[Math.floor(Math.random() * names.length)];
                const randomProd = products[Math.floor(Math.random() * products.length)];
                
                $('#order-text').text(`${randomName} baru saja memesan ${randomProd}`);
                $('#order-toast').removeClass('hidden').removeClass('translate-x-[-100%]').addClass('translate-x-0');
                
                setTimeout(() => {
                    $('#order-toast').removeClass('translate-x-0').addClass('translate-x-[-100%]');
                }, 4000);
            }, 8000);
        }

        function addToCart(id, name, price) {
            let existing = cart.find(item => item.id === id);
            if (existing) {
                existing.qty++;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            saveCart();
            updateCartUI();
            
            // Animation feedback
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Ditambahkan ke keranjang',
                showConfirmButton: false,
                timer: 1500
            });
        }

        function updateCartUI() {
            const count = cart.reduce((acc, item) => acc + item.qty, 0);
            const subtotal = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);
            
            $('#cart-count').text(count).toggleClass('hidden', count === 0);
            $('#floating-count').text(`${count} Item`);
            $('#floating-total').text(`Rp ${subtotal.toLocaleString('id-ID')}`);
            $('#cart-floating').toggleClass('hidden', count === 0);
            
            $('#modal-subtotal').text(`Rp ${subtotal.toLocaleString('id-ID')}`);
            $('#modal-total').text(`Rp ${(subtotal + (count > 0 ? ongkir : 0)).toLocaleString('id-ID')}`);

            renderCartItems();
        }

        function renderCartItems() {
            const container = $('#cart-items');
            container.empty();

            if (cart.length === 0) {
                container.append(`
                    <div class="text-center py-10">
                        <i class="fa fa-cart-shopping text-gray-200 text-5xl mb-4"></i>
                        <p class="text-gray-400">Keranjang Anda kosong</p>
                    </div>
                `);
                return;
            }

            cart.forEach(item => {
                container.append(`
                    <div class="flex items-center justify-between gap-4 bg-white p-2 rounded-xl">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-sm truncate">${item.name}</h3>
                            <p class="text-green-600 text-xs font-bold">Rp ${item.price.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <button onclick="changeQty(${item.id}, -1)" class="w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-500"><i class="fa fa-minus text-[10px]"></i></button>
                            <span class="font-bold text-sm w-4 text-center">${item.qty}</span>
                            <button onclick="changeQty(${item.id}, 1)" class="w-8 h-8 rounded-full bg-green-100 text-green-600 flex items-center justify-center"><i class="fa fa-plus text-[10px]"></i></button>
                        </div>
                    </div>
                `);
            });
        }

        function changeQty(id, delta) {
            let item = cart.find(item => item.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                }
                saveCart();
                updateCartUI();
            }
        }

        function saveCart() {
            localStorage.setItem('warung_cart', JSON.stringify(cart));
        }

        function openCart() {
            $('#cart-modal').removeClass('hidden').addClass('flex');
            setTimeout(() => {
                $('#cart-content').removeClass('translate-y-full md:translate-x-full').addClass('translate-y-0 md:translate-x-0');
            }, 10);
            $('body').addClass('overflow-hidden');
        }

        function closeCart() {
            $('#cart-content').addClass('translate-y-full md:translate-x-full').removeClass('translate-y-0 md:translate-x-0');
            setTimeout(() => {
                $('#cart-modal').addClass('hidden').removeClass('flex');
                $('body').removeClass('overflow-hidden');
            }, 300);
        }

        function processCheckout() {
            const name = $('#cust-name').val();
            const wa = $('#cust-wa').val();
            const address = $('#cust-address').val();
            const note = $('#cust-note').val();

            if (!name || !wa || !address) {
                Swal.fire('Error', 'Harap isi Nama, No WA, dan Alamat', 'error');
                return;
            }

            if (cart.length === 0) {
                Swal.fire('Error', 'Keranjang belanja kosong', 'error');
                return;
            }

            $('#btn-checkout').prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');

            $.ajax({
                url: "{{ route('checkout') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    nama: name,
                    no_wa: wa,
                    alamat: address,
                    pesan: note,
                    cart: JSON.stringify(cart)
                },
                success: function(res) {
                    if (res.success) {
                        localStorage.removeItem('warung_cart');
                        cart = [];
                        window.location.href = res.redirect_wa;
                    }
                },
                error: function(err) {
                    $('#btn-checkout').prop('disabled', false).html('<i class="fa-brands fa-whatsapp text-xl"></i> PESAN SEKARANG');
                    Swal.fire('Error', 'Gagal memproses pesanan', 'error');
                }
            });
        }
    </script>
</body>
</html>
