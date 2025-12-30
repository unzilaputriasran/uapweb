@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto space-y-4">

    <h1 class="text-2xl font-bold flex items-center gap-2">
        ✏️ Edit Category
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

    <div class="bg-white p-8 rounded-2xl shadow">
        <form action="{{ route('categories.update', $category->id) }}"
              method="POST"
              class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium">
                    Nama Category
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $category->name) }}"
                    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-brown-500 focus:outline-none"
                    required
                >
            </div>

            <div class="flex gap-3 pt-4">
                <button
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Update
                </button>

                <a href="{{ route('categories.index') }}"
                   class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
