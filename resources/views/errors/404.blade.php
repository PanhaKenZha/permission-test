<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found | Permission Staff</title>
    <link href="{{ asset('css/tailwind.css') }}" rel="stylesheet">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <style>
        *{box-sizing:border-box}html,body{margin:0;min-height:100%;font-family:Arial,Helvetica,sans-serif}body{background:#071b3d;color:#fff}
        .error-page{position:relative;display:flex;min-height:100vh;align-items:center;justify-content:center;overflow:hidden;padding:40px 24px;background:radial-gradient(circle at 50% 42%,#0c3456 0,#071b3d 47%,#05142e 100%)}
        .glow{position:absolute;width:500px;height:500px;border-radius:50%;background:rgba(14,165,233,.08);filter:blur(20px)}
        .error-card{position:relative;z-index:1;width:100%;max-width:720px;text-align:center}.brand-logo{width:210px;height:58px;object-fit:contain;margin-bottom:25px}
        .illustration{position:relative;height:185px;margin-bottom:5px}.number{font-size:165px;font-weight:800;line-height:1;color:rgba(14,165,233,.12);letter-spacing:-10px;user-select:none}.compass{position:absolute;top:45%;left:50%;display:flex;width:94px;height:94px;align-items:center;justify-content:center;border:7px solid #0ea5e9;border-radius:50%;background:#071b3d;box-shadow:0 0 0 10px rgba(14,165,233,.1),0 15px 35px rgba(0,0,0,.28);transform:translate(-50%,-50%) rotate(-12deg)}
        .compass:before{content:"";width:0;height:0;border-left:13px solid transparent;border-right:13px solid transparent;border-bottom:36px solid #fff;transform:translateY(-3px)}.compass:after{content:"";position:absolute;width:12px;height:12px;border-radius:50%;background:#0ea5e9}
        h1{margin:0;font-size:32px;font-weight:700}p{max-width:500px;margin:12px auto 28px;color:#9fb1c9;font-size:15px;line-height:1.7}.actions{display:flex;flex-wrap:wrap;justify-content:center;gap:12px}
        .action{display:inline-flex;height:46px;align-items:center;justify-content:center;gap:8px;border-radius:11px;padding:0 20px;font-size:13px;font-weight:600;text-decoration:none;transition:.18s}.primary{border:1px solid #0ea5e9;background:#0ea5e9;color:#fff;box-shadow:0 8px 18px rgba(14,165,233,.25)}.primary:hover{background:#0284c7;transform:translateY(-1px)}.secondary{border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.07);color:#dbeafe}.secondary:hover{border-color:#0ea5e9;color:#fff}
        .action svg{width:17px;height:17px}.footer-note{margin-top:42px;color:#627a99;font-size:10px;letter-spacing:.7px;text-transform:uppercase}
        @media(max-width:560px){.number{font-size:120px}.illustration{height:145px}.compass{width:76px;height:76px;border-width:6px}h1{font-size:26px}.brand-logo{width:185px}.actions{flex-direction:column}.action{width:100%}}
    </style>
</head>
<body>
<main class="error-page">
    <div class="glow"></div>
    <section class="error-card">
        <img class="brand-logo" src="{{ asset('images/click-logo.webp') }}" alt="ClickGroup Gaming">
        <div class="illustration"><div class="number">404</div><div class="compass" aria-hidden="true"></div></div>
        <h1>Looks like you're lost</h1>
        <p>The page you requested may have moved, been removed, or never existed. Let’s get you back to somewhere useful.</p>
        <div class="actions">
            @php
                $homeUrl = route('login');
                if (Auth::guard('karyawan')->check()) $homeUrl = route('employee.dashboard');
                elseif (Auth::check()) $homeUrl = route('dashboard');
            @endphp
            <a class="action primary" href="{{ $homeUrl }}"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 11l9-8 9 8M5 10v10h14V10M9 20v-6h6v6"/></svg>Back to Home</a>
            <button class="action secondary" type="button" onclick="history.back()"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7l-5 5 5 5M4 12h10a6 6 0 016 6"/></svg>Previous Page</button>
        </div>
        <div class="footer-note">Error 404 &middot; Permission Staff Application</div>
    </section>
</main>
</body>
</html>
