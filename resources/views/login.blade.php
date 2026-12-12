<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-gray-100">

    <div class="fixed inset-0 -z-10 bg-cover bg-center scale-105 blur-[6px]
             from-sky-300 via-cyan-400 to-teal-400"
         style="background-image: url('{{ asset('asset/img/bg.jpg') }}');">
    </div>

    <form action="{{ route('login.auth') }}" method="POST"
          class="w-full max-w-sm bg-red-500 p-6 rounded-xl shadow">
        @csrf

        <h1 class="text-2xl font-bold text-center mb-4 text-white">MASUK</h1>

        @if (session('error'))
            <div class="mb-4 p-3 text-sm text-red-700 bg-red-100 rounded">
                {{ session('error') }}
            </div>
        @endif

        <label class="block text-sm mb-1 text-white">Username</label>
        <input type="text" name="username" value="{{ old('username') }}" required
               class="w-full border rounded px-3 py-2 mb-4">

        <label class="block text-sm mb-1 text-white">Password</label>
        <input type="password" name="password" required
               class="w-full border rounded px-3 py-2 mb-4">

        <button type="submit"
                class="w-full bg-gray-900 text-white py-2 rounded hover:bg-black">
            Login
        </button>
    </form>
</body>
</html>