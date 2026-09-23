<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Master Data Makanan</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('foods.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
            + Tambah Makanan
        </a>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white border shadow-sm rounded-lg overflow-hidden mt-4">
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-100 border-b text-gray-600 text-sm">
                        <th class="p-3 text-center">No</th>
                        <th class="p-3 text-center">Gambar</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Kategori</th>
                        <th class="p-3 text-left">Harga</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($foods as $index => $food)
                    <tr class="border-b text-sm hover:bg-gray-50">
                        <!-- Kolom Nomor -->
                        <td class="p-3 text-center font-medium text-gray-500">
                            {{ $foods->firstItem() + $index }}
                        </td>

                        <!-- Kolom Gambar -->
                        <td class="p-3 text-center">
                            @if($food->image)
                                <img src="{{ asset('storage/' . $food->image) }}" alt="{{ $food->name }}" class="w-16 h-16 object-cover rounded-md mx-auto border">
                            @else
                                <span class="text-xs text-gray-400 italic">Tanpa Foto</span>
                            @endif
                        </td>

                        <!-- Kolom Nama -->
                        <td class="p-3 font-semibold text-gray-800">{{ $food->name }}</td>

                        <!-- Kolom Kategori -->
                        <td class="p-3 text-gray-600">{{ $food->category }}</td>

                        <!-- Kolom Harga -->
                        <td class="p-3 font-bold text-green-600">Rp {{ number_format($food->price, 0, ',', '.') }}</td>

                        <!-- Kolom Aksi -->
                        <td class="p-3 text-center">
                            <a href="{{ route('foods.edit', $food->id) }}" class="text-blue-600 hover:underline mr-3 font-semibold">Edit</a>
                            <form action="{{ route('foods.destroy', $food->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="text-red-600 hover:underline font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">Belum ada data makanan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Tombol Pagination -->
        <div class="mt-4">
            {{ $foods->links() }}
        </div>
    </div>
</x-app-layout>