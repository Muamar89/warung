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
                <button type="button" onclick="confirmSave()" class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-xl font-bold transition">Simpan User</button>
            </div>
        </form>
    </div>

    <script>
        function confirmSave() {
            Swal.fire({
                title: 'Simpan data?',
                text: "Apakah data user sudah benar?",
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
                    document.getElementById('userForm').submit();
                }
            })
        }
    </script>
@endsection
