<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CLICKGROUP GAMING | Permission Staff</title>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        .auth-shell { background: radial-gradient(circle at 50% 35%, #0c2b48 0%, #081b38 38%, #071936 100%); }
        .auth-card { box-shadow: 0 18px 45px rgba(0, 0, 0, .28); }
        .role-option { transition: border-color .18s ease, background-color .18s ease, transform .18s ease; }
        .role-option:hover { transform: translateY(-1px); }
    </style>
</head>
<body class="auth-shell min-h-screen text-gray-900">
    <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-10">
        <div class="pointer-events-none absolute inset-y-0 left-1/2 hidden w-96 -translate-x-1/2 border-l-2 border-r-2 border-cyan-500 opacity-90 lg:block"></div>

        <button id="backButton" type="button" aria-label="Go back"
                class="absolute left-4 top-4 z-20 hidden h-10 w-10 items-center justify-center rounded-full bg-white bg-opacity-20 text-white transition hover:bg-opacity-30">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <section class="relative z-10 w-full max-w-sm">
            <header class="mb-4 text-center text-white">
                <img src="{{ asset('demo8/assets/media/demos/demo8/click-logo.webp') }}"
                     alt="ClickGroup Gaming" class="mx-auto mb-3 h-16 w-64 object-contain">
                <p class="text-base font-medium">Permission Staff Application</p>
            </header>

            <div id="roleStep" class="auth-card rounded-lg bg-white p-5">
                <h1 class="text-xl font-semibold">Welcome Back</h1>
                <p class="mb-4 mt-1 text-xs text-gray-500">Select Login Type</p>

                <div class="space-y-3" role="radiogroup" aria-label="Login type">
                    <button type="button" class="role-option flex w-full items-center rounded-lg border-2 border-cyan-500 bg-cyan-50 p-3 text-left"
                            data-role="Admin & Head" data-subtitle="Full system access" data-action="{{ route('login') }}">
                        <span class="mr-3 flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-100 text-cyan-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15l-3.5 2 1-4-3-2.7 4.1-.3L12 6l1.4 4 4.1.3-3 2.7 1 4z" /></svg>
                        </span>
                        <span class="flex-1"><strong class="block text-sm">Admin &amp; Head</strong><small class="block uppercase tracking-widest text-gray-400">Full system access</small></span>
                        <span class="role-radio h-4 w-4 rounded-full border-2 border-cyan-500 bg-cyan-500 ring-2 ring-white"></span>
                    </button>

                    <button type="button" class="role-option flex w-full items-center rounded-lg border-2 border-gray-200 p-3 text-left"
                            data-role="Permit Officer" data-subtitle="Inspection & approval" data-action="{{ route('login') }}">
                        <span class="mr-3 flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6M9 8h2m-5-4h9l3 3v13H6z" /></svg>
                        </span>
                        <span class="flex-1"><strong class="block text-sm">Permit Officer</strong><small class="block uppercase tracking-widest text-gray-400">Inspection &amp; approval</small></span>
                        <span class="role-radio h-4 w-4 rounded-full border-2 border-gray-400"></span>
                    </button>

                    <button type="button" class="role-option flex w-full items-center rounded-lg border-2 border-gray-200 p-3 text-left"
                            data-role="Staff User" data-subtitle="General user access" data-action="{{ route('karyawan.login') }}">
                        <span class="mr-3 flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 20H8v-2a4 4 0 018 0v2zM12 12a4 4 0 100-8 4 4 0 000 8z" /></svg>
                        </span>
                        <span class="flex-1"><strong class="block text-sm">Staff User</strong><small class="block uppercase tracking-widest text-gray-400">General user access</small></span>
                        <span class="role-radio h-4 w-4 rounded-full border-2 border-gray-400"></span>
                    </button>
                </div>

                <button id="continueButton" type="button" class="mt-4 w-full rounded-lg bg-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-cyan-600">
                    Continue <span class="ml-1">→</span>
                </button>
                <p class="mt-5 text-center text-xs text-gray-400">Secure access for authorized personnel only. <a href="#" class="text-cyan-500">Support</a></p>
            </div>

            <div id="loginStep" class="auth-card hidden rounded-xl bg-white p-6">
                <h1 class="text-xl font-semibold">Sign in to Continue</h1>
                <p class="mt-1 text-xs text-gray-500">Access your administrative dashboard</p>
                <div class="mt-3 inline-flex rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-600" id="selectedRole">Admin &amp; Head</div>

                @if ($errors->any())
                    <div class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600">{{ $errors->first() }}</div>
                @endif
                @if (session('error'))
                    <div class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-600">{{ session('error') }}</div>
                @endif

                <form id="loginForm" method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="mb-1 block text-xs font-bold uppercase tracking-wide text-gray-600">Username / Email</label>
                        <div class="relative">
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                                   placeholder="Enter your email" class="w-full rounded-xl border-0 bg-gray-200 px-4 py-3 pr-11 text-sm outline-none ring-cyan-500 focus:ring-2">
                            <span class="absolute inset-y-0 right-4 flex items-center text-gray-500">@</span>
                        </div>
                    </div>
                    <div>
                        <label for="password" class="mb-1 block text-xs font-bold uppercase tracking-wide text-gray-600">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="••••••••" class="w-full rounded-xl border-0 bg-gray-200 px-4 py-3 pr-12 text-sm outline-none ring-cyan-500 focus:ring-2">
                            <button id="togglePassword" type="button" aria-label="Show password" class="absolute inset-y-0 right-3 flex items-center text-gray-500">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-5 9.5-5 9.5 5 9.5 5-3.5 5-9.5 5-9.5-5-9.5-5z" /><circle cx="12" cy="12" r="2.5" /></svg>
                            </button>
                        </div>
                    </div>
                    <label class="flex items-center text-xs text-gray-500">
                        <input type="checkbox" name="remember" class="mr-2 h-4 w-4 rounded border-gray-300 text-cyan-500" {{ old('remember') ? 'checked' : '' }}>
                        Remember me for 30 days
                    </label>
                    <button type="submit" class="w-full rounded-xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:bg-cyan-600">LOGIN</button>
                </form>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="mt-5 block text-center text-xs font-medium text-cyan-500 hover:text-cyan-600">Forgot Password?</a>
                @endif
            </div>

            <footer class="mt-8 text-center text-xs text-blue-300 text-opacity-50">
                <p><span class="text-green-400">●</span> Secure connection established</p>
                <p class="mx-auto mt-4 max-w-xs leading-relaxed">By signing in, you agree to the Ledger Terms of Governance and Data Privacy Protocols.</p>
            </footer>
        </section>
    </main>

    <script>
        (function () {
            const roleStep = document.getElementById('roleStep');
            const loginStep = document.getElementById('loginStep');
            const backButton = document.getElementById('backButton');
            const form = document.getElementById('loginForm');
            const roleLabel = document.getElementById('selectedRole');
            const options = Array.from(document.querySelectorAll('.role-option'));
            let selected = options[0];

            function selectRole(option) {
                selected = option;
                options.forEach(function (item) {
                    const active = item === option;
                    item.classList.toggle('border-cyan-500', active);
                    item.classList.toggle('bg-cyan-50', active);
                    item.classList.toggle('border-gray-200', !active);
                    const radio = item.querySelector('.role-radio');
                    radio.classList.toggle('border-cyan-500', active);
                    radio.classList.toggle('bg-cyan-500', active);
                    radio.classList.toggle('ring-2', active);
                    radio.classList.toggle('ring-white', active);
                    radio.classList.toggle('border-gray-400', !active);
                });
            }

            function showLogin() {
                roleLabel.textContent = selected.dataset.role;
                form.action = selected.dataset.action;
                roleStep.classList.add('hidden');
                loginStep.classList.remove('hidden');
                backButton.classList.remove('hidden');
                backButton.classList.add('flex');
                document.getElementById('email').focus();
            }

            options.forEach(function (option) { option.addEventListener('click', function () { selectRole(option); }); });
            document.getElementById('continueButton').addEventListener('click', showLogin);
            backButton.addEventListener('click', function () {
                loginStep.classList.add('hidden');
                roleStep.classList.remove('hidden');
                backButton.classList.add('hidden');
                backButton.classList.remove('flex');
            });
            document.getElementById('togglePassword').addEventListener('click', function () {
                const password = document.getElementById('password');
                password.type = password.type === 'password' ? 'text' : 'password';
            });

            @if ($errors->any() || session('error') || request()->is('karyawan/*'))
                @if (request()->is('karyawan/*'))
                    selectRole(options[2]);
                @endif
                showLogin();
            @endif
        }());
    </script>
</body>
</html>
