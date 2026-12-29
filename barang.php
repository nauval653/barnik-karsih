<?php
require_once 'header.php';

// Pastikan kolom gambar tersedia (juga untuk database lama)
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM barang LIKE 'gambar_url'");
if ($colCheck && mysqli_num_rows($colCheck) === 0) {
    mysqli_query($conn, "ALTER TABLE barang ADD gambar_url VARCHAR(500) NULL, ADD gambar_file VARCHAR(255) NULL");
}

// Proses Tambah / Edit Barang
if (isset($_POST['save_barang'])) {
    $id = (int)($_POST['id'] ?? 0);
    $kode = mysqli_real_escape_string($conn, $_POST['kode_barang'] ?? '');
    $nama = mysqli_real_escape_string($conn, $_POST['nama_barang'] ?? '');
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');
    $merek = mysqli_real_escape_string($conn, $_POST['merek'] ?? '');
    $vendor = mysqli_real_escape_string($conn, $_POST['vendor'] ?? '');
    $stok = (int)($_POST['stok'] ?? 0);
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan'] ?? 'Pcs');
    $harga_beli = (float)($_POST['harga_beli'] ?? 0);
    $harga_jual = (float)($_POST['harga_jual'] ?? 0);
    $gambar_url = trim($_POST['gambar_url'] ?? '');
    if ($gambar_url !== '' && (!filter_var($gambar_url, FILTER_VALIDATE_URL) || !preg_match('~^https?://~i', $gambar_url))) {
        die('LINK gambar harus berupa URL http/https yang valid. <a href="barang.php">Kembali</a>');
    }
    $gambar_url_sql = mysqli_real_escape_string($conn, $gambar_url);
    $gambar_file = '';
    if (!empty($_FILES['gambar_file']['name'])) {
        if ($_FILES['gambar_file']['error'] !== UPLOAD_ERR_OK || $_FILES['gambar_file']['size'] > 4 * 1024 * 1024) {
            die('Upload gambar gagal atau ukuran melebihi 4 MB. <a href="barang.php">Kembali</a>');
        }
        $tmp = $_FILES['gambar_file']['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
        if (!in_array($mime, ['image/jpeg'])) {
            die('Format foto wajib JPG/JPEG. <a href="barang.php">Kembali</a>');
        }
        $uploadDir = __DIR__ . '/uploads/barang';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $gambar_file = 'uploads/barang/' . uniqid('brg_', true) . '.jpg';
        if (!move_uploaded_file($tmp, __DIR__ . '/' . $gambar_file)) die('Gagal menyimpan foto.');
    }
    $oldFile = '';
    if ($id > 0) {
        $oldQ = mysqli_query($conn, "SELECT gambar_file FROM barang WHERE id=$id");
        if ($oldQ && ($oldRow = mysqli_fetch_assoc($oldQ))) $oldFile = $oldRow['gambar_file'] ?? '';
    }
    if ($id === 0) {
        $fileSql = $gambar_file ? "'" . mysqli_real_escape_string($conn, $gambar_file) . "'" : "NULL";
        $query = "INSERT INTO barang (kode_barang,nama_barang,kategori,merek,vendor,stok,satuan,harga_beli,harga_jual,gambar_url,gambar_file)
                  VALUES ('$kode','$nama','$kategori','$merek','$vendor',$stok,'$satuan',$harga_beli,$harga_jual,'$gambar_url_sql',$fileSql)";
    } else {
        $fileUpdate = $gambar_file ? ", gambar_file='" . mysqli_real_escape_string($conn, $gambar_file) . "'" : '';
        $query = "UPDATE barang SET nama_barang='$nama', kategori='$kategori', merek='$merek', vendor='$vendor',
                  stok=$stok, satuan='$satuan', harga_beli=$harga_beli, harga_jual=$harga_jual,
                  gambar_url='$gambar_url_sql' $fileUpdate WHERE id=$id";
    }
    if (!mysqli_query($conn, $query)) die('Gagal menyimpan barang: ' . htmlspecialchars(mysqli_error($conn)));
    if ($gambar_file && $oldFile && is_file(__DIR__ . '/' . $oldFile)) @unlink(__DIR__ . '/' . $oldFile);
    echo "<script>window.location='barang.php';</script>"; exit;
}

// Proses Hapus Barang
if (isset($_GET['delete'])) {
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM barang WHERE id='$del_id'");
    echo "<script>window.location='barang.php';</script>";
}

// Auto Generate Kode Barang
$res_code = mysqli_query($conn, "SELECT MAX(id) as max_id FROM barang");
$row_code = mysqli_fetch_assoc($res_code);
$next_id = ($row_code['max_id'] ?? 0) + 1;
$auto_kode = "BRG" . str_pad($next_id, 3, "0", STR_PAD_LEFT);

// Filter & Search: satu kolom untuk nama, kode, kategori, merek, dan vendor
$filter_q = trim($_GET['filter_q'] ?? ($_GET['filter_nama'] ?? ''));
$where_sql = "1=1";
if ($filter_q !== '') {
    $q = mysqli_real_escape_string($conn, $filter_q);
    $where_sql .= " AND (nama_barang LIKE '%$q%' OR kode_barang LIKE '%$q%' OR kategori LIKE '%$q%' OR merek LIKE '%$q%' OR vendor LIKE '%$q%')";
}
$barang_list = mysqli_query($conn, "SELECT * FROM barang WHERE $where_sql ORDER BY id DESC");

// Saran pencarian dari seluruh atribut barang
$search_suggestions = mysqli_query($conn, "SELECT nama_barang AS pilihan FROM barang UNION SELECT kode_barang FROM barang UNION SELECT kategori FROM barang UNION SELECT merek FROM barang UNION SELECT vendor FROM barang ORDER BY pilihan ASC");

?>

<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0"><i class="fa-solid fa-boxes-stacked text-primary me-2"></i> Data Master Barang</h5>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBarang" onclick="resetForm()">
                <i class="fa-solid fa-plus me-1"></i> Tambah Barang
            </button>
            <a href="export_barang_excel.php" class="btn btn-success fw-bold shadow-sm">
                <i class="fa-solid fa-file-excel me-1"></i> Export Excel
            </a>
            <button class="btn btn-warning fw-bold text-dark shadow-sm" onclick="window.print()">
                <i class="fa-solid fa-print me-1"></i> Cetak PDF / Print
            </button>
            <button class="btn btn-info text-white fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="fa-solid fa-file-import me-1"></i> Import Excel/CSV
            </button>
        </div>
    </div>

    <!-- Form Filter & Pencarian Barang -->
    <form method="GET" class="mb-4 bg-body-tertiary p-3 rounded-3 border">
        <label for="filter_q" class="form-label small fw-bold">Pilih / Cari Nama Barang / Kategori / Merek / Vendor / Kode Barang</label>
        <input type="search" name="filter_q" id="filter_q" list="daftarSaranBarang" class="form-control fw-bold rounded-pill px-3" style="min-height:46px" placeholder="Ketik nama barang, kategori, merek, vendor, atau kode barang..." value="<?= htmlspecialchars($filter_q, ENT_QUOTES) ?>" autocomplete="off">
        <datalist id="daftarSaranBarang">
            <?php if ($search_suggestions): while($saran = mysqli_fetch_assoc($search_suggestions)): if (trim($saran['pilihan'] ?? '') !== ''): ?>
                <option value="<?= htmlspecialchars($saran['pilihan'], ENT_QUOTES) ?>">
            <?php endif; endwhile; endif; ?>
        </datalist>
        <div class="d-flex justify-content-end gap-2 mt-2">
            <button type="submit" class="btn btn-primary fw-bold"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari Data</button>
            <a href="barang.php" class="btn btn-secondary fw-bold"><i class="fa-solid fa-rotate me-1"></i> Reset</a>
        </div>
    </form>

    <!-- Tabel Master Barang -->
    <div class="table-responsive">
        <table class="table table-hover table-striped align-middle table-custom border">
            <thead class="table-dark">
                <tr>
                    <th>ID / Kode</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Merek</th>
                    <th>Vendor</th>
                    <th class="text-center">Stok</th>
                    <th>Satuan</th>
                    <th>Harga Beli</th>
                    <th>Harga Jual</th>
                    <th>Profit</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($barang_list) > 0): ?>
                    <?php while($b = mysqli_fetch_assoc($barang_list)): 
                        $profit = $b['harga_jual'] - $b['harga_beli'];
                    ?>
                    <tr>
                        <td><span class="badge bg-secondary"><?= $b['kode_barang'] ?></span></td>
                        <td><?php $img = !empty($b['gambar_file']) ? $b['gambar_file'] : ($b['gambar_url'] ?? ''); ?>
                            <?php if ($img): ?><img src="<?= htmlspecialchars($img) ?>" alt="Foto barang" class="barang-thumb" onclick="openBarangImage(this.src, '<?= htmlspecialchars(addslashes($b['nama_barang']), ENT_QUOTES) ?>')" title="Klik untuk memperbesar" style="width:58px;height:58px;object-fit:cover;border-radius:8px;cursor:zoom-in;border:1px solid #dee2e6" onerror="this.style.display='none'">
                            <?php else: ?><span class="text-muted small">Tanpa foto</span><?php endif; ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($b['nama_barang']) ?></td>
                        <td><?= $b['kategori'] ?></td>
                        <td><?= $b['merek'] ?></td>
                        <td><?= $b['vendor'] ?></td>
                        <td class="text-center">
                            <span class="badge <?= $b['stok'] < 10 ? 'bg-danger' : 'bg-success' ?> fs-6"><?= $b['stok'] ?></span>
                        </td>
                        <td><?= $b['satuan'] ?></td>
                        <td><?= rupiah($b['harga_beli']) ?></td>
                        <td><?= rupiah($b['harga_jual']) ?></td>
                        <td class="text-success fw-bold"><?= rupiah($profit) ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning text-dark fw-bold me-1" onclick='editBarang(<?= json_encode($b) ?>)'>
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <a href="barang.php?delete=<?= $b['id'] ?>" class="btn btn-sm btn-danger fw-bold" onclick="return confirm('Yakin hapus barang ini?')">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="12" class="text-center text-muted py-4">Data barang tidak ditemukan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>


