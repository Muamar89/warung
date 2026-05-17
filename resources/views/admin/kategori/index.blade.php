@extends('admin.layout')

@section('title', 'Kategori')

@section('content')
    <div class="bg-gray-800 shadow-2xl rounded-2xl border border-gray-700 overflow-hidden p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-white">Daftar Kategori</h3>
            <a href="{{ route('kategori.create') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm">Tambah Kategori</a>
        </div>
        <table id="kategoriTable" class="w-full text-left text-gray-300">
            <thead class="text-gray-400">
                <tr>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">No</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Nama Kategori</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Gambar</th>
                    <th class="px-4 py-3 text-xs font-semibold uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
                @foreach($kategoris as $index => $k)
                <tr class="hover:bg-gray-750 transition duration-150">
                    <td class="px-4 py-4 text-sm">{{ $index + 1 }}</td>
                    <td class="px-4 py-4 text-sm font-medium text-white">{{ $k->nama_kategori }}</td>
                    <td class="px-4 py-4 text-sm">
                        @if($k->gambar_kategori)
                            <img src="{{ asset('assets/gambar/kategori/' . $k->gambar_kategori) }}" alt="{{ $k->nama_kategori }}" class="w-12 h-12 object-cover rounded-lg">
                        @else
                            <span class="text-gray-500 italic text-xs">No image</span>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-sm whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('kategori.edit', $k->id_kategori) }}" class="text-blue-400 hover:text-blue-300 font-semibold text-xs transition duration-150">Edit</a>
                            <form action="{{ route('kategori.delete', $k->id_kategori) }}" method="POST" id="delete-{{ $k->id_kategori }}">
                                @csrf
                                <button type="button" onclick="confirmDelete({{ $k->id_kategori }})" class="text-red-400 hover:text-red-300 font-semibold text-xs transition duration-150">Hapus</button>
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
            $('#kategoriTable').DataTable({
                "language": {
                    "search": "Cari kategori:",
                    "lengthMenu": "Tampilkan _MENU_ data"
                }
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: 'Yakin hapus kategori?',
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
