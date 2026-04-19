@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center items-center px-4">
    <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl shadow-red-100 border border-gray-100 overflow-hidden">
        
        <div class="bg-red-600 p-8 text-center text-white">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-2xl mb-4 backdrop-blur-sm">
                <i class="fa-solid fa-user-lock text-3xl"></i>
            </div>
            <h2 class="text-2xl font-bold">Selamat Datang</h2>
            <p class="text-red-100 text-sm mt-1">Silakan masuk ke akun Anda</p>
        </div>

        <div class="p-8">
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-600 text-red-700 text-sm rounded-r-xl">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" required
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-600 focus:border-red-600 transition"
                            placeholder="nama@email.com">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" required
                            class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-600 focus:border-red-600 transition"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" 
                    class="w-full bg-red-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-red-200 hover:bg-red-700 active:scale-[0.98] transition-all transform">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <p class="text-gray-500 text-sm">
                    Belum punya akun? 
                    <a href="#" class="text-red-600 font-bold hover:underline">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>

    <a href="/" class="mt-6 text-gray-400 hover:text-red-600 transition text-sm font-medium">
        <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Beranda
    </a>
</div>
@endsection