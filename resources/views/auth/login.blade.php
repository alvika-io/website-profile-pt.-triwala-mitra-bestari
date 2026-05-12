<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Triwala Mitra Bestari</title>

    <!-- Google Fonts & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom Theme Colors -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#28a745', // Hijau
                        secondary: '#ffc107', // Kuning
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border-t-4 border-primary">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('assets/images/logo/logo triwala no bg.png') }}" alt="Logo" class="h-20">
        </div>

        <!-- Heading -->
        <h2 class="text-2xl font-semibold text-center text-primary mb-6">Silahkan Login Ke Akun Anda</h2>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700 font-medium mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-gray-700 font-medium mb-1">Password</label>
                <input id="password" name="password" type="password" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Captcha -->
            <div class="mb-4">
                <label for="captcha" class="block text-gray-700 font-medium mb-1">Masukkan kode di bawah</label>
                <div class="flex items-center mb-2">
                    <span class="mr-2">
                        <img src="{{ captcha_src() }}" alt="captcha" id="captchaImage" class="h-12">
                    </span>
                    <button type="button" onclick="document.getElementById('captchaImage').src='{{ captcha_src() }}'+Math.random()"
                        class="bg-secondary text-white px-2 py-1 rounded hover:bg-yellow-600 transition duration-200">Refresh</button>
                </div>
                <input id="captcha" name="captcha" type="text" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('captcha')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-4">
                <input id="remember_me" name="remember" type="checkbox"
                    class="text-primary border-gray-300 rounded focus:ring-primary">
                <label for="remember_me" class="ml-2 text-sm text-gray-600">Ingat saya</label>
            </div>

            <!-- Forgot Password -->
            <div class="flex items-center justify-between mb-4">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        class="text-sm text-secondary hover:underline">Lupa password?</a>
                @endif
            </div>

            <!-- Submit -->
            <div>
                <button type="submit"
                    class="w-full bg-primary text-white py-2 px-4 rounded-md hover:bg-green-600 transition duration-200">
                    Login
                </button>
            </div>
        </form>
    </div>
</body>
</html>