<!-- Preview foto barang dengan kontrol zoom -->
<div class="modal fade" id="modalPreviewBarang" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="judulPreviewBarang">Foto Barang</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center" style="overflow:auto;max-height:70vh;background:#f3f5f8">
        <img id="gambarPreviewBesar" src="" alt="Foto barang" style="max-width:100%;max-height:62vh;object-fit:contain;transform:scale(1);transform-origin:center;transition:transform .15s ease">
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-outline-secondary fw-bold" onclick="ubahZoomBarang(-0.2)"><i class="fa-solid fa-magnifying-glass-minus"></i> Perkecil</button>
        <span class="fw-bold px-2" id="nilaiZoomBarang">100%</span>
        <button type="button" class="btn btn-outline-primary fw-bold" onclick="ubahZoomBarang(0.2)"><i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar</button>
        <button type="button" class="btn btn-secondary fw-bold" onclick="resetZoomBarang()">Reset</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Form Tambah/Edit Barang -->
<div class="modal fade" id="modalBarang" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold" id="modalBarangTitle">Tambah Barang Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <input type="hidden" name="id" id="barang_id">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">ID / Kode Barang (Otomatis)</label>
                        <input type="text" name="kode_barang" id="kode_barang" class="form-control fw-bold bg-light" value="<?= $auto_kode ?>" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" id="nama_barang" class="form-control fw-bold" required placeholder="Contoh: Panci Stainless 30cm">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Kategori</label>
                        <input type="text" name="kategori" id="kategori" class="form-control fw-bold" required placeholder="Dapur / Elektronik">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Merek</label>
                        <input type="text" name="merek" id="merek" class="form-control fw-bold" required placeholder="Miyako / Philips">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Vendor</label>
                        <input type="text" name="vendor" id="vendor" class="form-control fw-bold" required placeholder="PT Karsih Abadi">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Stok Awal</label>
                        <input type="number" name="stok" id="stok" class="form-control fw-bold" required min="0" value="10">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Satuan</label>
                        <input type="text" name="satuan" id="satuan" class="form-control fw-bold" required value="Pcs">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Harga Beli (Rp)</label>
                        <input type="number" name="harga_beli" id="harga_beli" class="form-control fw-bold" required oninput="calcProfit()">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Harga Jual (Rp)</label>
                        <input type="number" name="harga_jual" id="harga_jual" class="form-control fw-bold" required oninput="calcProfit()">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Estimasi Profit (Rp)</label>
                        <input type="text" id="profit_display" class="form-control fw-bold text-success bg-light" readonly value="Rp 0">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">LINK Gambar Barang (URL)</label>
                        <input type="url" name="gambar_url" id="gambar_url" class="form-control" placeholder="https://website.com/foto.jpg">
                        <small class="text-muted">Gunakan link gambar JPG yang bisa diakses publik.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upload Foto Barang (JPG/JPEG)</label>
                        <input type="file" name="gambar_file" id="gambar_file" class="form-control" accept=".jpg,.jpeg,image/jpeg" onchange="previewBarangImage(this)">
                        <small class="text-muted">Maksimal 4 MB. Foto upload akan diprioritaskan dari link.</small>
                    </div>
                    <div class="col-12"><img id="preview_gambar_barang" src="" alt="Preview" style="display:none;width:100px;height:100px;object-fit:cover;border-radius:10px;border:1px solid #ddd"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="save_barang" class="btn btn-primary fw-bold"><i class="fa-solid fa-save me-1"></i> Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Import Barang -->
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="import_barang.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold">Import Data Barang (.xls / .csv)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih File (CSV / XLS)</label>
                        <input type="file" name="file_import" class="form-control fw-bold" accept=".csv, .xls, .xlsx" required>
                    </div>
                    <small class="text-muted fw-bold">Format CSV: Kode, Nama, Kategori, Merek, Vendor, Stok, Satuan, Harga Beli, Harga Jual</small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="import_data" class="btn btn-info text-white fw-bold"><i class="fa-solid fa-upload me-1"></i> Import Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>

