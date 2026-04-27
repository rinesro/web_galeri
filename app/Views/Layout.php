<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Galeri Seni') ?> — Lumière Gallery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #faf7f2;
            --warm-white: #f5f0e8;
            --parchment: #e8e0d4;
            --gold: #b89a5a;
            --gold-light: #d4b97a;
            --gold-dark: #8a7040;
            --charcoal: #1c1a17;
            --ink: #2e2b26;
            --ash: #6b6560;
            --mist: #a09890;
            --sage: #7a8575;
            --rouge: #9c4a3c;
            --serif: 'Cormorant Garamond', Georgia, serif;
            --sans: 'Jost', system-ui, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            background: var(--cream);
            color: var(--charcoal);
            font-family: var(--sans);
            font-weight: 300;
            min-height: 100vh;
        }

        /* HEADER */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(250, 247, 242, 0.97);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--parchment);
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 3rem;
            height: 76px;
            max-width: 1500px;
            margin: 0 auto;
        }

        .nav-group { display: flex; align-items: center; gap: 2.5rem; min-width: 220px; }
        .nav-right-group { justify-content: flex-end; }

        .nav-link {
            font-size: 11px;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--ash);
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 400;
        }
        .nav-link:hover { color: var(--charcoal); }

        .site-logo {
            text-align: center;
            text-decoration: none;
        }

        .logo-mark {
            font-family: var(--serif);
            font-size: 1.75rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--charcoal);
            line-height: 1;
            display: block;
        }

        .logo-sub {
            font-size: 9.5px;
            letter-spacing: 0.38em;
            text-transform: uppercase;
            color: var(--gold);
            font-weight: 400;
            margin-top: 4px;
            display: block;
        }

        .header-gold-line {
            height: 1px;
            background: linear-gradient(to right, transparent 0%, var(--gold) 30%, var(--gold-light) 50%, var(--gold) 70%, transparent 100%);
        }

        /* BTN */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: var(--sans);
            font-size: 10.5px;
            font-weight: 400;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.25s;
        }

        .btn-gold {
            background: var(--charcoal);
            color: var(--cream);
            padding: 11px 26px;
        }
        .btn-gold:hover { background: var(--gold-dark); }

        .btn-outline {
            background: transparent;
            color: var(--ash);
            padding: 10px 22px;
            border: 1px solid var(--parchment);
        }
        .btn-outline:hover { border-color: var(--charcoal); color: var(--charcoal); }

        .btn-rouge {
            background: transparent;
            color: var(--mist);
            padding: 10px 22px;
            border: 1px solid var(--parchment);
            font-size: 10px;
        }
        .btn-rouge:hover { color: var(--rouge); border-color: var(--rouge); }

        .btn-submit {
            background: var(--charcoal);
            color: var(--cream);
            padding: 13px 36px;
            font-size: 11px;
            letter-spacing: 0.22em;
            cursor: pointer;
            border: none;
            font-family: var(--sans);
            transition: background 0.25s;
        }
        .btn-submit:hover { background: var(--gold-dark); }

        /* MAIN */
        main {
            max-width: 1500px;
            margin: 0 auto;
            padding: 4rem 3rem 7rem;
        }

        /* FLASH */
        .flash {
            max-width: 600px;
            margin: 0 auto 2rem;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            border-left: 2px solid;
            letter-spacing: 0.03em;
            animation: fadeUp 0.35s ease;
        }
        @keyframes fadeUp {
            from { opacity:0; transform:translateY(-6px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .flash-success { background:#f4f8f5; border-color:var(--sage); color:#3a5940; }
        .flash-error   { background:#fdf3f2; border-color:var(--rouge); color:var(--rouge); }

        /* FORM FIELDS */
        .field-group { margin-bottom: 1.75rem; }
        .field-label {
            display: block;
            font-size: 10px;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--ash);
            margin-bottom: 9px;
        }
        .field-input {
            width: 100%;
            background: #fff;
            border: 1px solid var(--parchment);
            color: var(--charcoal);
            font-family: var(--sans);
            font-size: 14px;
            font-weight: 300;
            padding: 13px 16px;
            outline: none;
            transition: border-color 0.25s;
            line-height: 1.6;
        }
        .field-input:focus { border-color: var(--gold); }
        textarea.field-input { resize: vertical; min-height: 110px; }
        .field-error { font-size: 12px; color: var(--rouge); margin-top: 6px; letter-spacing: 0.04em; }

        /* FOOTER */
        footer {
            background: var(--charcoal);
            color: var(--mist);
            text-align: center;
            padding: 3.5rem 2rem;
        }
        .footer-logo {
            font-family: var(--serif);
            font-size: 1.6rem;
            font-weight: 300;
            letter-spacing: 0.28em;
            text-transform: uppercase;
            color: var(--gold-light);
            margin-bottom: 1.2rem;
        }
        footer p { font-size: 10.5px; letter-spacing: 0.18em; opacity: 0.7; }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .header-inner { padding: 0 1.5rem; }
            .nav-group { display: none; }
            main { padding: 2.5rem 1.5rem 5rem; }
        }
    </style>
    <?= $this->renderSection('head') ?>
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <nav class="nav-group">
            <?php 
                $isLuarGaleri = url_is('/') || url_is('login') || url_is('register'); 
            ?>
            <?php if(url_is('images') && !session()->get('is_kreator')) : ?>
                <a href="/" class="nav-link">Keluar Galeri</a>
            <?php else: ?>
                <?php if (session()->get('is_kreator') || !$isLuarGaleri): ?>
                    <a href="/images" class="nav-link <?= url_is('images') ? 'active' : '' ?>">Utama</a>
                <?php endif; ?>
                <?php if (url_is('login')): ?>
                    <a href="/" class="nav-link <?= url_is('images') ? 'active' : '' ?>">Kembali</a>
                <?php endif; ?>
                <?php if (url_is('register')): ?>
                    <a href="/login" class="nav-link <?= url_is('images') ? 'active' : '' ?>">Kembali</a>
                <?php endif; ?>
                <?php if (session()->get('is_kreator')): ?>
                    <a href="/images/myGallery" class="nav-link <?= url_is('images/myGallery') ? 'active' : '' ?>">Galeriku</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>

        <a href="/" class="site-logo">
            <span class="logo-mark">Lumière</span>
            <span class="logo-sub">Galeri Seni Digital</span>
        </a>

        <div class="nav-group nav-right-group">
            <?php if (session()->get('is_kreator')): ?>
                <span style="font-size: 11px; letter-spacing: 0.1em; color: var(--gold); margin-right: 15px;">
                    Halo, <?= esc(session()->get('nama_kreator')) ?>
                </span>
                <?php if (!empty($images)): ?>
                    <a href="/images/create" class="btn btn-gold">Upload</a>
                <?php endif; ?>
                <a href="/auth/logout" class="btn btn-outline" style="margin-left: 10px;">Logout</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="header-gold-line"></div>
</header>

<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash flash-success">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.2"/><polyline points="4,7 6.5,9.5 10,5" stroke="currentColor" stroke-width="1.2" fill="none" stroke-linecap="round"/></svg>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash flash-error">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none"><circle cx="7" cy="7" r="6" stroke="currentColor" stroke-width="1.2"/><line x1="7" y1="4" x2="7" y2="8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><circle cx="7" cy="10" r="0.6" fill="currentColor"/></svg>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('content') ?>
</main>

<footer>
    <div class="footer-logo">Lumière</div>
    <p>&copy; <?= date('Y') ?> &ensp;·&ensp; Galeri Seni Digital &ensp;·&ensp; CodeIgniter 4</p>
</footer>

<script>
// ── SESSION: berakhir otomatis saat tab/browser ditutup ──
// sessionStorage otomatis terhapus browser saat semua tab ditutup.
// Saat dibuka kembali tanpa penanda → paksa logout.
(function() {
    const KEY = 'lumiere_active';

    <?php if (session()->get('is_kreator')): ?>
        <?php if (session()->getFlashdata('set_session_storage')): ?>
            // Baru saja login → pasang penanda
            sessionStorage.setItem(KEY, '1');
        <?php elseif (!isset($_COOKIE['lumiere_tab'])): ?>
            // Tidak ada penanda (browser baru dibuka) → logout
            if (!sessionStorage.getItem(KEY)) {
                window.location.href = '/auth/logout';
                return;
            }
        <?php endif; ?>
        sessionStorage.setItem(KEY, '1');
    <?php else: ?>
        sessionStorage.removeItem(KEY);
    <?php endif; ?>
})();
</script>

</body>
</html>