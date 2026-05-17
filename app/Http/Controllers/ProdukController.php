<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Produk::with('kategori');
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $editBtn = '<a href="'.route('produk.edit', $row->id_produk).'" class="text-blue-400 hover:text-blue-300 font-semibold text-xs transition duration-150 mr-3"><i class="fa fa-edit"></i> Edit</a>';
                    $deleteBtn = '<form action="'.route('produk.delete', $row->id_produk).'" method="POST" id="delete-'.$row->id_produk.'" class="inline">
                                    '.csrf_field().'
                                    <button type="button" onclick="confirmDelete('.$row->id_produk.')" class="text-red-400 hover:text-red-300 font-semibold text-xs transition duration-150"><i class="fa fa-trash"></i> Hapus</button>
                                  </form>';
                    return $editBtn . $deleteBtn;
                })
                ->addColumn('nama_kategori', function($row){
                    return $row->kategori->nama_kategori ?? 'N/A';
                })
                ->addColumn('formatted_harga', function($row){
                    return 'Rp ' . number_format($row->harga, 0, ',', '.');
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.produk.index');
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.form', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => 'required',
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'berat' => 'nullable',
            'promo' => 'nullable',
            'harga_coret' => 'nullable|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '_' . $image->getClientOriginalName();
            $destinationPath = public_path('assets/gambar/produk');
            $image->move($destinationPath, $name);
            $data['gambar_produk'] = $name;
        }

        if ($request->id_produk) {
            $produk = Produk::find($request->id_produk);
            $produk->update($data);
            return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
        } else {
            Produk::create($data);
            return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
        }
    }

    public function edit($id)
    {
        $produk = Produk::find($id);
        $kategoris = Kategori::all();
        return view('admin.produk.form', compact('produk', 'kategoris'));
    }

    public function delete($id)
    {
        Produk::find($id)->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }

    public function import(Request $request)
    {
        $request->validate([
            'fileExcel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ]);

        $file = $request->file('fileExcel');
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        $count = 0;
        foreach ($rows as $index => $row) {
            // Skip header row
            if ($index == 0) continue;

            $nama = $row[0] ?? null;
            $stok = $row[1] ?? 0;
            $harga = $row[2] ?? 0;
            $kategoriName = $row[3] ?? null;
            $berat = $row[4] ?? null;

            if ($nama && $kategoriName) {
                // Find or create category
                $kategori = Kategori::firstOrCreate(
                    ['nama_kategori' => $kategoriName],
                    ['gambar_kategori' => null]
                );

                Produk::create([
                    'id_kategori' => $kategori->id_kategori,
                    'nama_produk' => $nama,
                    'stok' => $stok,
                    'harga' => $harga,
                    'berat' => $berat,
                    'promo' => '0',
                ]);
                $count++;
            }
        }

        return redirect()->route('produk.index')->with('success', $count . ' Produk berhasil di-import');
    }

    public function downloadTemplate()
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set Header
        $sheet->setCellValue('A1', 'Nama Produk');
        $sheet->setCellValue('B1', 'Stok');
        $sheet->setCellValue('C1', 'Harga');
        $sheet->setCellValue('D1', 'Nama Kategori');
        $sheet->setCellValue('E1', 'Berat/Satuan');

        // Add example row
        $sheet->setCellValue('A2', 'Contoh Produk A');
        $sheet->setCellValue('B2', '100');
        $sheet->setCellValue('C2', '50000');
        $sheet->setCellValue('D2', 'Frozen Food');
        $sheet->setCellValue('E2', '500 gr');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="template_import_produk.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}
