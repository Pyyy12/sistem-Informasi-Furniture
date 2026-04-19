@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4">
    <div class="bg-red-600 rounded-3xl p-10 mb-12 flex flex-col md:flex-row items-center justify-between text-white">
        <div class="md:w-1/2 space-y-4">
            <h1 class="text-5xl font-extrabold">Furniture Premium untuk Hunian Anda</h1>
            <p class="text-red-100 text-lg">Dapatkan koleksi kursi, meja, dan lemari terbaik dengan kualitas ekspor.</p>
            <a href="#koleksi" class="inline-block bg-white text-red-600 px-8 py-3 rounded-xl font-bold shadow-lg hover:bg-gray-100 transition">Cek Koleksi</a>
        </div>
        <div class="md:w-1/3 mt-8 md:mt-0">
            <i class="fa-solid fa-couch text-[150px] opacity-20"></i>
        </div>
    </div>

    <h2 id="koleksi" class="text-3xl font-bold mb-8 text-center">Koleksi <span class="text-red-600">Terbaru</span></h2>
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($furnitures as $item)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-shadow group">
            <div class="h-56 bg-gray-200 relative">
                @if($item->gambar)
                    <img src="{{ asset('storage/'.$item->gambar) }}" class="w-full h-full object-cover">
                @else
                    <div class="flex items-center justify-center h-full text-gray-400">No Image</div>
                @endif
                <div class="absolute top-4 left-4 bg-red-600 text-white text-xs px-3 py-1 rounded-full">{{ $item->kategori }}</div>
            </div>
            <div class="p-5">
                <h3 class="text-lg font-bold group-hover:text-red-600 transition">{{ $item->nama_barang }}</h3>
                <p class="text-gray-500 text-sm mt-1 mb-4 line-clamp-2">{{ $item->deskripsi }}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xl font-black text-gray-900">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                    <form action="{{ route('buy') }}" method="POST">
                        @csrf
                        <input type="hidden" name="furniture_id" value="{{ $item->id }}">
                        <input type="hidden" name="jumlah" value="1">
                        <button class="bg-gray-900 text-white p-3 rounded-xl hover:bg-red-600 transition">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection