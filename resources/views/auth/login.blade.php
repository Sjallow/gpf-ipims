<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPF-IPIMS | Secure Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-5 shadow-xl sm:p-8">

        <!-- GPF Branding -->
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

            <p class="text-sm text-slate-600 mt-2">
                Gambia Police Force
            </p>

            <p class="text-sm text-slate-500">
                Integrated Police Information Management System
            </p>

            <div class="w-16 h-1 bg-blue-900 mx-auto mt-5 rounded-full"></div>
        </div>

        <!-- Login Errors -->
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                    Official Email Address
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Enter your official email"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 outline-none focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                    Password
                </label>

                <div class="relative">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 pr-16 outline-none focus:border-blue-900 focus:ring-2 focus:ring-blue-100"
                    >

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-blue-900 hover:text-blue-700"
                    >
                        Show
                    </button>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 text-sm">

                <label class="flex items-center gap-2 text-slate-600">
                    <input
                        type="checkbox"
                        name="remember"
                        class="rounded border-slate-300 text-blue-900 focus:ring-blue-900"
                    >
                    Remember me
                </label>

                <a href="{{ route('password.request') }}"
                   class="text-blue-800 hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Secure Login Button -->
            <button
                type="submit"
                class="w-full rounded-lg bg-blue-950 py-3.5 font-semibold text-white shadow-md hover:bg-blue-900 transition duration-200"
            >
                Secure Login
            </button>

        </form>

        <!-- Footer -->
        <div class="mt-8 border-t border-slate-200 pt-5 text-center">

            <p class="text-xs font-medium text-slate-600">
                Restricted Access
            </p>

            <p class="text-xs text-slate-500 mt-1">
                Authorized Gambia Police Force Personnel Only
            </p>

            <p class="text-xs text-slate-400 mt-3">
                GPF-IPIMS &copy; {{ date('Y') }}
            </p>

        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = event.currentTarget;

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Hide';
            } else {
                password.type = 'password';
                button.textContent = 'Show';
            }
        }
    </script>

</body>
</html>

