<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Furniture Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white border-b-4 border-red-600 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-red-600 tracking-tighter">MEBEL<span class="text-gray-900">ID</span></span>
                </div>
                <div class="hidden md:flex space-x-8 font-medium">
                    <a href="/" class="hover:text-red-600 transition">Beranda</a>
                    @auth
                        @if(auth()->user()->role == 'admin')
                            <a href="/admin/dashboard" class="text-red-600 font-bold">Admin Panel</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-red-600">Keluar</button>
                        </form>
                    @else
                        <a href="/login" class="bg-red-600 text-white px-5 py-2 rounded-full hover:bg-red-700 transition">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        @yield('content')
    </main>
</body>
</html>