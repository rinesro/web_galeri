<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    .detail-layout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 5rem;
        align-items: start;
    }

    /* ── IMAGE SIDE ── */
    .detail-image-wrap {
        position: sticky;
        top: 110px;
    }

    .artwork-display {
        background: var(--warm-white);
        border: 1px solid var(--parchment);
        padding: 1.5rem;
        position: relative;
    }

    .artwork-display img {
        width: 100%;
        display: block;
        max-height: 70vh;
        object-fit: contain;
    }

    /* Museum label style under image */
    .museum-label {
        border: 1px solid var(--parchment);
        border-top: none;
        background: #fff;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .museum-title {
        font-family: var(--serif);
        font-size: 1.5rem;
        font-weight: 400;
        color: var(--charcoal);
        line-height: 1.2;
    }

    .museum-meta {
        font-size: 10px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--mist);
        text-align: right;
    }


    .back-nav {
        font-size: 10px;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: var(--mist);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 3rem;
        transition: color 0.2s;
    }
    .back-nav:hover { color: var(--charcoal); }

    .detail-eyebrow {
        font-size: 9.5px;
        letter-spacing: 0.38em;
        text-transform: uppercase;
        color: var(--gold);
        margin-bottom: 1rem;
    }

    .detail-title {
        font-family: var(--serif);
        font-size: 2.4rem;
        font-weight: 300;
        line-height: 1.12;
        color: var(--charcoal);
        margin-bottom: 0.5rem;
    }

    .detail-gold-rule {
        width: 40px;
        height: 1px;
        background: var(--gold);
        margin: 1.5rem 0;
    }

    .detail-description {
        font-size: 14px;
        color: var(--ash);
        line-height: 1.85;
        font-family: var(--serif);
        font-style: italic;
        font-size: 1.05rem;
        letter-spacing: 0.01em;
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 1px solid var(--parchment);
    }

    /* Technical data */
    .tech-section-label {
        font-size: 9px;
        letter-spacing: 0.35em;
        text-transform: uppercase;
        color: var(--mist);
        margin-bottom: 1.2rem;
        margin-top: 2rem;
    }

    .tech-table { width: 100%; }

    .tech-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 10px 0;
        border-bottom: 1px solid var(--parchment);
    }

    .tech-key {
        font-size: 10px;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: var(--mist);
    }

    .tech-val {
        font-size: 13px;
        color: var(--ink);
        letter-spacing: 0.03em;
        text-align: right;
        max-width: 60%;
        word-break: break-all;
    }

    /* Actions */
    .detail-actions {
        margin-top: 2.5rem;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .detail-actions a,
    .detail-actions button {
        text-align: center;
        width: 100%;
        display: block;
    }
    .comments-wrapper { margin-top: 2rem; padding-top: 1.5rem; border-top: 1px dashed var(--parchment); width: 100%; }
    .comments-eyebrow { font-size: 10px; letter-spacing: 0.35em; text-transform: uppercase; color: var(--gold); margin-bottom: 1.5rem; }
    
    .comment-form-wrap { margin-top: 0; margin-bottom: 1.5rem; background: transparent; padding: 0; border: none; transition: all 0.3s ease; }
    .comment-form-title { font-family: var(--serif); font-size: 1.1rem; color: var(--charcoal); margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: center; }
    .comment-textarea { width: 100%; border: 1px solid var(--parchment); background: #fff; padding: 1rem; font-family: var(--sans); font-size: 13.5px; color: var(--charcoal); resize: vertical; margin-bottom: 0.5rem; }
    .comment-textarea:focus { outline: none; border-color: var(--gold); }
    
    /* Input Form Specifics */
    .input-guest { min-height: 40px; margin-bottom: 8px; }
    .input-text { min-height: 70px; }
    .comment-submit-wrap { text-align: right; }
    .btn-komentar { height: 36px; padding: 0 20px; font-size: 10px; }

    /* Divider & Empty State */
    .comments-divider { width: 100%; height: 1px; background: var(--parchment); margin-bottom: 1.5rem; }
    .comments-empty { text-align: center; color: var(--mist); font-size: 13px; font-style: italic; padding: 1rem 0; }

    /* ── COMMENT ITEMS (FOTO PROFIL) ── */
    .comment-item { display: flex; gap: 1rem; margin-bottom: 1.5rem; }
    .comment-item.reply { margin-left: 3rem; position: relative; margin-bottom: 1.5rem; }
    .comment-item.reply::before { content:''; position:absolute; left:-24px; top:-10px; bottom:20px; width:1px; background:var(--parchment); }
    .comment-item.reply::after { content:''; position:absolute; left:-24px; bottom:20px; width:12px; height:1px; background:var(--parchment); }
    
    /* Perbaikan Avatar menjadi Gambar */
    .comment-avatar { width: 40px; height: 40px; border-radius: 50%; overflow: hidden; flex-shrink: 0; background: var(--parchment); }
    .reply-avatar { width: 30px; height: 30px; }
    .comment-avatar img { width: 100%; height: 100%; object-fit: cover; display: block; }
    
    .comment-content { flex: 1; background: transparent; border: none; padding: 0; }
    .comment-head { display: flex; justify-content: space-between; margin-bottom: 4px; align-items: baseline; }
    .comment-author { font-weight: 500; color: var(--charcoal); font-size: 13.5px; }
    .kreator-badge { color: var(--gold); font-size: 10px; margin-left: 5px; }
    .comment-date { font-size: 9.5px; color: var(--mist); letter-spacing: 0.05em; }
    .comment-text { font-size: 13px; color: var(--charcoal); line-height: 1.6; margin-bottom: 8px; }
    
    .comment-action { font-size: 9.5px; text-transform: uppercase; letter-spacing: 0.15em; color: var(--gold); text-decoration: none; cursor: pointer; border: none; background: none; padding: 0; }
    .comment-action:hover { color: var(--charcoal); }
    /* Modal */
    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(28,26,23,0.72);
        z-index: 200;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s;
        backdrop-filter: blur(4px);
    }
    .modal-backdrop.open { opacity:1; pointer-events:all; }

    .modal-box {
        background: var(--cream);
        border: 1px solid var(--parchment);
        padding: 3rem;
        max-width: 400px;
        width: 90%;
        transform: translateY(10px);
        transition: transform 0.3s;
    }
    .modal-backdrop.open .modal-box { transform:translateY(0); }

    .modal-eyebrow { font-size:9.5px; letter-spacing:.35em; text-transform:uppercase; color:var(--rouge); margin-bottom:1rem; }
    .modal-title { font-family:var(--serif); font-size:1.8rem; font-weight:300; color:var(--charcoal); margin-bottom:.75rem; }
    .modal-desc { font-size:13px; color:var(--ash); margin-bottom:2rem; line-height:1.7; }
    .modal-rule { width:100%; height:1px; background:var(--parchment); margin-bottom:2rem; }
    .modal-actions { display:flex; gap:12px; justify-content:flex-end; }

    @media (max-width: 900px) {
        .detail-layout { grid-template-columns: 1fr; gap: 2rem; }
        .detail-image-wrap { position: static; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
    $filePath  = ROOTPATH . 'public/uploads/' . $image['filename'];
    $exists    = file_exists($filePath);
    $ext       = strtoupper(pathinfo($image['original_name'], PATHINFO_EXTENSION));
    $size      = \App\Models\ImageModel::formatSize($image['file_size']);
    $uploaded  = date('d F Y', strtotime($image['created_at']));
?>

<div class="detail-layout">

    <!-- LEFT: Image -->
    <div class="detail-image-wrap">
        <div class="artwork-display">
            <?php if ($exists): ?>
                <img src="/uploads/<?= esc($image['filename']) ?>" alt="<?= esc($image['title']) ?>">
            <?php else: ?>
                <div style="aspect-ratio:4/3;display:flex;align-items:center;justify-content:center;background:var(--warm-white);">
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none"><rect x="6" y="6" width="36" height="36" stroke="#c8c0b4" stroke-width="1"/><path d="M6 34l10-10 8 8 6-6 12 12" stroke="#c8c0b4" stroke-width="1" fill="none"/><circle cx="32" cy="17" r="4" stroke="#c8c0b4"/></svg>
                </div>
            <?php endif; ?>
        </div>
        <div class="museum-label">
            <div>
                <div class="museum-title"><?= esc($image['title']) ?></div>
            </div>
            <div class="museum-meta">
                <?= $ext ?><br><?= $size ?>
            </div>
        </div>
    </div>

    <!-- RIGHT: Info -->
    <div class="detail-info-side">
        <a href="/images" class="back-nav">
            <svg width="12" height="10" viewBox="0 0 12 10" fill="none"><path d="M5 1L1 5M1 5L5 9M1 5H11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
            Kembali ke Koleksi
        </a>

        <p class="detail-eyebrow">Detail Karya · #<?= str_pad($image['id'], 4, '0', STR_PAD_LEFT) ?></p>
        <h1 class="detail-title"><?= esc($image['title']) ?></h1>
        <div class="detail-gold-rule"></div>

        <?php if ($image['description'] && is_string($image['description'])): ?>
        <div class="detail-description"><?= nl2br(esc($image['description'])) ?></div>
        <?php endif; ?>

        <p class="tech-section-label">Informasi Teknis</p>
        <div class="tech-table">
            <div class="tech-row">
                <span class="tech-key">Nama File</span>
                <span class="tech-val"><?= esc($image['original_name']) ?></span>
            </div>
            <div class="tech-row">
                <span class="tech-key">Format</span>
                <span class="tech-val"><?= esc($image['mime_type']) ?></span>
            </div>
            <div class="tech-row">
                <span class="tech-key">Ukuran</span>
                <span class="tech-val"><?= $size ?></span>
            </div>
            <div class="tech-row">
                <span class="tech-key">Diunggah</span>
                <span class="tech-val"><?= $uploaded ?></span>
            </div>
            <?php if ($image['updated_at'] !== $image['created_at']): ?>
            <div class="tech-row">
                <span class="tech-key">Diperbarui</span>
                <span class="tech-val"><?= date('d F Y', strtotime($image['updated_at'])) ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="detail-actions">
            <?php 
                $isOwner = session()->get('is_kreator') && (session()->get('kreator_id') == $image['kreator_id']); 
            ?>
            <?php if ($isOwner): ?>
                <a href="/images/edit/<?= $image['id'] ?>" class="btn btn-gold">Edit Karya Ini</a>
            <?php endif; ?>
            <button id="btnLikeDetail" onclick="prosesLike(<?= $image['id'] ?>)" class="btn btn-outline" style="<?= $image['is_liked'] ? 'color: var(--rouge); border-color: var(--rouge);' : '' ?>">
                <?= $image['is_liked'] ? '♥ Disukai' : '♡ Suka' ?> (<span id="likeCountText"><?= $image['total_likes'] ?></span>)
            </button>
            <?php if ($exists&&!$isOwner): ?>
                <a href="/uploads/<?= esc($image['filename']) ?>"
                    download="<?= esc($image['original_name']) ?>"
                    class="btn btn-outline">Unduh Gambar</a>
            <?php endif; ?>
            <?php if ($isOwner): ?>
                <button class="btn btn-rouge" onclick="document.getElementById('delModal').classList.add('open')">
                    Hapus dari Koleksi
                </button>
            <?php endif; ?>
        </div>
        <div class="comments-wrapper">
            <p class="comments-eyebrow">Diskusi Karya (<?= count($comments['parents']) + count($comments['replies'] ?? []) ?>)</p>

            <?php if (empty($comments['parents'])): ?>
                <p style="color:var(--mist); font-size:13px; font-style:italic;">Belum ada diskusi untuk karya ini. Jadilah yang pertama!</p>
            <?php endif; ?>

            <!-- Form Komentar -->
            <div class="comment-form-wrap" id="formKomentarBox">
                    <div class="comment-form-title">
                        <span id="formTitleText">
                            <?php if(session()->get('is_kreator')): ?>
                                Komentar sebagai <strong><?= esc(session()->get('nama_kreator')) ?></strong>
                            <?php else: ?>
                                Tambahkan komentar
                            <?php endif; ?>
                        </span>
                        <button type="button" id="btnBatalBalas" class="comment-action" style="display:none; color:var(--rouge);" onclick="batalBalas()">✕ Batal Balas</button>
                    </div>
                    
                    <form action="/comments/store" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="image_id" value="<?= $image['id'] ?>">
                        <input type="hidden" name="parent_id" id="parent_id" value="">
                        
                        <?php if (!session()->get('is_kreator')): ?>
                            <input type="text" name="nama_guest" class="comment-textarea input-guest" placeholder="Nama (Kosongkan untuk Anonim)" maxlength="100">
                        <?php endif; ?>

                        <textarea name="isi_komentar" id="isi_komentar" class="comment-textarea input-text" placeholder="Tulis pendapat Anda di sini..." required></textarea>
                        
                        <div class="comment-submit-wrap">
                            <button type="submit" class="btn btn-submit btn-komentar">Kirim Komentar</button>
                        </div>
                    </form>
                </div>

                <!-- PEMBATAS -->
                <div class="comments-divider"></div>

                <?php if (empty($comments['parents'])): ?>
                    <p class="comments-empty">Belum ada diskusi untuk karya ini. Jadilah yang pertama!</p>
                <?php endif; ?>

                <!-- DAFTAR KOMENTAR -->
                <?php foreach ($comments['parents'] as $parent): 
                    $namaPenulis = $parent['nama_penulis'] ?: 'Anonim'; // Default jadi Anonim
                ?>
                    <div class="comment-item">
                        <!-- Foto Profil Menggunakan Gambar -->
                        <div class="comment-avatar">
                            <img src="/profile/download.png" alt="Avatar">
                        </div>
                        <div class="comment-content">
                            <div class="comment-head">
                                <span class="comment-author">
                                    <?= esc($parent['nama_penulis'] ?? $parent['nama_guest'] ?? 'Anonim') ?> 
                                    <?php if($parent['kreator_id'] && $parent['kreator_id'] == $image['kreator_id']) echo '<span class="kreator-badge">(Kreator)</span>'; ?>
                                </span>
                                <span class="comment-date"><?= \CodeIgniter\I18n\Time::parse($parent['created_at'])->humanize() ?></span>
                            </div>
                            <div class="comment-text"><?= nl2br(esc((string)$parent['isi_komentar'])) ?></div>
                            <button class="comment-action" onclick="balasKomentar(<?= $parent['id'] ?>, '<?= esc($namaPenulis, 'js') ?>')">Balas</button>
                        </div>
                    </div>

                    <?php if (isset($comments['replies'][$parent['id']])): ?>
                        <?php foreach ($comments['replies'][$parent['id']] as $reply): 
                            $namaPenulisRep = $reply['nama_penulis'] ?: 'Anonim';
                        ?>
                            <div class="comment-item reply">
                                <!-- Foto Profil Balasan Menggunakan Gambar -->
                                <div class="comment-avatar reply-avatar">
                                    <img src="/profile/download.png" alt="Avatar">
                                </div>
                                <div class="comment-content">
                                    <div class="comment-head">
                                        <span class="comment-author">
                                            <?= esc($namaPenulisRep) ?> 
                                            <?php if($reply['kreator_id'] && $reply['kreator_id'] == $image['kreator_id']) echo '<span class="kreator-badge">(Kreator)</span>'; ?>
                                        </span>
                                        <span class="comment-date"><?= date('d M Y', strtotime($reply['created_at'])) ?></span>
                                    </div>
                                    <div class="comment-text"><?= nl2br(esc((string)$reply['isi_komentar'])) ?></div>
                                    <button class="comment-action" onclick="balasKomentar(<?= $parent['id'] ?>, '<?= esc($namaPenulisRep, 'js') ?>')">Balas</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div> <!-- End comments-wrapper -->

        </div>
    </div>
    
</div>


<!-- DELETE MODAL -->
<div class="modal-backdrop" id="delModal">
    <div class="modal-box">
        <p class="modal-eyebrow">Konfirmasi Penghapusan</p>
        <h2 class="modal-title">Hapus Karya?</h2>
        <p class="modal-desc">Anda akan menghapus "<?= esc($image['title']) ?>" dari koleksi. Tindakan ini tidak dapat dibatalkan.</p>
        <div class="modal-rule"></div>
        <div class="modal-actions">
            <button class="btn btn-outline" onclick="document.getElementById('delModal').classList.remove('open')">Batal</button>
            <a href="/images/delete/<?= $image['id'] ?>" class="btn btn-rouge">Ya, Hapus</a>
        </div>
    </div>
</div>

<script>
    document.getElementById('delModal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
    function balasKomentar(commentId, namaUser) {
        document.getElementById('parent_id').value = commentId;
        document.getElementById('formTitleText').innerHTML = 'Membalas komentar <strong>' + namaUser + '</strong>';
        document.getElementById('btnBatalBalas').style.display = 'inline-block';
        
        // Animasi menyorot kotak form
        const formBox = document.getElementById('formKomentarBox');
        formBox.style.borderColor = 'var(--gold)';
        formBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        document.getElementById('isi_komentar').focus();
    }

    function batalBalas() {
        document.getElementById('parent_id').value = '';
        document.getElementById('formTitleText').innerText = 'Tinggalkan Komentar';
        document.getElementById('btnBatalBalas').style.display = 'none';
        document.getElementById('formKomentarBox').style.borderColor = 'var(--parchment)';
    }
    async function prosesLike(imageId) {
        const btn = document.getElementById('btnLikeDetail');
        const countText = document.getElementById('likeCountText');
        
        try {
            // Melakukan request ke server secara diam-diam (Gaib)
            const response = await fetch('/images/like/' + imageId);
            const data = await response.json();
            
            if (data.status === 'success') {
                // Update jumlah angka
                countText.innerText = data.total_likes;
                
                // Ubah gaya dan teks tombol secara instan
                if (data.is_liked) {
                    btn.style.color = 'var(--rouge)';
                    btn.style.borderColor = 'var(--rouge)';
                    btn.innerHTML = '♥ Disukai (<span id="likeCountText">' + data.total_likes + '</span>)';
                } else {
                    btn.style.color = ''; // Reset ke default
                    btn.style.borderColor = ''; // Reset ke default
                    btn.innerHTML = '♡ Suka (<span id="likeCountText">' + data.total_likes + '</span>)';
                }
            }
        } catch (error) {
            console.error('Terjadi kesalahan saat menyukai karya:', error);
        }
    }

</script>
<?= $this->endSection() ?>
