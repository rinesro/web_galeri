<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    .auth-wrapper { max-width: 450px; margin: 4rem auto; padding: 3rem; background: var(--warm-white); border: 1px solid var(--parchment); text-align: center; }
    .auth-title { font-family: var(--serif); font-size: 2.5rem; font-weight: 300; color: var(--charcoal); margin-bottom: 2rem; }
    .auth-footer { margin-top: 2rem; font-size: 13px; color: var(--ash); }
    .auth-footer a { color: var(--gold); text-decoration: none; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="auth-wrapper">
    <h1 class="auth-title">Daftar Kreator</h1>
    <form action="/auth/attemptRegister" method="post">
        <?= csrf_field() ?>
        <div class="field-group">
            <input type="text" class="field-input" name="nama_kreator" placeholder="Nama Lengkap" required>
        </div>
        <div class="field-group">
            <input type="text" class="field-input" name="username" placeholder="Username" required>
        </div>
        <div class="field-group">
            <input type="email" class="field-input" name="email" placeholder="Email" required>
        </div>
        <div class="field-group">
            <input type="text" class="field-input" name="nomor_hp" placeholder="Nomor HP" required>
        </div>
        <div class="field-group">
            <input type="password" class="field-input" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="btn-submit" style="width:100%">Daftar Sekarang</button>
    </form>
    <div class="auth-footer">
        Sudah punya akun? <a href="/login">Masuk di sini</a>
    </div>
</div>
<?= $this->endSection() ?>