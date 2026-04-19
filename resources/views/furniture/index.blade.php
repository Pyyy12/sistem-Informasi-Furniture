@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Manajemen <span class="text-red-600">Furniture</span></h1>
            <p class="text-gray-500">Tambah, ubah, atau hapus inventaris barang anda.</p>
        </div>
        <button class="bg-red-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-red-700 shadow-lg shadow-red-200 transition">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Furniture
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl border-l-8 border-red-600 shadow-sm">
            <p class="text-gray-500 font-medium">Total Produk</p>
            <h3 class="text-2xl font-bold">{{ count($furnitures) }} Item</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl border-l-8 border-gray-900 shadow-sm">
            <p class="text-gray-500 font-medium">Stok Menipis</p>
            <h3 class="text-2xl font-bold text-red-600">5 Item</h3>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-4 font-bold text-gray-700">Info Barang</th>
                    <th class="px-6 py-4 font-bold text-gray-700">Kategori</th>
                    <th class="px-6 py-4 font-bold text-gray-700">Harga</th>
                    <th class="px-6 py-4 font-bold text-gray-700 text-center">Stok</th>
                    <th class="px-6 py-4 font-bold text-gray-700 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($furnitures as $item)
                <tr class="hover:bg-red-50/30 transition">
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden">
                                <img src="{{ asset('storage/'.$item->gambar) }}" class="object-cover w-full h-full">
                            </div>
                            <span class="font-semibold">{{ $item->nama_barang }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $item->kategori }}</td>
                    <td class="px-6 py-4 font-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">{{ $item->stok }}</span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button class="text-blue-600 hover:text-blue-800"><i class="fa-solid fa-pen-to-square"></i></button>
                        <form action="{{ route('admin.furniture.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:text-red-800"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection