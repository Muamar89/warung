<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TemplateController extends Controller
{
    public function edit()
    {
        $template = Template::find(1);
        if (!$template) {
            $template = Template::create(['id_template' => 1]);
        }
        return view('admin.template.form', compact('template'));
    }

    public function update(Request $request)
    {
        $template = Template::find(1);
        
        $data = $request->validate([
            'nama_toko' => 'nullable',
            'alamat_toko' => 'nullable',
            'fb_toko' => 'nullable',
            'ig_toko' => 'nullable',
            'store_ongkir' => 'nullable|numeric',
            'store_admin_phone' => 'nullable',
            'store_opened_message' => 'nullable',
            'cara_order' => 'nullable',
            'hubungi_kami' => 'nullable',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'slide' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $name = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $logo->move(public_path('assets/gambar/logo'), $name);
            $template->gambar_logo = $name;
        }

        if ($request->hasFile('slide')) {
            $slide = $request->file('slide');
            $name = 'slide_' . time() . '.' . $slide->getClientOriginalExtension();
            $slide->move(public_path('assets/gambar/slide'), $name);
            $template->gambar_slide = $name;
        }

        $template->nama_toko = $request->nama_toko;
        $template->alamat_toko = $request->alamat_toko;
        $template->fb_toko = $request->fb_toko;
        $template->ig_toko = $request->ig_toko;
        $template->store_ongkir = $request->store_ongkir;
        $template->store_admin_phone = $request->store_admin_phone;
        $template->store_opened_message = $request->store_opened_message;
        $template->cara_order = $request->cara_order;
        $template->hubungi_kami = $request->hubungi_kami;
        $template->updated_by = Auth::id();
        $template->updated_date = now();
        $template->save();

        return redirect()->route('template.edit')->with('success', 'Template berhasil diupdate');
    }
}
