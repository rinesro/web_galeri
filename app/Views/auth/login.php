<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    .auth-wrapper {
        max-width: 400px;
        margin: 4rem auto;
        padding: 3rem;
        background: var(--warm-white);
        border: 1px solid var(--parchment);
        text-align: center;
    }
    .auth-title { font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--charcoal); margin-bottom: 2rem; }
    .auth-footer { margin-top: 2rem; font-size: 13px; color: var(--ash); }
    .auth-footer a { color: var(--gold); text-decoration: none; }
    .auth-footer a:hover { text-decoration: underline; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <h1 class="auth-title">Akses Kreator</h1>
    <form action="/auth/attemptLogin" method="post">
        <?= csrf_field() ?>
        <div class="field-group">
            <input type="text" class="field-input" name="username" placeholder="Username" required>
        </div>
        <div class="field-group">
            <input type="password" class="field-input" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="btn-submit" style="width:100%">Masuk ke Galeri</button>
    </form>
    <div class="auth-footer">
        Belum terdaftar? <a href="/register">Buat Akun Kreator</a>
    </div>
</div>
<?= $this->endSection() ?>