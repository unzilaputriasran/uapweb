@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-800">Menu Coffee</h1>

        <a href="{{ route('coffee.create') }}"
           class="bg-gradient-to-r from-green-700 to-green-600
                  text-white px-5 py-2 rounded-lg shadow hover:opacity-90">
            + Tambah Coffee
        </a>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Grid Coffee -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($coffees as $coffee)
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

            <!-- Image -->
            <img
                src="{{ $coffee->image ? asset('storage/'.$coffee->image) : 'https://via.placeholder.com/400x300' }}"
                class="w-full h-52 object-cover">

            <!-- Content -->
            <div class="p-5 space-y-2">
                <h2 class="text-lg font-bold text-gray-800">
                    {{ $coffee->name }}
                </h2>

                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $coffee->description }}
                </p>

                <!-- Action -->
                <div class="flex gap-3 pt-3">
                    <a href="{{ route('coffee.edit', $coffee->id) }}"
                       class="px-4 py-1.5 rounded-full text-sm
                              bg-yellow-400 text-white hover:bg-yellow-500">
                        Edit
                    </a>

                    <form action="{{ route('coffee.destroy', $coffee->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin mau hapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button
                            class="px-4 py-1.5 rounded-full text-sm
                                   bg-red-500 text-white hover:bg-red-600">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center text-gray-500">
            Data coffee belum tersedia
        </div>
        @endforelse
    </div>

</div>
@endsection
