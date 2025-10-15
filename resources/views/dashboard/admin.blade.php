<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Selamat datang, {{ $user->nama }} ({{ $user->role }})</h2>
    <p>Ini adalah halaman khusus <strong>Admin</strong>.</p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>
