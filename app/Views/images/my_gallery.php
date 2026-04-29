<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    /* ── HEADER GALERIKU ── */
    .my-gallery-header {
        padding: 2.5rem 0 1.5rem; /* Mentok ke atas dengan sedikit ruang napas */
        border-bottom: 1px solid var(--parchment);
        margin-bottom: 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .my-gallery-title {
        font-family: var(--serif);
        font-size: 2.5rem;
        font-weight: 300;
        color: var(--charcoal);
        line-height: 1;
    }

    .my-gallery-title em { 
        font-style: italic; 
        color: var(--gold); 
    }

    .my-gallery-meta {
        font-size: 10px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--mist);
        text-align: right;
    }

    /* ── GALLERY GRID ── */
    .masonry-grid {
        columns: 4 280px;
        column-gap: 1.5rem;
    }

    .artwork-card {
        break-inside: avoid;
        margin-bottom: 1.5rem;
        position: relative;
        cursor: pointer;
    }

    .artwork-frame {
        background: var(--warm-white);
        border: 1px solid var(--parchment);
        overflow: hidden;
        position: relative;
    }

    .artwork-frame::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(28, 26, 23, 0);
        transition: background 0.4s ease;
        pointer-events: none;
    }

    .artwork-card:hover .artwork-frame::after { background: rgba(28, 26, 23, 0.35); }

    .artwork-img {
        width: 100%;
        display: block;
        transition: transform 0.6s ease;
    }

    .artwork-card:hover .artwork-img { transform: scale(1.04); }

    .artwork-overlay {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 1.5rem;
        z-index: 2;
        opacity: 0;
        transform: translateY(6px);
        transition: all 0.35s ease;
    }

    .artwork-card:hover .artwork-overlay {
        opacity: 1; transform: translateY(0);
    }

    .overlay-actions { display: flex; gap: 8px; }

    .overlay-btn {
        flex: 1; text-align: center; padding: 8px 4px;
        font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase; text-decoration: none;
        cursor: pointer; border: none; font-family: var(--sans);
        transition: all 0.2s; background: rgba(250, 247, 242, 0.92); color: var(--charcoal);
        backdrop-filter: blur(4px);
    }

    .overlay-btn:hover { background: var(--gold); color: #fff; }
    .overlay-btn.danger:hover { background: var(--rouge); color: #fff; }

    /* Artwork info below frame */
    .artwork-info { padding: 1rem 0 0.25rem; border-bottom: 1px solid var(--parchment); margin-bottom: 0.25rem; }
    .artwork-title { font-family: var(--serif); font-size: 1.15rem; font-weight: 400; color: var(--charcoal); line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .artwork-meta { display: flex; justify-content: space-between; align-items: center; margin-top: 5px; }
    .artwork-type { font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase; color: var(--mist); }
    .artwork-size { font-size: 10px; color: var(--mist); letter-spacing: 0.05em; }

    /* Empty state */
    .empty-canvas { text-align: center; padding: 7rem 2rem; border: 1px dashed var(--parchment); margin-top: 2rem; }
    .empty-icon { width: 60px; height: 60px; border: 1px solid var(--parchment); margin: 0 auto 2rem; display: flex; align-items: center; justify-content: center; }
    .empty-canvas h2 { font-family: var(--serif); font-size: 2rem; font-weight: 300; color: var(--mist); margin-bottom: 0.75rem; }
    .empty-canvas p { font-size: 13px; color: var(--mist); margin-bottom: 2rem; letter-spacing: 0.05em; }

    /* MODAL DELETE */
    .modal-backdrop { position: fixed; inset: 0; background: rgba(28,26,23,0.7); z-index: 200; display: flex; align-items: center; justify-content: center; opacity: 0; pointer-events: none; transition: opacity 0.3s; backdrop-filter: blur(3px); }
    .modal-backdrop.open { opacity: 1; pointer-events: all; }
    .modal-box { background: var(--cream); border: 1px solid var(--parchment); padding: 3rem; max-width: 420px; width: 90%; transform: translateY(12px) scale(0.98); transition: transform 0.3s; }
    .modal-backdrop.open .modal-box { transform: translateY(0) scale(1); }
    .modal-eyebrow { font-size: 9.5px; letter-spacing: 0.35em; text-transform: uppercase; color: var(--rouge); margin-bottom: 1rem; }
    .modal-title { font-family: var(--serif); font-size: 1.8rem; font-weight: 300; color: var(--charcoal); margin-bottom: 0.75rem; line-height: 1.2; }
    .modal-desc { font-size: 13px; color: var(--ash); margin-bottom: 2rem; line-height: 1.7; letter-spacing: 0.03em; }
    .modal-rule { width: 100%; height: 1px; background: var(--parchment); margin-bottom: 2rem; }
    .modal-actions { display: flex; gap: 12px; justify-content: flex-end; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php if (!empty($images)): ?>
    <!-- HEADER KHUSUS GALERIKU -->
    <div class="my-gallery-header">
        <div>
            <h1 class="my-gallery-title">Koleksi<br><em>Pribadi</em></h1>
        </div>
        <div class="my-gallery-meta">
            <?= count($images) ?> Karya<br>
            <span id="stat-size">—</span> Total
        </div>
    </div>

    <!-- GALLERY GRID -->
    <div class="masonry-grid">
        <?php foreach ($images as $img):
            $exists = file_exists(ROOTPATH . 'public/uploads/' . $img['filename']);
            $ext    = strtoupper(pathinfo($img['original_name'], PATHINFO_EXTENSION));
            $size   = \App\Models\ImageModel::formatSize($img['file_size']);
        ?>
        <article class="artwork-card" data-group="card">
            <div class="artwork-frame">
                <?php if ($exists): ?>
                    <img class="artwork-img"
                        src="/uploads/thumbs/<?= esc((string)$img['filename']) ?>"
                        alt="<?= esc((string)$img['title']) ?>"
                        loading="lazy">
                <?php else: ?>
                    <div style="aspect-ratio:4/3; background:var(--warm-white); display:flex; align-items:center; justify-content:center;">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><rect x="4" y="4" width="24" height="24" stroke="#c8c0b4"/><path d="M4 22l6-6 5 5 4-4 9 9" stroke="#c8c0b4" fill="none"/><circle cx="21" cy="11" r="3" stroke="#c8c0b4"/></svg>
                    </div>
                <?php endif; ?>

                <!-- Hover Overlay - Pasti punya hak edit karena ini halamannya sendiri -->
                <div class="artwork-overlay">
                    <div class="overlay-actions">
                        <a href="/images/edit/<?= $img['id'] ?>" class="overlay-btn">Edit</a>
                        <button class="overlay-btn danger" onclick="openDelete(<?= $img['id'] ?>, '<?= esc((string)$img['title'], 'js') ?>')">Hapus</button>
                        <a href="/images/show/<?= $img['id'] ?>" class="overlay-btn">Detail</a>
                    </div>
                </div>
            </div>

            <div class="artwork-info">
                <div class="artwork-title"><?= esc((string)$img['title']) ?></div>
                <div class="artwork-meta">
                    <span class="artwork-type"><?= $ext ?></span>
                    <span class="artwork-size"><?= $size ?></span>
                    <span class="artwork-size" style="color:var(--mist);letter-spacing:0.05em;">
                        ♡ <?= (int)($img['total_likes'] ?? 0) ?>
                    </span>
                    <?php if($img['terjual'] > 0): ?>
                        <button onclick="lihatPembeli(<?= $img['id'] ?>)" style="font-size: 9px; background: var(--gold); color: white; padding: 3px 8px; border-radius: 4px; margin-left: 8px; border: none; cursor: pointer;">
                            TERJUAL <?= $img['terjual'] ?>x
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

<?php else: ?>
    <!-- KETIKA GALERIKU KOSONG -->
    <div class="empty-canvas">
        <div class="empty-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" stroke="#c8c0b4" stroke-width="1"/><path d="M3 17l5-5 4 4 3-3 6 6" stroke="#c8c0b4" stroke-width="1" fill="none"/><circle cx="16" cy="8" r="2" stroke="#c8c0b4"/></svg>
        </div>
        <h2>Ruang Masih Kosong</h2>
        <p>Anda belum memiliki karya di galeri pribadi ini.</p>
        <a href="/images/create" class="btn btn-gold">Mulai Unggah Karya Pertama</a>
    </div>
<?php endif; ?>

<!-- MODAL HAPUS -->
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-box">
        <p class="modal-eyebrow">Konfirmasi Penghapusan</p>
        <h2 class="modal-title" id="modalTitle">Hapus Karya?</h2>
        <p class="modal-desc" id="modalDesc">Tindakan ini akan menghapus gambar secara permanen dari koleksi dan tidak dapat dibatalkan.</p>
        <div class="modal-rule"></div>
        <div class="modal-actions">
            <button class="btn btn-outline" onclick="closeDelete()">Batal</button>
            <a href="#" class="btn btn-rouge" id="modalDeleteBtn">Ya, Hapus Karya</a>
        </div>
    </div>
</div>
<div class="modal-backdrop" id="buyersModal">
    <div class="modal-box" style="max-height: 80vh; overflow-y: auto;">
        <p class="modal-eyebrow">Informasi Transaksi</p>
        <h2 class="modal-title">Daftar Pembeli</h2>
        <div class="modal-rule"></div>
        
        <div id="buyersList">
            <p style="text-align:center; color:var(--mist); font-size:13px;">Memuat data...</p>
        </div>

        <div class="modal-actions" style="margin-top: 2rem;">
            <button class="btn btn-outline" onclick="document.getElementById('buyersModal').classList.remove('open')">Tutup</button>
        </div>
    </div>
</div>

<script>
    <?php if (!empty($images)): ?>
    // Kalkulasi Total Ukuran File
    const sizes = [<?= implode(',', array_column($images, 'file_size')) ?>];
    const total = sizes.reduce((a,b) => a+b, 0);
    const el = document.getElementById('stat-size');
    if (el) {
        el.textContent = total < 1048576
            ? (total/1024).toFixed(1)+' KB'
            : (total/1048576).toFixed(1)+' MB';
    }
    <?php endif; ?>

    // Fungsi Modal Delete
    function openDelete(id, title) {
        document.getElementById('modalTitle').textContent = 'Hapus "' + title + '"?';
        document.getElementById('modalDeleteBtn').href = '/images/delete/' + id;
        document.getElementById('deleteModal').classList.add('open');
    }

    function closeDelete() {
        document.getElementById('deleteModal').classList.remove('open');
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDelete();
    });
    async function lihatPembeli(imageId) {
        // Buka modal dan set loading
        const modal = document.getElementById('buyersModal');
        const listDiv = document.getElementById('buyersList');
        listDiv.innerHTML = '<p style="text-align:center; color:var(--mist); font-size:13px;">Memuat data...</p>';
        modal.classList.add('open');

        try {
            const response = await fetch('/images/buyers/' + imageId);
            const res = await response.json();

            if (res.status === 'success') {
                if (res.data.length === 0) {
                    listDiv.innerHTML = '<p style="color:var(--mist); font-size:13px;">Belum ada data pembeli valid.</p>';
                    return;
                }

                let html = '';
                res.data.forEach(buyer => {
                    // Format tanggal sederhana
                    const date = new Date(buyer.created_at).toLocaleDateString('id-ID', {day: 'numeric', month: 'short', year: 'numeric'});
                    html += `
                        <div style="padding: 10px 0; border-bottom: 1px solid var(--parchment); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 500; font-size: 14px; color: var(--charcoal);">${buyer.nama_pembeli}</div>
                                <div style="font-size: 11px; color: var(--ash); margin-top: 3px;">📞 ${buyer.no_hp}</div>
                            </div>
                            <div style="font-size: 10px; color: var(--mist);">${date}</div>
                        </div>
                    `;
                });
                listDiv.innerHTML = html;
            }
        } catch (e) {
            listDiv.innerHTML = '<p style="color:var(--rouge); font-size:13px;">Gagal memuat data.</p>';
        }
    }

    // Tutup modal pembeli jika di-klik di luar kotak
    document.getElementById('buyersModal').addEventListener('click', function(e) {
        if (e.target === this) this.classList.remove('open');
    });
</script>
<?= $this->endSection() ?>