@extends('admin.layout')

@section('title', 'User Management')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 overflow-hidden p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-white">Daftar User</h3>
            <a href="{{ route('user.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">Tambah User</a>
        </div>
        <table id="userTable" class="w-full text-left text-gray-300">
            <thead class="text-gray-400">
                <tr>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">No</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Nama</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Email</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach($users as $index => $u)
                <tr class="hover:bg-gray-750 transition duration-150">
                    <td class="px-4 py-4 text-sm">{{ $index + 1 }}</td>
                    <td class="px-4 py-4 text-sm font-medium text-white">{{ $u->nama }}</td>
                    <td class="px-4 py-4 text-sm">{{ $u->email }}</td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('user.edit', $u->user_id) }}" class="text-blue-400 hover:text-blue-300 font-semibold text-xs transition duration-150">Edit</a>
                            <form action="{{ route('user.delete', $u->user_id) }}" method="POST" id="delete-{{ $u->user_id }}">
                                @csrf
                                <button type="button" onclick="confirmDelete({{ $u->user_id }})" class="text-red-400 hover:text-red-300 font-semibold text-xs transition duration-150">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
    $(document).ready(function () {
        $('#userTable').DataTable({
            language: {
                search: "Cari user:",
                lengthMenu: "Tampilkan _MENU_ data"
            }
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin hapus user?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#4b5563',
            confirmButtonText: 'Ya, hapus!',
            background: '#1f2937',
            color: '#f3f4f6',
            customClass: {
                title: 'text-white',
                htmlContainer: 'text-gray-300'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-' + id).submit();
            }
        })
    }
    </script>
@endsection