let zoomBarang = 1;
function openBarangImage(src, nama) {
    zoomBarang = 1;
    document.getElementById('gambarPreviewBesar').src = src;
    document.getElementById('judulPreviewBarang').textContent = nama || 'Foto Barang';
    updateZoomBarang();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalPreviewBarang')).show();
}
function ubahZoomBarang(delta) {
    zoomBarang = Math.min(3, Math.max(0.4, zoomBarang + delta));
    updateZoomBarang();
}
function resetZoomBarang() { zoomBarang = 1; updateZoomBarang(); }
function updateZoomBarang() {
    document.getElementById('gambarPreviewBesar').style.transform = 'scale(' + zoomBarang + ')';
    document.getElementById('nilaiZoomBarang').textContent = Math.round(zoomBarang * 100) + '%';
}

function resetForm() {
    document.getElementById('barang_id').value = '';
    document.getElementById('kode_barang').value = '<?= $auto_kode ?>';
    document.getElementById('nama_barang').value = '';
    document.getElementById('kategori').value = '';
    document.getElementById('merek').value = '';
    document.getElementById('vendor').value = '';
    document.getElementById('stok').value = '10';
    document.getElementById('satuan').value = 'Pcs';
    document.getElementById('harga_beli').value = '';
    document.getElementById('harga_jual').value = '';
    document.getElementById('profit_display').value = 'Rp 0';
    document.getElementById('gambar_url').value = '';
    document.getElementById('gambar_file').value = '';
    document.getElementById('preview_gambar_barang').style.display = 'none';
    document.getElementById('modalBarangTitle').innerText = 'Tambah Barang Baru';
}

