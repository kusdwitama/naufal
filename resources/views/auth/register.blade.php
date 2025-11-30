<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - SIPAB</title>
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

    <h2 class="text-2xl font-bold text-center text-blue-700 mb-4">Daftar Akun</h2>
    <p class="text-center text-gray-500 mb-6">Buat akun SIPAB</p>

    @if ($errors->any())
        <div class="bg-red-100 p-3 rounded mb-4 text-red-700">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="/register">
        @csrf

        <div class="mb-3">
            <label class="block">Nama Lengkap</label>
            <input type="text" name="name" required
                   class="w-full p-3 border rounded-lg">
        </div>

        <div class="mb-3">
            <label class="block">Email</label>
            <input type="email" name="email" required
                   class="w-full p-3 border rounded-lg">
        </div>

        <div class="mb-3">
            <label class="block">Password</label>
            <input type="password" name="password" required
                   class="w-full p-3 border rounded-lg">
        </div>

        <div class="mb-4">
            <label class="block">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full p-3 border rounded-lg">
        </div>

        <button class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
            Daftar
        </button>

        <p class="text-center mt-4 text-sm">
            Sudah punya akun?
            <a href="/login" class="text-blue-600 font-semibold">Login</a>
        </p>

    </form>

</div>

</body>
</html>
