@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-4">

    <h1 class="text-2xl font-bold flex items-center gap-2">
        ✏️ Edit Coffee
    </h1>

    <div class="bg-white rounded-2xl shadow p-8 space-y-4">

        <form method="POST"
              action="{{ route('coffee.update', $coffee->id) }}"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Nama -->
            <div>
                <label class="block mb-1 font-medium">Nama Coffee</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $coffee->name) }}"
                       class="w-full border rounded-lg p-3
                              focus:ring-2 focus:ring-brown-500 focus:outline-none"
                       required>
            </div>

            <!-- Image Preview -->
            <div>
                <label class="block mb-1 font-medium">Gambar</label>

                @if ($coffee->image)
                    <img src="{{ asset('storage/'.$coffee->image) }}"
                         class="w-full h-48 object-cover rounded-lg mb-3">
                @endif

                <input type="file"
                       name="image"
                       class="w-full border rounded-lg p-2">
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-1 font-medium">Deskripsi</label>
                <textarea name="description"
                          rows="4"
                          class="w-full border rounded-lg p-3
                                 focus:ring-2 focus:ring-brown-500 focus:outline-none">{{ old('description', $coffee->description) }}</textarea>
            </div>

            <!-- Action -->
            <div class="flex gap-3 pt-4">
                <button
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update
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
