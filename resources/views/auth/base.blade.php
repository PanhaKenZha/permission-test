<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CALTECH | Permission Staff</title>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <style>
        :root { --navy:#071b3d; --navy2:#061630; --blue:#08a9e6; --logo:#0876df; --ink:#111827; --muted:#687386; --field:#e4eaf2; --line:#d3dbe6; }
        * { box-sizing:border-box; }
        html, body { min-height:100%; margin:0; }
        body { background:var(--navy); color:var(--ink); font-family:Arial,Helvetica,sans-serif; }
        button, input { font:inherit; }
        button { cursor:pointer; }
        .screen { min-height:100vh; display:flex; justify-content:center; background:radial-gradient(circle at 50% 38%,#0b304f 0,var(--navy) 42%,var(--navy2) 100%); }
        .phone-frame { position:relative; display:flex; width:480px; min-height:100vh; align-items:center; justify-content:center; padding:42px 64px; }
        .content { position:relative; z-index:2; width:100%; max-width:350px; }
        .brand { margin-bottom:9px; text-align:center; color:#fff; }
        .brand img { display:block; width:225px; height:59px; margin:0 auto 12px; object-fit:contain; }
        .brand p { margin:0; font-size:16px; font-weight:500; }
        .card { width:100%; border:1px solid rgba(15,23,42,.08); border-radius:11px; background:#fff; box-shadow:0 16px 35px rgba(0,0,0,.28); }
        .chooser { padding:19px; }
        h1 { margin:0; font-size:20px; line-height:1.25; font-weight:600; }
        .subtitle { margin:3px 0 16px; color:var(--muted); font-size:11px; }
        .roles { display:grid; gap:10px; }
        .role { display:flex; width:100%; min-height:60px; align-items:center; padding:9px 11px; border:1.5px solid var(--line); border-radius:8px; background:#fff; color:var(--ink); text-align:left; transition:.15s ease; }
        .role:hover { border-color:#8edafa; transform:translateY(-1px); }
        .role.active { border-color:var(--blue); background:#f5fcff; }
        .role-icon { display:flex; width:34px; height:34px; flex:none; align-items:center; justify-content:center; margin-right:10px; border-radius:7px; background:#edf1f6; color:#7c8798; }
        .role.active .role-icon { background:#e1f6fe; color:var(--blue); }
        .role-icon svg { width:18px; height:18px; }
        .role-copy { min-width:0; flex:1; }
        .role-copy strong { display:block; font-size:12px; font-weight:600; }
        .role-copy small { display:block; margin-top:2px; color:#929cad; font-size:7px; letter-spacing:.8px; text-transform:uppercase; }
        .radio { width:14px; height:14px; flex:none; border:1.5px solid #7d8999; border-radius:50%; background:#fff; }
        .role.active .radio { border:4px solid var(--blue); }
        .primary { width:100%; border:0; border-radius:8px; background:var(--blue); color:#fff; box-shadow:0 6px 12px rgba(8,169,230,.25); font-size:10px; font-weight:600; transition:.15s ease; }
        .primary:hover { background:#029bd5; transform:translateY(-1px); }
        .continue { height:44px; margin-top:12px; }
        .secure-note { margin:16px 0 0; color:#8a94a3; font-size:7px; text-align:center; }
        .secure-note a, .forgot { color:var(--blue); text-decoration:none; }
        .signin { padding:20px; }
        .signin .subtitle { margin-bottom:18px; }
        .field { margin-bottom:15px; }
        .field label { display:block; margin:0 0 5px 2px; color:#4c5667; font-size:7px; font-weight:700; text-transform:uppercase; }
        .input-wrap { position:relative; }
        .input-wrap input { width:100%; height:49px; border:1px solid transparent; border-radius:12px; outline:0; background:var(--field); padding:0 42px 0 14px; color:var(--ink); font-size:12px; }
        .input-wrap input:focus { border-color:var(--blue); box-shadow:0 0 0 3px rgba(8,169,230,.13); }
        .input-icon { position:absolute; top:0; right:13px; display:flex; height:49px; align-items:center; border:0; background:transparent; color:#687386; font-size:16px; }
        .input-icon svg { width:17px; height:17px; }
        .remember { display:flex; align-items:center; margin:-2px 0 16px 2px; color:#687386; font-size:8px; }
        .remember input { width:14px; height:14px; margin:0 8px 0 0; accent-color:var(--blue); }
        .login-submit { height:47px; }
        .forgot { display:block; margin-top:19px; font-size:8px; text-align:center; }
        .error { margin:-7px 0 13px; border-radius:7px; background:#fff0f0; padding:8px 10px; color:#c53030; font-size:9px; }
        .back { position:fixed; top:10px; left:10px; z-index:10; display:none; width:32px; height:32px; align-items:center; justify-content:center; border:0; border-radius:50%; background:rgba(255,255,255,.22); color:#fff; }
        .back.show { display:flex; }
        .back svg { width:16px; height:16px; }
        .footer { margin-top:34px; color:rgba(164,190,221,.35); font-size:7px; line-height:1.55; text-align:center; }
        .footer .status { margin-bottom:13px; color:rgba(180,211,238,.48); letter-spacing:.6px; text-transform:uppercase; }
        .footer .dot { color:#26d17d; }
        .hidden-step { display:none; }
        @media (max-width:500px) { .phone-frame { width:100%; padding:36px 22px; } .content { max-width:340px; } }
        @media (max-height:650px) { .phone-frame { align-items:flex-start; padding-top:25px; padding-bottom:25px; } .footer { margin-top:22px; } }
    </style>
</head>
<body>
<main class="screen">
    <button id="backButton" class="back" type="button" aria-label="Back to account types">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <div class="phone-frame">
        <section class="content">
            <header class="brand">
                <img src="{{ asset('images/caltechlogo.png') }}" alt="Caltech Permission Staff">
                <p>Permission Staff Application</p>
            </header>

            <div id="roleStep" class="card chooser">
                <h1>Welcome Back</h1>
                <p class="subtitle">Select Login Type</p>
                <div class="roles" role="radiogroup" aria-label="Login type">
                    <button type="button" class="role active" data-label="Admin & Head" data-url="{{ route('login') }}" data-action="{{ route('login') }}">
                        <span class="role-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 15l-3.5 2 1-4-3-2.7 4.1-.3L12 6l1.4 4 4.1.3-3 2.7 1 4z"/></svg></span>
                        <span class="role-copy"><strong>Admin &amp; Head</strong><small>Full system access</small></span><span class="radio"></span>
                    </button>
                    <button type="button" class="role" data-label="Permit Officer" data-url="{{ route('login') }}" data-action="{{ route('login') }}">
                        <span class="role-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 12h6m-6 4h6M9 8h2m-5-4h9l3 3v13H6z"/></svg></span>
                        <span class="role-copy"><strong>Permit Officer</strong><small>Inspection &amp; approval</small></span><span class="radio"></span>
                    </button>
                    <button type="button" class="role" data-label="Staff User" data-url="{{ route('karyawan.login') }}" data-action="{{ route('karyawan.login') }}">
                        <span class="role-icon"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 20H8v-2a4 4 0 018 0v2zM12 12a4 4 0 100-8 4 4 0 000 8z"/></svg></span>
                        <span class="role-copy"><strong>Staff User</strong><small>General user access</small></span><span class="radio"></span>
                    </button>
                </div>
                <button id="continueButton" class="primary continue" type="button">Continue&nbsp; &rarr;</button>
                <p class="secure-note">Secure access for authorized personnel only. <a href="#">Support</a></p>
            </div>

            <div id="loginStep" class="card signin hidden-step">
                <h1>Sign in to Continue</h1>
                <p class="subtitle">Access your administrative dashboard</p>
                @if ($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif
                @if (session('error')) <div class="error">{{ session('error') }}</div> @endif
                <form id="loginForm" method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="field"><label for="email">Username / Email</label><div class="input-wrap"><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required><span class="input-icon">@</span></div></div>
                    <div class="field"><label for="password">Password</label><div class="input-wrap"><input id="password" type="password" name="password" placeholder="Password" autocomplete="current-password" required><button id="togglePassword" class="input-icon" type="button" aria-label="Show password"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M2.5 12s3.5-5 9.5-5 9.5 5 9.5 5-3.5 5-9.5 5-9.5-5-9.5-5z"/><circle cx="12" cy="12" r="2.5"/></svg></button></div></div>
                    <label class="remember"><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>Remember me for 30 days</label>
                    <button class="primary login-submit" type="submit">LOGIN</button>
                </form>
                @if (Route::has('password.request')) <a class="forgot" href="">Forgot Password?</a> @endif
            </div>

            <footer class="footer"><div class="status"><span class="dot">&#9679;</span>&nbsp; Secure connection established</div><div>By signing in, you agree to the Ledger Terms<br>of Governance and Data Privacy Protocols.</div></footer>
        </section>
    </div>
</main>
<script>
(function () {
    var roles = Array.prototype.slice.call(document.querySelectorAll('.role'));
    var selected = roles[0], roleStep = document.getElementById('roleStep'), loginStep = document.getElementById('loginStep');
    var back = document.getElementById('backButton'), form = document.getElementById('loginForm');
    function choose(role) { selected = role; roles.forEach(function (item) { item.classList.toggle('active', item === role); }); }
    function showLogin() {
        var target = new URL(selected.dataset.url, window.location.origin);
        if (target.pathname !== window.location.pathname) {
            window.location.assign(target.href);
            return;
        }
        form.action = selected.dataset.action;
        roleStep.classList.add('hidden-step');
        loginStep.classList.remove('hidden-step');
        back.classList.add('show');
        setTimeout(function(){ document.getElementById('email').focus(); }, 0);
    }
    roles.forEach(function (role) { role.addEventListener('click', function () { choose(role); }); });
    document.getElementById('continueButton').addEventListener('click', showLogin);
    back.addEventListener('click', function () { loginStep.classList.add('hidden-step'); roleStep.classList.remove('hidden-step'); back.classList.remove('show'); });
    document.getElementById('togglePassword').addEventListener('click', function () { var input = document.getElementById('password'); input.type = input.type === 'password' ? 'text' : 'password'; });
    @if (request()->is('karyawan/*')) choose(roles[2]); @endif
    @if ($errors->any() || session('error') || request()->is('karyawan/*')) showLogin(); @endif
}());
</script>
</body>
</html>

