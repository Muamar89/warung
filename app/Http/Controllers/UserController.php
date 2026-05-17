<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.form');
    }

    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required',
            'email' => 'required|email|unique:user,email,' . ($request->user_id ?? 'NULL') . ',user_id',
        ];

        if (!$request->user_id || $request->password) {
            $rules['password'] = 'required|min:6';
        }

        $request->validate($rules);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->user_id) {
            User::find($request->user_id)->update($data);
            return redirect()->route('user.index')->with('success', 'User berhasil diperbarui');
        } else {
            User::create($data);
            return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
        }
    }

    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.user.form', compact('user'));
    }

    public function delete($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }
        User::find($id)->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }
}
