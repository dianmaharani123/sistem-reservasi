<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Reservasi Badminton') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    @php
        $navItems = [
            ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'fa-gauge', 'label' => 'Dashboard'],
            ['route' => 'lapangan.index', 'pattern' => 'lapangan.*', 'icon' => 'emoji-shuttle', 'label' => 'Lapangan'],
            ['route' => 'reservasi.index', 'pattern' => 'reservasi.*', 'icon' => 'fa-clipboard-list', 'label' => auth()->user()->role === 'admin' ? 'Semua Reservasi' : 'Reservasi Saya'],
        ];
    @endphp

    <!-- Sidebar Desktop -->
    <aside class="sidebar d-none d-lg-block">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="emoji">🏸</span> Reservasi Badminton
        </a>
        <nav class="nav flex-column">
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}">
                    @if($item['icon'] === 'emoji-shuttle')
                        <span class="emoji">🏸</span>
                    @else
                        <i class="fa-solid {{ $item['icon'] }}"></i>
                    @endif
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="sidebar-user">
            <i class="fa-solid fa-circle-user"></i> {{ auth()->user()->name }}
            @if(auth()->user()->role === 'admin')
                <span class="badge bg-warning text-dark ms-1">Admin</span>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-sm btn-light w-100">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Top Bar -->
    <div class="mobile-topbar d-lg-none">
        <button class="btn btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fa-solid fa-bars fa-lg"></i>
        </button>
        <span class="brand">🏸 Reservasi Badminton</span>
    </div>

    <!-- Mobile Offcanvas Menu -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <span class="sidebar-brand mb-0"><span class="emoji">🏸</span> Reservasi Badminton</span>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <nav class="nav flex-column">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}" class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}">
                        @if($item['icon'] === 'emoji-shuttle')
                            <span class="emoji">🏸</span>
                        @else
                            <i class="fa-solid {{ $item['icon'] }}"></i>
                        @endif
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="sidebar-user mt-auto">
                <i class="fa-solid fa-circle-user"></i> {{ auth()->user()->name }}
                @if(auth()->user()->role === 'admin')
                    <span class="badge bg-warning text-dark ms-1">Admin</span>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-light w-100">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <main class="main-content">
        <div class="container-fluid px-0">
            @if (session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')) });
                    });
                </script>
            @endif
            @if (session('error'))
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')) });
                    });
                </script>
            @endif

            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>