function editBarang(b) {
    document.getElementById('barang_id').value = b.id;
    document.getElementById('kode_barang').value = b.kode_barang;
    document.getElementById('nama_barang').value = b.nama_barang;
    document.getElementById('kategori').value = b.kategori;
    document.getElementById('merek').value = b.merek;
    document.getElementById('vendor').value = b.vendor;
    document.getElementById('stok').value = b.stok;
    document.getElementById('satuan').value = b.satuan;
    document.getElementById('harga_beli').value = b.harga_beli;
    document.getElementById('harga_jual').value = b.harga_jual;
    document.getElementById('gambar_url').value = b.gambar_url || '';
    document.getElementById('gambar_file').value = '';
    const prev = document.getElementById('preview_gambar_barang');
    const imagePath = b.gambar_file || b.gambar_url || ''; prev.src = imagePath; prev.style.display = imagePath ? 'block' : 'none';
    calcProfit();
    document.getElementById('modalBarangTitle').innerText = 'Edit Data Barang: ' + b.kode_barang;
    var myModal = new bootstrap.Modal(document.getElementById('modalBarang'));
    myModal.show();
}

function previewBarangImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        if (!['image/jpeg'].includes(file.type)) { alert('Foto harus berformat JPG/JPEG.'); input.value=''; return; }
        const reader = new FileReader(); reader.onload = e => { const p=document.getElementById('preview_gambar_barang'); p.src=e.target.result; p.style.display='block'; }; reader.readAsDataURL(file);
    }
}
function calcProfit() {
    const beli = parseFloat(document.getElementById('harga_beli').value) || 0;
    const jual = parseFloat(document.getElementById('harga_jual').value) || 0;
    const profit = jual - beli;
    document.getElementById('profit_display').value = "Rp " + profit.toLocaleString('id-ID');
}
</script>

<?php require_once 'footer.php'; ?>
