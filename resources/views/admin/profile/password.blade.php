@extends('admin.layout')

@section('title', 'Ubah Password')

@section('content')
    <div class="max-w-xl mx-auto bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 p-8">
        <h3 class="font-bold text-lg text-white mb-6">Ubah Password</h3>
        
        @if(session('success'))
            <div class="bg-green-600 text-white p-4 rounded-xl mb-6">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-600 text-white p-4 rounded-xl mb-6">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </div>
        @endif

        <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm text-gray-400 mb-1">Password Lama</label>
                <input type="password" name="current_password" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white" required>
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Password Baru</label>
                <input type="password" name="password" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white" required>
            </div>
            <div>
                <label class="block text-sm text-gray-400 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white py-3 rounded-xl font-bold mt-4">Simpan Password</button>
        </form>
    </div>
@endsection
