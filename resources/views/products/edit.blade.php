@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-4">

    <h1 class="text-2xl font-bold flex items-center gap-2">
        ✏️ Edit Product
    </h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg">
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-8">
        <form action="{{ route('products.update', $product->id) }}"
              method="POST"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Kategori -->
            <div>
                <label class="block mb-1 font-medium">Kategori</label>
                <select name="category_id"
                        class="w-full border rounded-lg p-3
                               focus:ring-2 focus:ring-brown-500 focus:outline-none"
                        required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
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
                       value="{{ old('name', $product->name) }}"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          class="w-full border rounded-lg p-3
                                 focus:ring-2 focus:ring-brown-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>
            </div>

            <!-- Harga -->
            <div>
                <label class="block mb-1 font-medium">Harga</label>
                <input type="number"
                       name="price"
                       value="{{ old('price', $product->price) }}"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Stok -->
            <div>
                <label class="block mb-1 font-medium">Stok</label>
                <input type="number"
                       name="stock"
                       value="{{ old('stock', $product->stock) }}"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <div class="flex gap-3 pt-4">
                <button
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update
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
