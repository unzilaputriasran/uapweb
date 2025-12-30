@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Category</h1>
        <a href="/categories/create"
           class="bg-gradient-to-r from-green-600 to-green-500
                  text-white px-5 py-2 rounded-lg shadow hover:opacity-90">
            + Tambah Category
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="p-4 font-semibold text-gray-600">Nama Category</th>
                    <th class="p-4 font-semibold text-gray-600 w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $c)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="p-4 font-medium">
                        {{ $c->name }}
                    </td>
                    <td class="p-4 flex gap-3">
                        <a href="/categories/{{ $c->id }}/edit"
                           class="px-3 py-1 rounded bg-yellow-400 text-white hover:bg-yellow-500">
                            Edit
                        </a>

                        <form method="POST" action="/categories/{{ $c->id }}"
                              onsubmit="return confirm('Yakin hapus kategori ini?')">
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
                    <td colspan="2" class="p-6 text-center text-gray-500">
                        Data kategori belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
