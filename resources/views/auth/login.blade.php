<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPF-IPIMS | Secure Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <div class="text-center mb-8">
            <div class="flex justify-center mb-5">
                <img
                    src="{{ asset('images/gpf-logo.webp') }}"
                    alt="Gambia Police Force Crest"
                    class="w-20 h-20 object-contain"
                >
            </div>

            <h1 class="text-2xl font-bold text-slate-800">
                GPF-IPIMS
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Gambia Police Force
            </p>

            <p class="text-sm text-slate-500">
                Integrated Police Information Management System
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">
                    Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:ring-blue-600"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 focus:border-blue-600 focus:ring-blue-600"
                >
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Remember me
                </label>

                <a href="{{ route('password.request') }}" class="text-blue-700 hover:underline">
                    Forgot password?
                </a>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-900 py-3 font-semibold text-white hover:bg-blue-800 transition"
            >
                Secure Login
            </button>
        </form>

        <div class="mt-8 border-t pt-5 text-center">
            <p class="text-xs text-slate-500">
                Restricted Access — Authorized Gambia Police Force Personnel Only
            </p>
        </div>

    </div>

</body>
</html>
