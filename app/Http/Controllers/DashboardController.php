<?php

namespace App\Http\Controllers;

use App\Models\Pemesan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Pemesan::with('transaksi.produk')
                           ->orderBy('id_pemesan', 'desc');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $lunasBtn = !$row->lunas ? '<form action="'.route('pemesan.lunas', $row->id_pemesan).'" method="POST" id="lunas-'.$row->id_pemesan.'" class="inline">
                                                    '.csrf_field().'
                                                    <button type="button" onclick="confirmLunas('.$row->id_pemesan.')" class="text-green-400 hover:text-green-300 text-xs font-bold mr-2">Lunas</button>
                                                </form>' : '';
                    $deleteBtn = '<form action="'.route('pemesan.delete', $row->id_pemesan).'" method="POST" id="delete-'.$row->id_pemesan.'" class="inline">
                                    '.csrf_field().'
                                    <button type="button" onclick="confirmDelete('.$row->id_pemesan.')" class="text-red-400 hover:text-red-300 text-xs font-bold">Hapus</button>
                                  </form>';
                    return $lunasBtn . $deleteBtn;
                })
                ->addColumn('formatted_total', function($row){
                    return 'Rp ' . number_format($row->total, 0, ',', '.');
                })
                ->addColumn('produk_list', function($row){
                    $list = '';
                    foreach($row->transaksi as $t){
                        $list .= '- ' . ($t->produk->nama_produk ?? 'N/A') . '<br>';
                    }
                    return $list;
                })
                ->rawColumns(['action', 'produk_list'])
                ->make(true);
        }

        $stats = [
            'total' => Pemesan::count(),
            'lunas' => Pemesan::where('lunas', 1)->count(),
            'belum_lunas' => Pemesan::where('lunas', 0)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function delete($id)
    {
        Pemesan::find($id)->delete();
        return back()->with('success', 'Pesanan berhasil dihapus');
    }

    public function lunas($id)
    {
        $pemesan = Pemesan::find($id);
        if ($pemesan) {
            $pemesan->lunas = 1;
            $pemesan->save();

            $nohp = $pemesan->no_hp;
            $hp = $nohp;
            if (substr(trim($nohp), 0, 2) == "62") {
                $hp = trim($nohp);
            } elseif (substr(trim($nohp), 0, 1) == "0") {
                $hp = "62" . substr(trim($nohp), 1);
            }
            
            $message = 'Invoice : ' . url('invoice/i/' . $pemesan->uuid);
            return redirect("https://wa.me/" . $hp . "?text=" . urlencode($message));
        }
        return back()->with('error', 'Pesanan tidak ditemukan');
    }
}
