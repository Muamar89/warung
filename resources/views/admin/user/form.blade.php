@extends('admin.layout')

@section('title', isset($user) ? 'Edit User' : 'Tambah User')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 p-8">
        <h3 class="font-bold text-lg text-white mb-6">{{ isset($user) ? 'Edit User' : 'Tambah User' }}</h3>
        
        <form action="{{ route('user.store') }}" method="POST" id="userForm" class="space-y-6">
            @csrf
            @if(isset($user))
                <input type="hidden" name="user_id" value="{{ $user->user_id }}">
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nama</label>
                    <input type="text" name="nama" value="{{ $user->nama ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                    <input type="email" name="email" value="{{ $user->email ?? '' }}" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password {{ isset($user) ? '(Kosongkan jika tidak ingin mengubah)' : '' }}</label>
                    <input type="password" name="password" class="w-full px-4 py-3 bg-gray-900 border border-gray-600 rounded-xl text-white focus:ring-blue-500 focus:border-blue-500" {{ isset($user) ? '' : 'required' }}>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('user.index') }}" class="text-gray-400 hover:text-white px-6 py-3">Batal</a>
                <button type="submit" id="btnSubmit" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition flex items-center gap-2">
                    <span id="btnText">Simpan User</span>
                    <svg id="btnSpinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('userForm').addEventListener('submit', function() {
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
