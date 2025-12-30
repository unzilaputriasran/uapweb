@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Product</h1>

        <a href="{{ route('products.create') }}"
           class="bg-gradient-to-r from-blue-600 to-blue-500
                  text-white px-5 py-2 rounded-lg shadow hover:opacity-90">
            + Tambah Product
        </a>
    </div>

    <!-- Alert -->
    @if (session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 text-left font-semibold text-gray-600">Nama</th>
                    <th class="p-4 text-left font-semibold text-gray-600">Kategori</th>
                    <th class="p-4 text-left font-semibold text-gray-600">Harga</th>
                    <th class="p-4 text-left font-semibold text-gray-600">Stok</th>
                    <th class="p-4 text-left font-semibold text-gray-600 w-48">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-4 font-medium">{{ $product->name }}</td>
                    <td class="p-4">{{ $product->category->name ?? '-' }}</td>
                    <td class="p-4">Rp {{ number_format($product->price) }}</td>
                    <td class="p-4">{{ $product->stock }}</td>
                    <td class="p-4 flex gap-2">
                        <a href="{{ route('products.edit', $product->id) }}"
                           class="px-3 py-1 rounded bg-yellow-400 text-white hover:bg-yellow-500">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin mau hapus product ini?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-3 py-1 rounded bg-red-500 text-white hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        Data product belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
