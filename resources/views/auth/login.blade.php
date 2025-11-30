<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SIPAB</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter'; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-600 to-blue-800 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

    <!-- Back to Homepage -->
    <div class="mb-3">
        <a href="/" class="text-sm text-blue-600 hover:underline">
            ← Back to Homepage
        </a>
    </div>

    <h2 class="text-2xl font-bold text-center text-blue-700 mb-4">Login SIPAB</h2>
    <p class="text-center text-gray-500 mb-6">Masuk ke sistem peminjaman barang</p>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required
                   class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-200">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full p-3 border rounded-lg focus:ring focus:ring-blue-200">
        </div>

        <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
            Login
        </button>

        <p class="text-center mt-4 text-sm">
            Belum punya akun?
            <a href="/register" class="text-blue-600 font-semibold">Daftar</a>
        </p>
    </form>

</div>

</body>
</html>
