<?= $this->extend('layout') ?>

<?= $this->section('head') ?>
<style>
    /* ── GALLERY GRID (PINTEREST STYLE) ── */
    .gallery-section {
        /* Memaksa area galeri membentang setidaknya setinggi layar (100vh) */
        /* Dikurangi sekitar 250px untuk memberikan ruang bagi Header dan Footer */
        min-height: calc(100vh - 250px); 
        padding-bottom: 3rem;
    }
    .masonry-grid {
        columns: 4 280px;
        column-gap: 1.5rem;
    }

    .artwork-card {
        break-inside: avoid;
        margin-bottom: 2rem;
        position: relative;
        cursor: pointer;
    }

    /* Membulatkan sudut seperti Pinterest */
    .artwork-frame {
        background: var(--warm-white);
        border-radius: 16px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Efek gambar sedikit terangkat saat di-hover */
    .artwork-card:hover .artwork-frame { 
        transform: translateY(-4px); 
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }

    .artwork-img {
        width: 100%;
        display: block;
        border-radius: 16px;
    }

    /* ── AREA INFO & TOMBOL DI BAWAH GAMBAR ── */
    .artwork-info { 
        padding: 0.75rem 0.5rem; 
        /* Disembunyikan secara default */
        opacity: 0; 
        transform: translateY(-5px);
        visibility: hidden;
        transition: all 0.3s ease; 
    }

    /* Munculkan saat kursor berada di atas artwork-card */
    .artwork-card:hover .artwork-info { 
        opacity: 1; 
        transform: translateY(0);
        visibility: visible;
    }

    /* Judul Gambar Saja */
    .artwork-title { 
        font-family: var(--sans); 
        font-size: 1.1rem; 
        font-weight: 600; 
        color: var(--charcoal); 
        margin-bottom: 0.75rem; 
        white-space: nowrap; 
        overflow: hidden; 
        text-overflow: ellipsis; 
    }

    /* Deretan Tombol Modern */
    .info-actions { 
        display: flex; 
        gap: 8px; 
    }

    .info-btn {
        flex: 1; 
        text-align: center; 
        padding: 8px 4px;
        font-size: 10px; 
        letter-spacing: 0.1em; 
        text-transform: uppercase; 
        text-decoration: none;
        cursor: pointer; 
        border: none; 
        font-family: var(--sans);
        font-weight: 600;
        /* Tombol melengkung ala Pinterest */
        border-radius: 20px;
        background: #efefef; 
        color: var(--charcoal);
        transition: all 0.2s;
    }

    .info-btn:hover { background: var(--gold); color: #fff; }

    /* Empty state */
    .empty-canvas { text-align: center; padding: 7rem 2rem; border: 1px dashed var(--parchment); margin-top: 0; border-radius: 16px; }
    .empty-icon { width: 60px; height: 60px; border: 1px solid var(--parchment); margin: 0 auto 2rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; }
    .empty-canvas h2 { font-family: var(--serif); font-size: 2rem; font-weight: 300; color: var(--mist); margin-bottom: 0.75rem; }
    .empty-canvas p { font-size: 13px; color: var(--mist); margin-bottom: 2rem; letter-spacing: 0.05em; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- GALLERY -->
<section class="gallery-section">
    <?php if (!empty($images)): ?>
    <div class="masonry-grid">
        <?php foreach ($images as $img):
            $exists = file_exists(ROOTPATH . 'public/uploads/' . $img['filename']);
        ?>
        <article class="artwork-card">
            <!-- Gambar Saja (Tanpa tombol melayang di atasnya) -->
            <div class="artwork-frame">
                <?php if ($exists): ?>
                    <img class="artwork-img"
                        src="/uploads/thumbs/<?= esc($img['filename']) ?>"
                        alt="<?= esc($img['title']) ?>"
                        loading="lazy">
                <?php else: ?>
                    <div class="artwork-placeholder" style="aspect-ratio:4/3; background:var(--warm-white); display:flex; align-items:center; justify-content:center; border-radius: 16px;">
                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none"><rect x="4" y="4" width="24" height="24" stroke="#c8c0b4"/><path d="M4 22l6-6 5 5 4-4 9 9" stroke="#c8c0b4" fill="none"/><circle cx="21" cy="11" r="3" stroke="#c8c0b4"/></svg>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Area Judul & Tombol (Hanya Muncul Saat Hover) -->
            <div class="artwork-info">
                <div class="artwork-title"><?= esc($img['title']) ?></div>
                
                <div class="info-actions">
                    <?php $isOwner = session()->get('is_kreator') && (session()->get('kreator_id') == $img['kreator_id']); ?>

                    <?php if ($isOwner): ?>
                        <a href="/images/edit/<?= $img['id'] ?>" class="info-btn">Edit</a>
                    <?php else: ?>
                        <button onclick="prosesBeliDanDownload('<?= esc($img['filename']) ?>', '<?= esc($img['title']) ?>')" class="info-btn" style="background: var(--gold); color: white;">
                            Beli & Unduh
                        </button>
                    <?php endif; ?>

                    <button id="btnLike-<?= $img['id'] ?>" onclick="prosesLike(<?= $img['id'] ?>)" class="info-btn" style="<?= $img['is_liked'] ? 'color: var(--rouge);' : '' ?>">
                        <?= $img['is_liked'] ? '♥' : '♡' ?> <span id="likeCount-<?= $img['id'] ?>"><?= $img['total_likes'] ?></span>
                    </button>
                    
                    <a href="/images/show/<?= $img['id'] ?>" class="info-btn">Detail</a>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php else: ?>
    <!-- KETIKA GALERI UTAMA KOSONG -->
    <div class="empty-canvas">
        <div class="empty-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" stroke="#c8c0b4" stroke-width="1"/><path d="M3 17l5-5 4 4 3-3 6 6" stroke="#c8c0b4" stroke-width="1" fill="none"/><circle cx="16" cy="8" r="2" stroke="#c8c0b4"/></svg>
        </div>
        <h2>Kanvas Masih Kosong</h2>
        <p>Belum ada karya dalam koleksi utama. Mulai dengan mengunggah karya Anda.</p>
        <?php if (session()->get('is_kreator')): ?>
            <a href="/images/create" class="btn btn-gold">Mulai Unggah Karya Pertamamu</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</section>

<script>
    // Fungsi simulasi Beli lalu Download
    function prosesBeliDanDownload(filename, title) {
        let konfirmasi = confirm('Anda akan membeli karya digital "' + title + '". Lanjutkan pembayaran?');
        if (konfirmasi) {
            alert('Pembayaran berhasil dikonfirmasi! Karya akan segera diunduh.');
            const link = document.createElement('a');
            link.href = '/uploads/' + filename; 
            link.download = 'Lumiere_Gallery_' + filename;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } else {
            alert('Pembelian dibatalkan.');
        }
    }
    async function prosesLike(imageId) {
        // Cari tombol dan teks angka berdasarkan ID gambar yang diklik
        const btn = document.getElementById('btnLike-' + imageId);
        const countText = document.getElementById('likeCount-' + imageId);
        
        try {
            const response = await fetch('/images/like/' + imageId);
            const data = await response.json();
            
            if (data.status === 'success') {
                // Update gaya dan teks tombol secara instan
                if (data.is_liked) {
                    btn.style.color = 'var(--rouge)';
                    btn.innerHTML = '♥ <span id="likeCount-' + imageId + '">' + data.total_likes + '</span>';
                } else {
                    btn.style.color = 'var(--charcoal)'; // Warna teks bawaan tombol
                    btn.innerHTML = '♡ <span id="likeCount-' + imageId + '">' + data.total_likes + '</span>';
                }
            }
        } catch (error) {
            console.error('Terjadi kesalahan saat menyukai karya:', error);
        }
    }
</script>

<?= $this->endSection() ?>