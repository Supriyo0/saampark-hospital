<!DOCTYPE html>
<html lang="en">
<head>
    {{--
      Saampark Hospital sign-in page.
      Copyright (c) 2026 Supriyo Naskar
      Part of Saampark Hospital
      Licensed under the MIT License.
    --}}
    <meta charset="utf-8">
    <title>Sign in · {{ $institute->name ?? 'Saampark Hospital' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/brand/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/brand/favicon-180.png') }}">
    <link href="{{ asset('assets/vendor/fontawesome-5.15/css/all.min.css') }}" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { margin: 0; height: 100%; }
        body { font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, Roboto, "Helvetica Neue", Arial, sans-serif; color: #1e293b; background: url("{{ asset('img/brand/saampark-hospital-bg.jpg') }}") center center / cover no-repeat fixed; }
        .ih-login { display: grid; grid-template-columns: 1.05fr 1fr; min-height: 100vh; background: rgba(15, 23, 42, 0.35); backdrop-filter: blur(2px); }
        .ih-side { background: linear-gradient(150deg, rgba(20,184,166,.84) 0%, rgba(15,118,110,.88) 55%, rgba(11,79,74,.92) 100%); color: #ccfbf1; padding: 56px 64px; display: flex; flex-direction: column; justify-content: space-between; position: relative; overflow: hidden; }
        .ih-side::after { content: ""; position: absolute; right: -120px; bottom: -120px; width: 420px; height: 420px; border-radius: 50%; background: rgba(255,255,255,.06); }
        .ih-brand-row { display: flex; align-items: center; gap: 14px; position: relative; z-index: 1; }
        .ih-brand-row img { height: 58px; width: 58px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,.35); box-shadow: 0 6px 16px rgba(4,47,46,.35); }
        .ih-brand-row span { font-size: 22px; font-weight: 700; color: #fff; letter-spacing: -.01em; }
        .ih-side h1 { color: #fff; font-size: 34px; line-height: 1.2; margin: 0 0 14px; font-weight: 700; max-width: 460px; }
        .ih-side p { font-size: 16px; line-height: 1.6; margin: 0; max-width: 440px; }
        .ih-side ul { list-style: none; padding: 0; margin: 28px 0 0; display: grid; gap: 12px; }
        .ih-side li { display: flex; align-items: center; gap: 12px; font-size: 15px; }
        .ih-side li i { width: 34px; height: 34px; border-radius: 10px; background: rgba(255,255,255,.14); color: #fff; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; }
        .ih-side small { color: rgba(204,251,241,.8); font-size: 13px; position: relative; z-index: 1; }
        .ih-main { display: flex; align-items: center; justify-content: center; padding: 32px 24px; }
        .ih-card { width: 100%; max-width: 440px; background: rgba(255, 255, 255, 0.94); backdrop-filter: blur(10px); padding: 30px 28px; border-radius: 16px; box-shadow: 0 20px 45px rgba(15, 23, 42, 0.28); }
        .ih-mobile-brand { display: none; align-items: center; gap: 10px; margin-bottom: 24px; }
        .ih-mobile-brand img { height: 44px; width: 44px; border-radius: 50%; object-fit: cover; }
        .ih-mobile-brand span { font-size: 20px; font-weight: 700; color: #0f766e; }
        .ih-card h2 { font-size: 26px; margin: 0 0 6px; color: #0B2B4A; font-weight: 700; }
        .ih-card .ih-sub { color: #64748b; margin: 0 0 22px; font-size: 15px; }
        .ih-field { margin-bottom: 16px; }
        .ih-field label { display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 7px; }
        .ih-input { position: relative; }
        .ih-input i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px; }
        .ih-input input { width: 100%; height: 46px; padding: 0 14px 0 42px; border: 1px solid #cbd5e1; border-radius: 10px; font-size: 15px; color: #0f172a; background: #fff; outline: none; transition: border-color .15s, box-shadow .15s; }
        .ih-input input:focus { border-color: #14b8a6; box-shadow: 0 0 0 3px rgba(20,184,166,.18); }
        .ih-btn { width: 100%; height: 46px; border: 0; border-radius: 10px; background: #0f766e; color: #fff; font-size: 16px; font-weight: 600; cursor: pointer; margin-top: 6px; transition: background .15s; }
        .ih-btn:hover, .ih-btn:focus { background: #115e59; }
        .ih-alert { border-radius: 10px; padding: 12px 14px; font-size: 14px; margin-bottom: 18px; display: flex; gap: 10px; align-items: flex-start; }
        .ih-alert.ok { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .ih-alert.err { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .ih-quick { margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
        .ih-quick-title { font-size: 13px; font-weight: 600; color: #475569; margin: 0 0 12px; display: flex; align-items: center; gap: 6px; }
        .ih-quick-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .ih-role-btn { display: flex; align-items: center; gap: 8px; width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; color: #1e293b; font-size: 13px; font-weight: 600; cursor: pointer; transition: all .15s; text-align: left; }
        .ih-role-btn i { width: 26px; height: 26px; border-radius: 7px; background: #f0fdfa; color: #0f766e; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; flex-shrink: 0; }
        .ih-role-btn:hover { border-color: #0f766e; background: #f0fdfa; color: #0f766e; transform: translateY(-1px); box-shadow: 0 2px 8px rgba(15,118,110,.12); }
        .ih-role-btn.ih-role-admin { grid-column: span 2; background: #f8fafc; border-color: #94a3b8; }
        .ih-foot { margin-top: 24px; color: #94a3b8; font-size: 13px; text-align: center; }
        .ih-foot a { color: #64748b; text-decoration: none; }
        @media (max-width: 900px) {
            .ih-login { grid-template-columns: 1fr; }
            .ih-side { display: none; }
            .ih-mobile-brand { display: flex; }
        }
        @media (max-width: 480px) {
            .ih-main { padding: 16px 14px; }
            .ih-card { padding: 22px 18px; border-radius: 14px; }
            .ih-quick-grid { grid-template-columns: 1fr; }
            .ih-role-btn.ih-role-admin { grid-column: span 1; }
        }
    </style>
</head>
<body>
<div class="ih-login">
    <aside class="ih-side">
        <div class="ih-brand-row">
            <img src="{{ asset('img/brand/saampark-logo.jpg') }}" alt="Saampark Hospital">
            <span>Saampark Hospital</span>
        </div>
        <div style="position:relative;z-index:1">
            <h1>Run your hospital from one place.</h1>
            <p>Patients, appointments, wards, pharmacy, laboratory and billing, with the front desk and the doctors on the same record.</p>
            <ul>
                <li><i class="fas fa-user-injured"></i> Patient records and medical history</li>
                <li><i class="fas fa-stethoscope"></i> OPD tokens, consultations and prescriptions</li>
                <li><i class="fas fa-file-invoice-dollar"></i> Billing, cash closing and doctor share</li>
            </ul>
        </div>
        <small>Saampark Hospital · India Healthcare Management</small>
    </aside>

    <main class="ih-main">
        <div class="ih-card">
            <div class="ih-mobile-brand">
                <img src="{{ asset('img/brand/saampark-logo.jpg') }}" alt="Saampark Hospital">
                <span>Saampark Hospital</span>
            </div>
            <h2>Sign in</h2>
            <p class="ih-sub">Welcome to {{ $institute->name ?? 'Saampark Hospital' }}. Sign in or use one-click role access below.</p>

            @if (Session::get('message'))
                <div class="ih-alert ok"><i class="fas fa-check-circle"></i><span>{{ Session::get('message') }}</span></div>
            @endif
            @if (isset($error))
                <div class="ih-alert err"><i class="fas fa-exclamation-circle"></i><span>{{ $error }}.</span></div>
            @endif

            <form action="{{ url('users/login') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="ih-field">
                    <label for="login">Username</label>
                    <div class="ih-input"><i class="fas fa-user"></i>
                        <input type="text" id="login" name="login" placeholder="Username" autocomplete="username" autofocus required>
                    </div>
                </div>
                <div class="ih-field">
                    <label for="password">Password</label>
                    <div class="ih-input"><i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password" required>
                    </div>
                </div>
                <button type="submit" class="ih-btn">Sign in</button>
            </form>

            <div class="ih-quick">
                <p class="ih-quick-title"><i class="fas fa-bolt"></i> One-Click Demo Login (No Password Required)</p>
                <form action="{{ url('users/quick-login') }}" method="post" class="ih-quick-grid">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <button type="submit" name="login" value="admin" class="ih-role-btn ih-role-admin">
                        <i class="fas fa-user-shield"></i><span>Login as Admin</span>
                    </button>
                    <button type="submit" name="login" value="doctor" class="ih-role-btn">
                        <i class="fas fa-user-md"></i><span>Doctor</span>
                    </button>
                    <button type="submit" name="login" value="nurse" class="ih-role-btn">
                        <i class="fas fa-user-nurse"></i><span>Nurse</span>
                    </button>
                    <button type="submit" name="login" value="reception" class="ih-role-btn">
                        <i class="fas fa-concierge-bell"></i><span>Receptionist</span>
                    </button>
                    <button type="submit" name="login" value="accounts" class="ih-role-btn">
                        <i class="fas fa-calculator"></i><span>Accountant</span>
                    </button>
                    <button type="submit" name="login" value="pharmacist" class="ih-role-btn">
                        <i class="fas fa-pills"></i><span>Pharmacist</span>
                    </button>
                    <button type="submit" name="login" value="lab" class="ih-role-btn">
                        <i class="fas fa-flask"></i><span>Laboratorist</span>
                    </button>
                </form>
            </div>

            <div class="ih-foot">&copy; {{ date('Y') }} {{ $institute->name ?? 'Saampark Hospital' }} · Saampark Technology &amp; Research Private Limited<br>Developed by Supriyo Naskar</div>
        </div>
    </main>
</div>
</body>
</html>
