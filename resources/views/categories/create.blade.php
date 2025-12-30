@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">

    <div class="bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold mb-6 flex items-center gap-2">
            ➕ Tambah Category
        </h1>

        <form method="POST" action="/categories" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">
                    Nama Category
                </label>
                <input
                    name="name"
                    placeholder="Contoh: Espresso Based"
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brown-500 focus:outline-none"
                    required
                >
            </div>

            <div class="flex gap-3 pt-4">
                <button
                    class="bg-gradient-to-r from-brown-700 to-brown-600
                           text-white px-6 py-2 rounded-lg shadow hover:opacity-90">
                    Simpan
                </button>

                <a href="/categories"
                   class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
