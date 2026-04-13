<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Perpustakaan</title>
</head>

<body style="margin:0; font-family:Arial; background:#f3f4f6;">

<!-- NAVBAR -->
<nav style="background:#1f2937; padding:15px; display:flex; justify-content:space-between; align-items:center;">

    <!-- KIRI -->
    <div>
        <a href="{{ route('dashboard') }}" style="color:white; margin-right:20px; text-decoration:none; font-weight:bold;">
            Dashboard
        </a>

        @auth
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('books.index') }}" style="color:white; text-decoration:none;">
                    Buku
                </a>
            @endif
        @endauth
    </div>

    <!-- KANAN -->
    <div style="display:flex; align-items:center; gap:10px;">

        @auth
            <!-- Nama User -->
            <span style="color:white;">
                👤 {{ auth()->user()->name }}
            </span>

            <!-- Role -->
            <span style="background:#4b5563; color:white; padding:3px 8px; border-radius:5px;">
                {{ auth()->user()->role }}
            </span>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button style="background:#ef4444; color:white; border:none; padding:6px 12px; cursor:pointer; border-radius:5px;">
                    Logout
                </button>
            </form>
        @endauth

    </div>

</nav>

<!-- CONTENT -->
<div style="padding:20px;">
    @yield('content')
</div>

</body>
</html>