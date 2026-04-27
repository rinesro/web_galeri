<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    .landing-hero {
        min-height: 75vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
    }

    .hero-eyebrow {
        font-size: 10px;
        letter-spacing: 0.4em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 1.2rem;
    }

    .hero-title {
        font-family: var(--serif);
        font-size: clamp(3.5rem, 8vw, 6.5rem);
        font-weight: 300;
        line-height: 1.08;
        color: var(--charcoal);
        margin-bottom: 1.5rem;
    }

    .hero-title em { 
        font-style: italic; 
        color: var(--gold); 
    }

    .hero-rule {
        width: 50px;
        height: 1px;
        background: var(--gold);
        margin: 0 auto 1.5rem;
    }

    .hero-sub {
        font-size: 15px;
        color: var(--ash);
        letter-spacing: 0.05em;
        max-width: 520px;
        margin: 0 auto 3.5rem;
        line-height: 1.8;
    }

    .access-portal {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap; /* Agar responsif di HP */
    }

    .portal-btn {
        min-width: 180px;
        justify-content: center;
        padding: 14px 26px; /* Dibuat sedikit lebih besar */
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="landing-hero">
    <p class="hero-eyebrow">Koleksi Digital</p>
    <h1 class="hero-title">Selamat Datang di<br><em>Lumière Gallery</em></h1>
    <div class="hero-rule"></div>
    <p class="hero-sub">Temukan keindahan dalam setiap piksel. Jelajahi koleksi kurasi seni digital terbaik atau kelola portofolio karya Anda sendiri dalam suasana galeri eksklusif.</p>

    <div class="access-portal">
        <a href="/images" class="btn btn-outline portal-btn">Masuk sebagai Guest</a>
        <a href="/login" class="btn btn-gold portal-btn">Masuk sebagai Kreator</a>
    </div>
</section>
<?= $this->endSection() ?>