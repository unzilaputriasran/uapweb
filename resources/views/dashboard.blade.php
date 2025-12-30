@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-[#7b4a2e] to-[#a47148]
                text-white p-8 rounded-2xl shadow-lg">
        <h1 class="text-3xl font-bold flex items-center gap-3">
            ☕ Coffee Shop Dashboard
        </h1>
        <p class="mt-2 text-white/80">
            Selamat datang di sistem manajemen Coffee Shop
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- TOTAL MENU -->
        <div class="bg-white rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Menu Coffee</p>
                    <p class="text-4xl font-bold text-brown-700 mt-2">
                        {{ $totalMenu }}
                    </p>
                </div>
                <div class="text-4xl">
                    ☕
                </div>
            </div>
        </div>

        <!-- TOTAL DATA -->
        <div class="bg-white rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Data Coffee</p>
                    <p class="text-4xl font-bold text-brown-700 mt-2">
                        {{ $totalCoffee }}
                    </p>
                </div>
                <div class="text-4xl">
                    📦
                </div>
            </div>
        </div>

        <!-- TOTAL STOK -->
        <div class="bg-white rounded-2xl p-6 shadow hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Total Stok</p>
                    <p class="text-4xl font-bold text-brown-700 mt-2">
                        {{ $totalStock }}
                    </p>
                </div>
                <div class="text-4xl">
                    📊
                </div>
            </div>
        </div>

    </div>

    <!-- INFORMASI -->
    <div class="bg-white rounded-2xl p-6 shadow">
        <h2 class="text-lg font-semibold mb-2 flex items-center gap-2">
            ℹ️ Informasi
        </h2>
        <p class="text-gray-600 leading-relaxed">
            Dashboard ini digunakan untuk mengelola data kategori dan produk
            coffee shop, termasuk harga dan stok produk yang tersimpan
            di dalam database.
        </p>
    </div>

</div>
@endsection
