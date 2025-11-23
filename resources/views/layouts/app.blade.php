<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Librarium - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Favicon/logo --}}
    <link rel="icon" type="image/png" href="{{ asset('images/librarium.png') }}">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        :root {
            --bg-main: #FEF9E1;
            --bg-secondary: #E5D0AC;
            --primary: #A31D1D;
            --primary-dark: #6D2323;
        }

        body {
            background-color: var(--bg-main);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            font-size: 14px;
        }

        .btn-primary {
            background-color: var(--primary);
            border-radius: 999px;
            color: #fff;
            padding: 8px 20px;
            border: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .card {
            background-color: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 20px rgba(0,0,0,0.08);
            padding: 18px 18px 14px;
        }

        /* Versi khusus card untuk profil (sedikit lebih rapat di bawah) */
        .profile-card {
            background-color: #fff;
            border-radius: 18px;
            box-shadow: 0 12px 20px rgba(0,0,0,0.08);
            padding: 18px 18px 12px;
        }

        .navbar {
            background-color: var(--primary-dark);
            color: #FEF9E1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .navbar a {
            color: #FEF9E1;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        /* Link di dalam dropdown profile khusus di-override jadi hitam */
        .navbar #profile-menu a {
            color: #000 !important;
            text-decoration: none;
        }
        .navbar #profile-menu a:hover {
            text-decoration: none;
        }

        /* Hero dengan background image + overlay gradient smooth ke body */
        .hero {
            background-image:
                linear-gradient(
                    to bottom,
                    rgba(254,249,225,0.2) 0%,
                    rgba(254,249,225,0.9) 70%,
                    #FEF9E1 100%
                ),
                url('{{ asset('images/hero.png') }}');
            background-size: cover;
            background-position: top center;
            background-repeat: no-repeat;
        }

        .file-input-hidden {
            display: none;
        }

        /* Tombol "Pilih file" kotak jelas */
        .file-input-label {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 18px;
            border-radius: 10px;
            border: 1px solid var(--primary-dark);
            background-color: #fff;
            color: var(--primary-dark);
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
        }

        .file-input-label:hover {
            background-color: var(--primary-dark);
            color: #fff;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

<nav class="navbar px-6 md:px-10 py-3 flex justify-between items-center">
    <div class="flex items-center gap-2">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <img src="{{ asset('images/librarium.png') }}" alt="Librarium" class="w-8 h-8">
            <span class="font-semibold text-lg">Librarium</span>
        </a>
    </div>

    @auth
        <div class="flex items-center gap-4 text-sm">
            @if(auth()->user()->role === 'user')
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('books.index') }}">Cari Buku</a>
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <a href="{{ route('loans.user') }}">Riwayat</a>
            @else
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a href="{{ route('admin.books.index') }}">Kelola Buku</a>
                <a href="{{ route('admin.loans.index') }}">Kelola Peminjaman</a>
            @endif

            {{-- Profile dropdown --}}
            <div class="relative">
                <button id="profile-toggle" type="button"
                        class="w-8 h-8 rounded-full bg-[var(--bg-secondary)] flex items-center justify-center text-xs font-bold uppercase text-black">
                    {{ substr(auth()->user()->name,0,1) }}
                </button>
                <div id="profile-menu"
                     class="hidden absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg text-sm z-50 overflow-hidden">
                    <div class="px-3 py-2 border-b bg-gray-50">
                        <p class="font-semibold text-xs truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-gray-500 truncate">{{ auth()->user()->email }}</p>
                        <p class="text-[10px] text-gray-500 capitalize">Role: {{ auth()->user()->role }}</p>
                    </div>
                    <div class="py-1">
                        @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.profile') }}"
                               class="block px-3 py-1.5 hover:bg-gray-100 text-sm">
                                Profil
                            </a>
                        @else
                            <a href="{{ route('admin.profile') }}"
                               class="block px-3 py-1.5 hover:bg-gray-100 text-sm">
                                Profil Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-3 py-1.5 hover:bg-gray-100 text-sm text-red-600">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth
</nav>

<main class="flex-1">
    @yield('content')
</main>

<footer class="mt-8 py-6 text-center text-xs bg-[#6D2323] text-[#FEF9E1]">
    &copy; {{ date('Y') }} Librarium. All rights reserved.
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const profileToggle = document.getElementById('profile-toggle');
        const profileMenu = document.getElementById('profile-menu');

        if (profileToggle && profileMenu) {
            profileToggle.addEventListener('click', function () {
                profileMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function (e) {
                if (!profileToggle.contains(e.target) && !profileMenu.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });
        }
    });
</script>

@yield('modals')
</body>
</html>
