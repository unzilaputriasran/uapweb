@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto">

    <div class="bg-white rounded-2xl shadow p-8 space-y-4">
        <h1 class="text-2xl font-bold flex items-center gap-2">
            ☕ Tambah Coffee
        </h1>

        <form action="{{ route('coffee.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Coffee</label>
                <input type="text"
                       name="name"
                       placeholder="Contoh: Cappuccino"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          placeholder="Deskripsi singkat coffee"
                          class="w-full border rounded-lg p-3
                                 focus:ring-2 focus:ring-brown-500 focus:outline-none"></textarea>
            </div>

            <!-- Image -->
            <div>
                <label class="block mb-1 font-medium">Gambar</label>
                <input type="file"
                       name="image"
                       class="w-full border rounded-lg p-2">
            </div>

            <!-- Action -->
            <div class="flex gap-3 pt-4">
                <button
                    class="bg-gradient-to-r from-green-700 to-green-600
                           text-white px-6 py-2 rounded-lg shadow hover:opacity-90">
                    Simpan
                </button>

                <a href="{{ route('coffee.index') }}"
                   class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
