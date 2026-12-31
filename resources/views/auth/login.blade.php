<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GPF-IPIMS | Secure Login</title>
    <link rel="icon" type="image/png" href="{{ asset('images/gpf-favicon.png') }}?v=5" sizes="64x64">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 antialiased">
    <main class="grid min-h-screen lg:grid-cols-[58%_42%]">
        <section class="relative hidden min-h-screen overflow-hidden lg:block">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_25%_20%,rgba(196,154,69,.28),transparent_30%),linear-gradient(135deg,#071827_0%,#10243a_48%,#0c1c8c_100%)]"></div>
            <div class="absolute inset-0 opacity-[0.08]" style="background-image: linear-gradient(rgba(255,255,255,.35) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.35) 1px, transparent 1px); background-size: 46px 46px;"></div>
            <div class="absolute -bottom-32 -left-24 h-[34rem] w-[34rem] rounded-full border-[80px] border-[#c49a45]/10"></div>
            <div class="absolute -right-28 top-24 h-80 w-80 rounded-full border-[55px] border-white/5"></div>

            <div class="relative flex min-h-screen flex-col justify-between p-12 xl:p-16">
                <div class="flex items-center gap-3 text-white">
                    <img src="{{ asset('images/gpf-logo.webp') }}" alt="Gambia Police Force crest"
                         class="h-12 w-12 rounded-full bg-white object-contain p-1">
                    <div>
                        <p class="text-sm font-bold tracking-[0.18em]">GPF-IPIMS</p>
                        <p class="text-xs text-slate-300">Police Information Management</p>
                    </div>
                </div>

                <div class="max-w-xl">
                    <p class="mb-5 text-xs font-semibold uppercase tracking-[0.35em] text-[#e0bd72]">
                        Secure institutional access
                    </p>
                    <h2 class="text-5xl font-bold leading-tight text-white xl:text-6xl">
                        Gambia Police Force
                        <span class="block text-[#e0bd72]">Integrated Police Information Management System</span>
                    </h2>
                    <p class="mt-7 max-w-lg text-base leading-7 text-slate-300">
                        A secure platform for authorized police personnel to manage operational,
                        administrative, and public service information.
                    </p>
                </div>

                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    Authorized personnel access only
                </div>
            </div>
        </section>

        <section class="flex min-h-screen items-center justify-center bg-[#0c1c8c] px-5 py-10 sm:px-10 lg:px-12">
            <div class="w-full max-w-md">
                <div class="mb-10 flex items-center justify-between text-xs font-semibold uppercase tracking-[0.16em] text-white/80">
                    <span>English</span>
                    <span>GPF-IPIMS</span>
                </div>

                <div class="mb-9 flex items-center gap-5">
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-full border border-white/40 bg-white/10">
                        <img src="{{ asset('images/gpf-logo.webp') }}" alt="Gambia Police Force crest"
                             class="h-16 w-16 rounded-full bg-white object-contain p-1">
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold leading-tight text-white sm:text-[1.7rem]">
                            Gambia Police Force
                        </h1>
                        <p class="mt-1 text-sm leading-6 text-white/75">
                            Integrated Police Information Management System
                        </p>
                    </div>
                </div>

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('status'))
                    <div role="status" class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="sr-only">Official email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Official email address"
                            class="h-14 w-full rounded-full border-0 bg-white px-6 text-sm text-slate-800 shadow-sm outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-white/30"
                        >
                    </div>

                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Password"
                                class="h-14 w-full rounded-full border-0 bg-white px-6 pr-14 text-sm text-slate-800 shadow-sm outline-none placeholder:text-slate-400 focus:ring-4 focus:ring-white/30"
                            >
                            <button type="button" onclick="togglePassword(this)"
                                    aria-label="Show password" aria-controls="password"
                                    class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500 hover:text-[#0c1c8c]">
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" class="h-5 w-5">
                                    <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
                                    <circle cx="12" cy="12" r="2.5"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 px-2 text-xs text-white/80">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="remember"
                                   class="h-4 w-4 rounded border-white/40 bg-white/10 text-[#0c1c8c] focus:ring-white">
                            Remember me
                        </label>
                        <a href="{{ route('password.request') }}" class="hover:text-white hover:underline">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit"
                            class="h-14 w-full rounded-full bg-white font-semibold text-[#0c1c8c] shadow-md transition hover:bg-slate-100 hover:shadow-lg">
                        Login
                    </button>
                </form>

                <div class="mt-7">
                    <a href="{{ route('criminal-records.public.apply') }}"
                       class="flex h-14 w-full items-center justify-center rounded-full bg-white font-semibold text-[#0c1c8c] shadow-md transition hover:bg-slate-100 hover:shadow-lg">
                        Public Access
                    </a>
                </div>

                <div class="mt-8 text-center text-xs text-white/70">
                    <p>Authorized Gambia Police Force personnel only</p>
                    <p class="mt-2 text-white/50">GPF-IPIMS &copy; {{ date('Y') }}</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        function togglePassword(button) {
            const password = document.getElementById('password');
            const showPassword = password.type === 'password';
            password.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        }
    </script>
</body>
</html>
