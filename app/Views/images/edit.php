<?= $this->extend('layout') ?>
<?php
/**
 * @var \CodeIgniter\Validation\Validation $validation
 * @var array $image
 */
?>

<?= $this->section('head') ?>
<style>
    .edit-layout {
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 4rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* LEFT: Current + New Preview */
    .edit-visual-side {
        position: sticky;
        top: 110px;
        align-self: start;
    }

    .visual-label {
        font-size: 9.5px;
        letter-spacing: 0.32em;
        text-transform: uppercase;
        color: var(--mist);
        margin-bottom: 10px;
    }

    .current-frame {
        background: var(--warm-white);
        border: 1px solid var(--parchment);
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .current-frame img {
        width: 100%;
        display: block;
        max-height: 320px;
        object-fit: contain;
    }

    .current-caption {
        border: 1px solid var(--parchment);
        border-top: none;
        background: #fff;
        padding: 10px 14px;
        font-size: 11px;
        color: var(--ash);
        letter-spacing: 0.06em;
        display: flex;
        justify-content: space-between;
    }

    .new-preview-wrap { display: none; margin-top: 1.5rem; }

    .new-preview-badge {
        font-size: 9.5px;
        letter-spacing: 0.25em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .new-preview-badge::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 4px;
        background: var(--gold);
        border-radius: 50%;
    }

    .new-frame {
        background: var(--warm-white);
        border: 1px solid var(--gold);
        padding: 1rem;
    }

    .new-frame img {
        width: 100%;
        display: block;
        max-height: 260px;
        object-fit: contain;
    }

    /* RIGHT: Form */
    .form-page-header {
        margin-bottom: 3rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--parchment);
    }

    .form-eyebrow {
        font-size: 9.5px;
        letter-spacing: 0.38em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .form-title {
        font-family: var(--serif);
        font-size: 2.5rem;
        font-weight: 300;
        line-height: 1.1;
        color: var(--charcoal);
    }

    .form-title em { font-style: italic; }

    .section-divider {
        width: 100%;
        height: 1px;
        background: var(--parchment);
        margin: 2rem 0;
        position: relative;
    }

    .section-divider span {
        position: absolute;
        left: 0;
        top: -9px;
        background: var(--cream);
        padding-right: 12px;
        font-size: 9.5px;
        letter-spacing: 0.28em;
        text-transform: uppercase;
        color: var(--mist);
    }

    .drop-zone {
        border: 1px dashed var(--parchment);
        background: var(--warm-white);
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        position: relative;
        transition: border-color 0.25s, background 0.25s;
    }
    .drop-zone:hover, .drop-zone.drag-over {
        border-color: var(--gold);
        background: #fdf9f4;
    }
    .drop-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%; height: 100%;
    }

    .drop-icon {
        width: 36px;
        height: 36px;
        border: 1px solid var(--parchment);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
    }

    .drop-text { font-size: 12px; color: var(--ash); line-height: 1.8; letter-spacing: 0.06em; }
    .drop-text small { color: var(--mist); font-size: 10.5px; }

    /* Mengatur jarak dan layout bungkus tombol */
    .form-footer-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center; /* Beralih dari space-between menjadi center */
        gap: 12px; /* Jarak dibuat sama rata 12px */
        padding-top: 2rem;
        margin-top: 2rem;
        border-top: 1px solid var(--parchment);
    }

    .footer-actions-left {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center; /* Pastikan grup tombol kiri juga rata tengah */
        gap: 12px;
    }

    /* Mengunci ukuran dan teks pada tombol khusus di bagian footer ini */
    .form-footer-row .btn,
    .form-footer-row .btn-submit {
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 44px; 
        padding: 0 24px;
        margin: 0;
    }
    .char-hint { font-size:11px; color:var(--mist); text-align:right; margin-top:5px; }
    

    @media (max-width: 900px) {
        .edit-layout { grid-template-columns: 1fr; }
        .edit-visual-side { position: static; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
    $exists = file_exists(ROOTPATH . 'public/uploads/' . $image['filename']);
    $size   = \App\Models\ImageModel::formatSize($image['file_size']);
    $ext    = strtoupper(pathinfo($image['original_name'], PATHINFO_EXTENSION));
?>

<div class="edit-layout">

    <!-- LEFT: Visual Preview -->
    <div class="edit-visual-side">
        <p class="visual-label">Karya Saat Ini</p>
        <div class="current-frame">
            <?php if ($exists): ?>
                <img src="/uploads/<?= esc((string)$image['filename']) ?>" alt="<?= esc((string)$image['title']) ?>">
            <?php else: ?>
                <div style="aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none"><rect x="4" y="4" width="32" height="32" stroke="#c8c0b4"/><path d="M4 28l8-8 7 7 5-5 12 10" stroke="#c8c0b4" fill="none"/><circle cx="27" cy="14" r="3" stroke="#c8c0b4"/></svg>
                </div>
            <?php endif; ?>
        </div>
        <div class="current-caption">
            <span><?= esc((string)$image['original_name']) ?></span>
            <span><?= $size ?> · <?= $ext ?></span>
        </div>

        <div class="new-preview-wrap" id="newPreviewWrap">
            <div class="new-preview-badge">Gambar Pengganti</div>
            <div class="new-frame">
                <img id="newPreviewImg" src="" alt="Preview baru">
            </div>
        </div>
    </div>

    <!-- RIGHT: Form -->
    <div>
        <div class="form-page-header">
            <p class="form-eyebrow">Edit Koleksi · #<?= str_pad($image['id'], 4, '0', STR_PAD_LEFT) ?></p>
            <h1 class="form-title">Sunting<br><em>Karya Ini</em></h1>
        </div>

        <form action="/images/update/<?= $image['id'] ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="field-group">
                <label class="field-label" for="title">Judul Karya *</label>
                <input type="text" class="field-input" id="title" name="title"
                       value="<?= old('title', $image['title']) ?>"
                       placeholder="Judul gambar…" maxlength="255">
                <?php if ($validation->hasError('title')): ?>
                    <div class="field-error">↳ <?= $validation->getError('title') ?></div>
                <?php endif; ?>
            </div>

            <div class="field-group">
                <label class="field-label" for="description">Keterangan (opsional)</label>
                <textarea class="field-input" id="description" name="description"
                          placeholder="Keterangan tentang karya ini…"
                          maxlength="1000"
                          oninput="document.getElementById('charCount').textContent=this.value.length"><?= old('description', $image['description']) ?></textarea>
                <div class="char-hint"><span id="charCount"><?= strlen($image['description'] ?? '') ?></span> / 1000</div>
                <?php if ($validation->hasError('description')): ?>
                    <div class="field-error">↳ <?= $validation->getError('description') ?></div>
                <?php endif; ?>
            </div>

            <div class="section-divider"><span>Ganti Gambar (Opsional)</span></div>

            <div class="field-group">
                <div class="drop-zone" id="dropZone">
                    <input type="file" name="image" id="imageInput"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           onchange="handleNewFile(this)">
                    <div class="drop-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M8 11V5M8 5L5.5 7.5M8 5L10.5 7.5" stroke="#a09890" stroke-width="1.2" stroke-linecap="round"/><path d="M2.5 12h11" stroke="#a09890" stroke-width="1.2" stroke-linecap="round"/></svg>
                    </div>
                    <div class="drop-text">
                        Pilih gambar pengganti atau seret ke sini<br>
                        <small>Biarkan kosong jika tidak ingin mengganti gambar</small>
                    </div>
                </div>
                <?php if ($validation->hasError('image')): ?>
                    <div class="field-error">↳ <?= $validation->getError('image') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-footer-row">
                <div style="display:flex;gap:10px;">
                    <a href="/images/show/<?= $image['id'] ?>" class="btn btn-outline">← Batal</a>
                    <a href="/images" class="btn btn-outline">Koleksi</a>
                </div>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</div>

<script>
    function handleNewFile(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('newPreviewImg').src = e.target.result;
            document.getElementById('newPreviewWrap').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }

    const dz = document.getElementById('dropZone');
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag-over'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('drag-over'));
    dz.addEventListener('drop', e => {
        e.preventDefault(); dz.classList.remove('drag-over');
        if (e.dataTransfer.files.length) {
            document.getElementById('imageInput').files = e.dataTransfer.files;
            handleNewFile(document.getElementById('imageInput'));
        }
    });
</script>
<?= $this->endSection() ?>
