<?= $this->extend('layout') ?>
<?php
/**
 * @var \CodeIgniter\Validation\Validation $validation
 */
?>

<?= $this->section('head') ?>
<style>
    .upload-layout {
        display: grid;
        grid-template-columns: 1fr 420px;
        gap: 4rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    /* LEFT — Preview */
    .upload-preview-side {
        position: sticky;
        top: 110px;
        align-self: start;
    }

    .preview-frame {
        border: 1px solid var(--parchment);
        background: var(--warm-white);
        aspect-ratio: 4/3;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    .preview-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: none;
    }

    .preview-placeholder {
        text-align: center;
        padding: 2rem;
        color: var(--mist);
    }

    .preview-placeholder svg { opacity: 0.35; margin-bottom: 1rem; }

    .preview-placeholder p {
        font-size: 12px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--mist);
    }

    .preview-meta {
        padding: 1rem 0 0;
        border-top: 1px solid var(--parchment);
        margin-top: 1rem;
    }

    .preview-filename {
        font-size: 12px;
        color: var(--ash);
        letter-spacing: 0.05em;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .preview-filesize {
        font-family: var(--serif);
        font-size: 1.1rem;
        color: var(--gold);
        margin-top: 2px;
    }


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

    /* Drop zone */
    .drop-zone {
        border: 1px dashed var(--parchment);
        background: var(--warm-white);
        padding: 2.5rem;
        text-align: center;
        cursor: pointer;
        position: relative;
        transition: border-color 0.25s, background 0.25s;
    }

    .drop-zone:hover,
    .drop-zone.drag-over {
        border-color: var(--gold);
        background: #fdf9f4;
    }

    .drop-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .drop-icon {
        width: 44px;
        height: 44px;
        border: 1px solid var(--parchment);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
    }

    .drop-text {
        font-size: 12px;
        letter-spacing: 0.1em;
        color: var(--ash);
        line-height: 1.8;
    }

    .drop-text strong { color: var(--charcoal); font-weight: 500; }
    .drop-text small { display: block; color: var(--mist); font-size: 10.5px; margin-top: 4px; }

    .form-footer-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 2rem;
        margin-top: 2rem;
        border-top: 1px solid var(--parchment);
    }

    .char-hint {
        font-size: 11px;
        color: var(--mist);
        text-align: right;
        margin-top: 5px;
        letter-spacing: 0.04em;
    }

    @media (max-width: 900px) {
        .upload-layout { grid-template-columns: 1fr; }
        .upload-preview-side { position: static; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="upload-layout">

    <!-- LEFT: Live Preview -->
    <div class="upload-preview-side">
        <div class="preview-frame" id="previewFrame">
            <img id="previewImg" alt="Preview">
            <div class="preview-placeholder" id="previewPlaceholder">
                <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="6" y="6" width="36" height="36" stroke="#a09890" stroke-width="1"/><path d="M6 34l10-10 8 8 6-6 12 12" stroke="#a09890" stroke-width="1" fill="none"/><circle cx="32" cy="17" r="4" stroke="#a09890"/></svg>
                <p>Pratinjau akan muncul di sini</p>
            </div>
        </div>
        <div class="preview-meta" id="previewMeta" style="display:none">
            <div class="preview-filename" id="previewName">—</div>
            <div class="preview-filesize" id="previewSz">—</div>
        </div>
    </div>

    <!-- RIGHT: Form -->
    <div class="upload-form-side">
        <div class="form-page-header">
            <p class="form-eyebrow">Tambah ke Koleksi</p>
            <h1 class="form-title">Unggah<br><em>Karya Baru</em></h1>
        </div>

        <form action="/images/store" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="field-group">
                <label class="field-label" for="image">File Gambar</label>
                <div class="drop-zone" id="dropZone">
                    <input type="file" name="image" id="imageInput"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           onchange="handleFile(this)">
                    <div class="drop-icon">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"><path d="M9 13V5M9 5L6 8M9 5L12 8" stroke="#a09890" stroke-width="1.2" stroke-linecap="round"/><path d="M3 14h12" stroke="#a09890" stroke-width="1.2" stroke-linecap="round"/></svg>
                    </div>
                    <div class="drop-text">
                        <strong>Pilih file</strong> atau seret ke sini<br>
                        <small>JPG · PNG · GIF · WEBP &ensp;—&ensp; Maks 5 MB</small>
                    </div>
                </div>
                <?php if ($validation->hasError('image')): ?>
                    <div class="field-error">↳ <?= $validation->getError('image') ?></div>
                <?php endif; ?>
            </div>

            <div class="field-group">
                <label class="field-label" for="title">Judul Karya *</label>
                <input type="text" class="field-input" id="title" name="title"
                       value="<?= old('title') ?>"
                       placeholder="Masukkan judul gambar…"
                       maxlength="255">
                <?php if ($validation->hasError('title')): ?>
                    <div class="field-error">↳ <?= $validation->getError('title') ?></div>
                <?php endif; ?>
            </div>

            <div class="field-group">
                <label class="field-label" for="description">Keterangan (opsional)</label>
                <textarea class="field-input" id="description" name="description"
                          placeholder="Ceritakan tentang karya ini…"
                          maxlength="1000"
                          oninput="document.getElementById('charCount').textContent=this.value.length"><?= old('description') ?></textarea>
                <div class="char-hint"><span id="charCount">0</span> / 1000 karakter</div>
                <?php if ($validation->hasError('description')): ?>
                    <div class="field-error">↳ <?= $validation->getError('description') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-footer-row">
                <a href="/images" class="btn btn-outline">← Kembali</a>
                <button type="submit" class="btn-submit">Simpan ke Galeri</button>
            </div>
        </form>
    </div>

</div>

<script>
    function handleFile(input) {
        if (!input.files || !input.files[0]) return;
        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            const img = document.getElementById('previewImg');
            img.src = e.target.result;
            img.style.display = 'block';
            document.getElementById('previewPlaceholder').style.display = 'none';
            document.getElementById('previewMeta').style.display = 'block';
            document.getElementById('previewName').textContent = file.name;
            const sz = file.size < 1048576
                ? (file.size/1024).toFixed(1) + ' KB'
                : (file.size/1048576).toFixed(1) + ' MB';
            document.getElementById('previewSz').textContent = sz;

            // Auto-fill title
            const t = document.getElementById('title');
            if (!t.value) t.value = file.name.replace(/\.[^.]+$/, '').replace(/[-_]/g, ' ');
        };
        reader.readAsDataURL(file);
    }

    // Drag & drop
    const dz = document.getElementById('dropZone');
    dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag-over'); });
    dz.addEventListener('dragleave', () => dz.classList.remove('drag-over'));
    dz.addEventListener('drop', e => {
        e.preventDefault(); dz.classList.remove('drag-over');
        if (e.dataTransfer.files.length) {
            document.getElementById('imageInput').files = e.dataTransfer.files;
            handleFile(document.getElementById('imageInput'));
        }
    });
</script>
<?= $this->endSection() ?>
