<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Template;
use App\Models\Pemesan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::all();
        $template = Template::find(1);
        
        $query = Produk::with('kategori');
        
        if ($request->has('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->has('search')) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        $produks = $query->paginate(20);

        return view('frontend.index', compact('kategoris', 'template', 'produks'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'no_wa' => 'required',
            'alamat' => 'required',
            'cart' => 'required', // JSON cart data
        ]);

        $cart = json_decode($request->cart, true);
        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong'], 400);
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        $template = Template::find(1);
        $ongkir = $template->store_ongkir ?? 0;
        $total = $subtotal + $ongkir;

        $pemesan = Pemesan::create([
            'uuid' => (string) Str::uuid(),
            'tanggal' => now(),
            'nama_pemesan' => $request->nama,
            'no_hp' => $request->no_wa,
            'alamat' => $request->alamat,
            'pesan' => $request->pesan ?? '',
            'subtotal' => $subtotal,
            'total' => $total,
            'lunas' => 0,
        ]);

        foreach ($cart as $item) {
            Transaksi::create([
                'id_pemesan' => $pemesan->id_pemesan,
                'id_produk' => $item['id'],
                'qty' => $item['qty'],
                'tanggal' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect_wa' => $this->generateWhatsAppUrl($pemesan, $cart, $ongkir, $total, $template),
            'uuid' => $pemesan->uuid
        ]);
    }

    private function generateWhatsAppUrl($pemesan, $cart, $ongkir, $total, $template)
    {
        $adminPhone = $template->store_admin_phone ?? '6281399129360';
        $message = ($template->store_opened_message ?? "Assalamu'alaikum, saya mau order:") . "\n\n";
        
        foreach ($cart as $item) {
            $message .= "*{$item['name']}* x {$item['qty']} = Rp " . number_format($item['price'] * $item['qty'], 0, ',', '.') . "\n";
        }

        $message .= "\nSubtotal: Rp " . number_format($pemesan->subtotal, 0, ',', '.');
        $message .= "\nOngkir: Rp " . number_format($ongkir, 0, ',', '.');
        $message .= "\n*Total: Rp " . number_format($total, 0, ',', '.') . "*\n";
        
        $message .= "\n*Data Pemesan:*";
        $message .= "\nNama: {$pemesan->nama_pemesan}";
        $message .= "\nNo WA: {$pemesan->no_hp}";
        $message .= "\nAlamat: {$pemesan->alamat}";
        if ($pemesan->pesan) {
            $message .= "\nCatatan: {$pemesan->pesan}";
        }
        
        $message .= "\n\nInvoice: " . url('/invoice/' . $pemesan->uuid);

        return "https://wa.me/{$adminPhone}?text=" . urlencode($message);
    }

    public function invoice($uuid)
    {
        $pemesan = Pemesan::with('transaksi.produk')->where('uuid', $uuid)->firstOrFail();
        $template = Template::find(1);
        return view('frontend.invoice', compact('pemesan', 'template'));
    }
}
