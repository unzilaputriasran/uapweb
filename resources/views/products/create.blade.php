@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
            ➕ Tambah Product
        </h1>

        <form action="{{ route('products.store') }}"
              method="POST"
              class="space-y-4">
            @csrf

            <!-- Kategori -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select name="category_id"
                        class="w-full border rounded-lg p-3
                               focus:ring-2 focus:ring-brown-500 focus:outline-none"
                        required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Product</label>
                <input type="text"
                       name="name"
                       placeholder="Nama product"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          placeholder="Deskripsi product"
                          class="w-full border rounded-lg p-3
                                 focus:ring-2 focus:ring-brown-500 focus:outline-none"></textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium">Harga</label>
                <input type="number"
                       name="price"
                       placeholder="Contoh: 25000"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Stok -->
            <div>
                <label class="block mb-1 font-medium">Stok</label>
                <input type="number"
                       name="stock"
                       placeholder="Jumlah stok"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <div class="flex gap-3 pt-4">
                <button
                    class="bg-gradient-to-r from-blue-600 to-blue-500
                           text-white px-6 py-2 rounded-lg shadow hover:opacity-90">
                    Simpan
                </button>

                <a href="{{ route('products.index') }}"
                   class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
