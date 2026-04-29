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
        .modal-backdrop { 
            position: fixed; 
            inset: 0; 
            background: rgba(28,26,23,0.75); 
            z-index: 200; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            opacity: 0; 
            pointer-events: none; 
            transition: opacity 0.3s; 
            backdrop-filter: blur(4px); 
        }
        .modal-backdrop.open { 
            opacity: 1; 
            pointer-events: all; 
        }
        .modal-box { 
            background: var(--cream); 
            border: 1px solid var(--parchment); 
            padding: 3rem; 
            max-width: 450px; 
            width: 90%; 
            transform: translateY(15px); 
            transition: transform 0.3s; 
        }
        .modal-backdrop.open .modal-box { 
            transform: translateY(0); 
        }
        .modal-eyebrow { 
            font-size: 9.5px; 
            letter-spacing: 0.35em; 
            text-transform: uppercase; 
            color: var(--gold); 
            margin-bottom: 1rem; 
        }
        .modal-title { 
            font-family: var(--serif); 
            font-size: 1.8rem; 
            font-weight: 300; 
            color: var(--charcoal); 
            margin-bottom: 0.75rem; 
            line-height: 1.2; 
        }
        .modal-desc { 
            font-size: 13px; 
            color: var(--ash); 
            margin-bottom: 2rem; 
            line-height: 1.7; 
            letter-spacing: 0.03em; 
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
                        Halo, <?= esc((string) session()->get('nama_kreator')) ?>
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
    <div class="modal-backdrop" id="paymentModal">
        <div class="modal-box" style="max-width: 450px;">
            <div id="step1">
                <p class="modal-eyebrow">Metode Pembayaran</p>
                <h2 class="modal-title">Lengkapi Data</h2>
                <div class="field-group">
                    <div class="field-group">
                        <label class="field-label">Nama Lengkap</label>
                        <input type="text" id="payNama" class="field-input" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="field-group">
                        <label class="field-label">Nomor HP (WhatsApp)</label>
                        <input type="text" id="payPhone" class="field-input" placeholder="0812xxxx">
                    </div>
                </div>
                <div class="field-group">
                    <label class="field-label">Pilih E-Wallet</label>
                    <select id="payMethod" class="field-input">
                        <option value="gopay">GoPay</option>
                        <option value="ovo">OVO</option>
                        <option value="dana">DANA</option>
                    </select>
                </div>
                <div class="modal-actions">
                    <button class="btn btn-outline" onclick="closePayment()">Batal</button>
                    <button class="btn btn-gold" onclick="nextStep()">Selanjutnya</button>
                </div>
            </div>

            <div id="step2" style="display:none;">
                <p class="modal-eyebrow">Konfirmasi Keamanan</p>
                <h2 class="modal-title">Masukkan PIN</h2>
                <p class="modal-desc">Silakan masukkan PIN 4-digit Anda</p>
                <input type="password" id="payPin" class="field-input" style="text-align:center; font-size: 2rem; letter-spacing: 0.5em;" maxlength="4">
                <p id="pinError" style="color:var(--rouge); font-size:11px; display:none; margin-top:10px;">PIN salah, silakan coba lagi.</p>
                <div class="modal-actions" style="margin-top:2rem;">
                    <button class="btn btn-outline" onclick="backStep()">Kembali</button>
                    <button class="btn btn-gold" id="btnProsesBayar" onclick="prosesBayar()">Bayar Sekarang</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        let currentImageId = null;
        let currentTargetPage = ''; 

        function openPayment(id, pageType) {
            currentImageId = id;
            currentTargetPage = pageType;
            document.getElementById('paymentModal').classList.add('open');
        }

        function closePayment() {
            document.getElementById('paymentModal').classList.remove('open');
            resetSteps();
        }

        function nextStep() {
            if(!document.getElementById('payPhone').value) return alert('Isi No HP dulu!');
            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
        }

        function backStep() {
            document.getElementById('step1').style.display = 'block';
            document.getElementById('step2').style.display = 'none';
        }

        function resetSteps() {
            document.getElementById('step1').style.display = 'block';
            document.getElementById('step2').style.display = 'none';
            document.getElementById('payPin').value = '';
            document.getElementById('pinError').style.display = 'none';
        }

        async function prosesBayar() {
            const pin = document.getElementById('payPin').value;
            const btn = document.getElementById('btnProsesBayar');

            if (pin !== '1234') {
                document.getElementById('pinError').style.display = 'block';
                return;
            }

            // Ambil data pembeli
            const nama = document.getElementById('payNama').value;
            const phone = document.getElementById('payPhone').value;

            btn.innerText = 'Memproses...';
            btn.disabled = true;

            // Gunakan FormData karena kita berpindah ke POST
            const formData = new FormData();
            formData.append('nama', nama);
            formData.append('no_hp', phone);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            try {
                const response = await fetch('/images/buy/' + currentImageId, {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    alert('Pembayaran Berhasil! Silakan tunggu, karya sedang diunduh.');
                
                    const link = document.createElement('a');
                    link.href = '/uploads/' + data.filename;

                    const ekstensi = data.filename.split('.').pop();

                    const judulAman = data.title.replace(/[/\\?%*:|"<>]/g, '-');

                    link.download = judulAman + '.' + ekstensi;

                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    if (currentTargetPage === 'detail') {
                        window.location.reload(); 
                    } else {
                        window.location.href = '/images'; 
                    }
                }
            } catch (e) { 
                alert('Gagal memproses pembayaran. Periksa koneksi atau rute database Anda.');
                // KEMBALIKAN TOMBOL KE SEMULA (Mencegah Stuck)
                btn.innerText = 'Bayar Sekarang';
                btn.disabled = false;
            }
        }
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