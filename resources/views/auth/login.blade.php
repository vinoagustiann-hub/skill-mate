<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SkillMate</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: stretch;
            background: #fff;
            color: #172326;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        /* Brand Panel */
        .brand-panel {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100vh;
            padding: clamp(32px, 6vw, 80px);
            background: #f2f5f5;
        }

        .brand-panel .brand-name {
            color: #006f66;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .brand-panel .brand-name::before {
            content: "✦";
            display: inline-grid;
            width: 28px;
            height: 28px;
            margin-right: 8px;
            place-items: center;
            border-radius: 8px;
            background: #006f66;
            color: #fff;
            font-size: 14px;
        }

        .brand-panel .brand-copy {
            max-width: 500px;
            margin: auto 0;
            color: #6d7c80;
            font-size: 15px;
            line-height: 1.7;
        }

        .brand-panel h1 {
            margin: 18px 0 16px;
            color: #172326;
            font-size: clamp(38px, 3.4vw, 54px);
            line-height: 1.05;
            letter-spacing: -.06em;
        }

        .brand-panel h1 span {
            color: #006f66;
        }

        .brand-panel .eyebrow {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 999px;
            background: #e1eeee;
            color: #006f66;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .brand-panel .journey {
            margin-top: 28px;
            padding: 22px;
            border: 1px solid #e0e9e8;
            border-radius: 12px;
            background: rgba(255, 255, 255, .88);
            color: #006f66;
            font-size: 13px;
            font-weight: 700;
        }

        .brand-panel .note {
            margin: 0;
            color: #7d8a8c;
            font-size: 11px;
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 620px;
            padding: 42px 36px;
            border-radius: 0;
            box-shadow: none;
            align-self: center;
            justify-self: center;
        }

        .logo {
            margin-bottom: 30px;
            text-align: left;
        }

        .logo h1 {
            margin-bottom: 8px;
            color: #172326;
            font-size: 32px;
            letter-spacing: -.04em;
        }

        .logo p {
            color: #6d7c80;
            font-size: 15px;
            line-height: 1.6;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #435457;
            font-size: 14px;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dce5e4;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
        }

        input:focus {
            border-color: #006f66;
            box-shadow: 0 0 0 3px rgba(0, 111, 102, .1);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: -3px 0 20px;
            color: #718083;
            font-size: 13px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .remember input {
            width: 12px;
            height: 12px;
            padding: 0;
            accent-color: #006f66;
        }

        .forgot {
            color: #006f66;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        /* Button */
        button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 8px;
            background: #006f66;
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        button:hover {
            background: #005b54;
        }

        /* Error Message */
        .error {
            margin-top: 6px;
            color: #dc3545;
            font-size: 13px;
        }

        /* Account Notice */
        .account-notice {
            display: flex;
            gap: 9px;
            margin-top: 18px;
            padding: 13px 14px;
            border-radius: 7px;
            background: #f1f4f4;
            color: #748184;
            font-size: 12px;
            line-height: 1.55;
        }

        .account-notice strong {
            display: block;
            margin-bottom: 2px;
            color: #435457;
            font-size: 12px;
        }

        .notice-icon {
            display: grid;
            flex: 0 0 16px;
            width: 16px;
            height: 16px;
            place-items: center;
            border: 1px solid #006f66;
            border-radius: 50%;
            color: #006f66;
            font-size: 9px;
            font-weight: 800;
        }

        /* Footer */
        .footer {
            margin-top: 25px;
            color: #888;
            font-size: 12px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 800px) {
            body {
                display: block;
            }

            .brand-panel {
                min-height: 280px;
                padding: 30px 24px;
            }

            .brand-panel h1 {
                font-size: 32px;
            }

            .login-container {
                margin: 0 auto;
                padding: 42px 24px 54px;
            }
        }
    </style>
</head>

<body>

    <section class="brand-panel">
        <div class="brand-name">SkillMate</div>

        <div class="brand-copy">
            <span class="eyebrow">Ruang belajar kolaboratif</span>

            <h1>
                Belajar Bersama,<br>
                <span>Berkembang Bersama.</span>
            </h1>

            <p>
                Platform kolaborasi belajar dan berbagi keahlian. Akses materi terkurasi, diskusikan topik akademik terkini, dan bangun kompetensi bersama rekan-rekan.
            </p>

            <div class="journey">
                ● Lingkaran Peer Mentoring &nbsp; · &nbsp; Eksplorasi &nbsp; · &nbsp;
                <strong>Diskusi &amp; Studi</strong> &nbsp; · &nbsp; Kompetensi
            </div>
        </div>

        <p class="note">
            ♧ Akun didaftarkan dan dikelola langsung secara terpercaya oleh Administrator.
        </p>
    </section>

    <div class="login-container">

        <div class="logo">
            <h1>SkillMate</h1>
            <p>Belajar dan Berbagi Keahlian Bersama</p>
        </div>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@student.kampus.ac.id"
                    required
                >

                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                >

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-options">
                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>

                <a class="forgot" href="#">Lupa kata sandi?</a>
            </div>

            <button type="submit">Masuk Sekarang&nbsp; →</button>
        </form>

        <div class="account-notice">
            <span class="notice-icon">i</span>

            <span>
                <strong>Belum memiliki akses akun?</strong>
                Akun dikelola oleh Admin masing-masing. Hubungi Admin Pengelola jika Anda belum menerima kredensial akun.
            </span>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} SkillMate. All rights reserved.
        </div>

    </div>

</body>
</html>

