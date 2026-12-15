<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | GPF-IPIMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-950 text-white text-2xl font-bold mb-4">
                GPF
            </div>

            <h1 class="text-2xl font-bold text-slate-900">
                GPF-IPIMS
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Integrated Police Information Management System
            </p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-8">

            <h2 class="text-xl font-semibold text-slate-800 mb-2">
                Officer Sign In
            </h2>

            <p class="text-sm text-slate-500 mb-6">
                Sign in using your authorized account.
            </p>

            @if ($errors->any())
                <div class="bg-red-50 text-red-700 p-3 rounded-lg text-sm mb-4">
                    Invalid login details. Please try again.
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900 focus:outline-none"
                        placeholder="officer@gpf.gov.gm"
                    >
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-900 focus:outline-none"
                        placeholder="Enter your password"
                    >
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1">
                        Remember me
                    </label>

                    <a href="{{ route('password.request') }}"
                       class="text-sm text-blue-900 hover:underline">
                        Forgot password?
                    </a>
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-950 text-white font-semibold py-3 rounded-lg hover:bg-blue-900 transition">
                    Sign In
                </button>
            </form>

        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            Authorized personnel only. All access is subject to monitoring.
        </p>

        <p class="text-center text-xs text-slate-400 mt-2">
            Gambia Police Force &copy; {{ date('Y') }}
        </p>

    </div>

</body>
</html>
