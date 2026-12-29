<?php
require_once 'header.php';
$nota = "TRX-" . date('Ymd') . "-" . rand(100, 999);
$barang_query = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang ASC");
?>
<style>
/* POS layout mengikuti referensi Barnik Karsih */
.pos-shell{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(340px,1fr);gap:14px;align-items:stretch;min-height:calc(100vh - 145px)}
.pos-panel{background:var(--card-bg);border:1px solid var(--border-color);border-radius:14px;box-shadow:0 3px 14px rgba(15,23,42,.045);padding:13px;min-width:0}
.pos-products{display:flex;flex-direction:column;min-height:600px}
.pos-products-head{display:flex;align-items:center;gap:12px;margin-bottom:12px}
.pos-products-head h5{font-size:15px;white-space:nowrap;margin:0;font-weight:800}
.pos-search{height:38px;border-radius:9px;font-weight:600}
.pos-product-scroll{overflow-y:auto;max-height:calc(100vh - 255px);min-height:450px;padding:2px 5px 4px 0}
.pos-product-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px}
.pos-item{position:relative;min-width:0;border:1px solid #e4e8ef;border-radius:12px;background:var(--card-bg);padding:10px 8px 9px;text-align:center;cursor:pointer;min-height:122px;transition:.16s ease;display:flex;flex-direction:column;align-items:center;justify-content:center}
.pos-item:hover{border-color:#4f46e5;box-shadow:0 5px 14px rgba(79,70,229,.12);transform:translateY(-1px)}
.pos-item:focus{outline:2px solid #6366f1;outline-offset:2px}
.pos-item-code{position:absolute;left:7px;top:6px;font-size:9px;line-height:1.4;padding:2px 6px;border-radius:5px;background:#1684e8;color:white;font-weight:800;max-width:75%;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pos-item-photo{height:43px;width:58px;object-fit:contain;margin:4px auto 5px}
.pos-item-placeholder{height:43px;display:flex;align-items:center;justify-content:center;color:#7b8794;font-size:25px;margin:4px auto 5px}
.pos-item-name{font-size:10px;line-height:1.35;font-weight:800;text-transform:uppercase;color:var(--text-color);width:100%;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:27px}
.pos-item-price{font-size:11px;color:#198754;font-weight:800;margin-top:2px}
.pos-item-stock{font-size:9px;color:var(--text-color);opacity:.72;font-weight:700}
.pos-empty{grid-column:1/-1;text-align:center;padding:45px 10px;color:#7b8794}
.pos-receipt{display:flex;flex-direction:column;min-height:600px}
.pos-receipt-head{display:flex;justify-content:space-between;align-items:center;gap:8px;border-bottom:1px solid var(--border-color);padding-bottom:10px;margin-bottom:7px}
.pos-receipt-head h5{font-size:15px;font-weight:800;margin:0}
.pos-receipt-table{width:100%;font-size:11px;margin:0}
.pos-receipt-table thead th{font-weight:800;border-bottom:1px solid var(--border-color);padding:7px 4px;white-space:nowrap}
.pos-receipt-table tbody td{padding:8px 4px;border-bottom:1px solid var(--border-color)}
.pos-cart-scroll{overflow:auto;max-height:260px;min-height:125px}
.pos-summary{margin-top:auto;border-top:1px solid var(--border-color);padding-top:13px}
.pos-total-line{display:flex;justify-content:space-between;align-items:center;gap:8px;font-size:11px;margin-bottom:10px}
.pos-total-line strong{font-size:14px}
.pos-grand-total{font-size:13px;font-weight:800;border-top:1px solid var(--border-color);padding-top:10px;margin-top:9px}
.pos-grand-total strong{font-size:19px;color:#198754}
.pos-pay-label{font-size:10px;font-weight:800;margin-bottom:5px}
.pos-pay-input{height:39px;font-size:13px;font-weight:700}
.pos-change{color:#dc3545;font-size:14px;font-weight:800}
.pos-pay-btn{background:#69b398;border:0;color:white;font-weight:800;border-radius:6px;padding:12px}
.pos-pay-btn:hover{background:#4e9e80;color:#fff}
.pos-pay-btn:disabled{opacity:.55}
.pos-bt-tools{margin-bottom:12px;padding:8px 11px;border:1px solid var(--border-color);border-radius:10px;background:var(--card-bg)}
.pos-bt-tools .btn{font-size:11px;padding:5px 9px}
.pos-qty-btn{border:1px solid #d7dce4;background:transparent;color:var(--text-color);border-radius:4px;padding:0 6px;font-weight:800}
@media(max-width:991px){.pos-shell{grid-template-columns:1fr}.pos-products,.pos-receipt{min-height:unset}.pos-product-scroll{max-height:520px;min-height:300px}.pos-cart-scroll{max-height:220px}.pos-summary{margin-top:12px}}
@media(max-width:575px){.pos-product-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.pos-products-head{align-items:stretch;flex-direction:column;gap:8px}.pos-products-head h5{white-space:normal}.pos-product-scroll{max-height:440px}.pos-item{min-height:128px}.pos-receipt{padding:10px}}
</style>

<div class="pos-bt-tools">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="small"><i class="fa-brands fa-bluetooth-b text-primary me-1"></i><strong>Printer Bluetooth Android</strong> <span class="text-muted ms-1" id="btStatus">Belum ada printer dipilih</span><div class="text-muted" id="btDeviceName"></div></div>
        <div class="d-flex flex-wrap gap-1">
            <button type="button" class="btn btn-primary" id="btnPairBluetooth" onclick="pairBluetoothPrinter()"><i class="fa-brands fa-bluetooth-b me-1"></i> Pairing Bluetooth</button>
            <button type="button" class="btn btn-outline-success" onclick="testBluetoothConnection()"><i class="fa-solid fa-vial me-1"></i> Tes Koneksi</button>
            <button type="button" class="btn btn-outline-secondary" onclick="forgetBluetoothPrinter()">Putuskan</button>
        </div>
    </div>
</div>

<div class="pos-shell">
    <section class="pos-panel pos-products">
        <div class="pos-products-head">
            <h5><i class="fa-solid fa-cart-plus text-warning me-2"></i>Pilih Barang</h5>
            <input type="search" id="searchItem" class="form-control pos-search" placeholder="Cari nama/kode barang/kategori/merek/vendor" oninput="filterItems()" autocomplete="off">
        </div>
        <div class="pos-product-scroll">
            <div class="pos-product-grid" id="itemGrid">
                <?php while($b = mysqli_fetch_assoc($barang_query)): ?>
                    <?php
                    $fotoBarang = !empty($b['gambar_file']) ? $b['gambar_file'] : ($b['gambar_url'] ?? '');
                    $searchText = strtolower(implode(' ', array_filter([$b['nama_barang'] ?? '', $b['kode_barang'] ?? '', $b['kategori'] ?? '', $b['merek'] ?? '', $b['vendor'] ?? ''])));
                    ?>
                    <button type="button" class="pos-item item-card-wrapper" data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>" onclick='addToCart(<?= json_encode($b, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT) ?>)'>
                        <span class="pos-item-code"><?= htmlspecialchars($b['kode_barang']) ?></span>
                        <?php if ($fotoBarang): ?>
                            <img class="pos-item-photo" src="<?= htmlspecialchars($fotoBarang, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($b['nama_barang'], ENT_QUOTES, 'UTF-8') ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                            <span class="pos-item-placeholder" style="display:none"><i class="fa-solid fa-box-open"></i></span>
                        <?php else: ?>
                            <span class="pos-item-placeholder"><i class="fa-solid fa-box-open"></i></span>
                        <?php endif; ?>
                        <span class="pos-item-name"><?= htmlspecialchars($b['nama_barang']) ?></span>
                        <span class="pos-item-price"><?= rupiah($b['harga_jual']) ?></span>
                        <span class="pos-item-stock">Stok: <?= (int)$b['stok'] ?> <?= htmlspecialchars($b['satuan']) ?></span>
                    </button>
                <?php endwhile; ?>
            </div>
            <div id="noProductFound" class="pos-empty" style="display:none"><i class="fa-solid fa-magnifying-glass d-block fs-3 mb-2"></i>Barang tidak ditemukan.</div>
        </div>
    </section>

    <section class="pos-panel pos-receipt">
        <div class="pos-receipt-head">
            <h5><i class="fa-solid fa-receipt text-warning me-2"></i>Struk Transaksi</h5>
            <span class="badge bg-dark"><?= htmlspecialchars($nota) ?></span>
        </div>
        <form action="proses_transaksi.php" method="POST" id="formKasir" class="d-flex flex-column flex-grow-1">
            <input type="hidden" name="no_nota" value="<?= htmlspecialchars($nota) ?>">
            <div class="pos-cart-scroll">
                <table class="pos-receipt-table">
                    <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                    <tbody id="cartBody"><tr><td colspan="4" class="text-center text-muted py-4">Keranjang kosong. Klik barang di kiri.</td></tr></tbody>
                </table>
            </div>
            <div class="pos-summary">
                <div class="pos-total-line"><span>Total Belanja:</span><strong class="text-primary" id="textTotal">Rp 0</strong><input type="hidden" name="total_belanja" id="inputTotal" value="0"></div>
                <div class="mb-2"><label class="pos-pay-label" for="inputDiskon">Diskon Potongan (Rp)</label><input type="number" name="diskon" id="inputDiskon" class="form-control form-control-sm" value="0" min="0" oninput="calculateTotal()"></div>
                <div class="pos-total-line pos-grand-total"><span>TOTAL AKHIR:</span><strong id="textTotalAkhir">Rp 0</strong><input type="hidden" name="total_akhir" id="inputTotalAkhir" value="0"></div>
                <div class="mb-2"><label class="pos-pay-label" for="inputBayar">Nominal Pembayaran (Rp)</label><input type="number" name="bayar" id="inputBayar" class="form-control pos-pay-input" placeholder="0" min="0" required oninput="calculateKembalian()"></div>
                <div class="pos-total-line mb-3"><span>Kembalian:</span><strong class="pos-change" id="textKembalian">Rp 0</strong><input type="hidden" name="kembalian" id="inputKembalian" value="0"></div>
                <input type="hidden" name="cart_data" id="cartDataInput">
                <button type="submit" name="submit_transaksi" id="btnSimpan" class="btn pos-pay-btn w-100" disabled><i class="fa-solid fa-print me-2"></i>Bayar &amp; Cetak Struk</button>
            </div>
        </form>
    </section>
</div>

<script>
let cart = [];
function filterItems(){
    const q=document.getElementById('searchItem').value.trim().toLowerCase();let visible=0;
    document.querySelectorAll('.item-card-wrapper').forEach(item=>{const match=(item.dataset.search||'').includes(q);item.style.display=match?'flex':'none';if(match)visible++;});
    document.getElementById('noProductFound').style.display=visible?'none':'block';
}
function addToCart(item){
    const exist=cart.find(i=>i.kode_barang===item.kode_barang);
    if(exist){if(exist.qty<parseInt(item.stok,10))exist.qty++;else alert('Stok barang tidak mencukupi!');}
    else cart.push({kode_barang:item.kode_barang,nama_barang:item.nama_barang,harga_beli:parseFloat(item.harga_beli),harga_jual:parseFloat(item.harga_jual),stok:parseInt(item.stok,10),qty:1});
    renderCart();
}
function updateQty(kode,delta){const item=cart.find(i=>i.kode_barang===kode);if(item){item.qty+=delta;if(item.qty<=0)cart=cart.filter(i=>i.kode_barang!==kode);else if(item.qty>item.stok){alert('Stok melebihi batas!');item.qty=item.stok;}}renderCart();}
function removeItem(kode){cart=cart.filter(i=>i.kode_barang!==kode);renderCart();}
function escapeHtml(value){return String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));}
function renderCart(){
    const tbody=document.getElementById('cartBody');
    if(!cart.length){tbody.innerHTML='<tr><td colspan="4" class="text-center text-muted py-4">Keranjang kosong. Klik barang di kiri.</td></tr>';}
    else tbody.innerHTML=cart.map(i=>{const sub=i.harga_jual*i.qty;const kode=JSON.stringify(i.kode_barang);return `<tr><td><div class="fw-bold">${escapeHtml(i.nama_barang)}</div><small class="text-muted">Rp ${i.harga_jual.toLocaleString('id-ID')}</small></td><td class="text-center"><div class="d-inline-flex align-items-center gap-1"><button type="button" class="pos-qty-btn" onclick='updateQty(${kode},-1)'>−</button><b>${i.qty}</b><button type="button" class="pos-qty-btn" onclick='updateQty(${kode},1)'>+</button></div></td><td class="text-end fw-bold">Rp ${sub.toLocaleString('id-ID')}</td><td><button type="button" class="btn btn-sm text-danger p-0" aria-label="Hapus" onclick='removeItem(${kode})'><i class="fa-solid fa-trash"></i></button></td></tr>`;}).join('');
    calculateTotal();
}
function calculateTotal(){let total=cart.reduce((s,i)=>s+i.harga_jual*i.qty,0);const diskon=Math.max(0,parseFloat(document.getElementById('inputDiskon').value)||0);const akhir=Math.max(0,total-diskon);document.getElementById('textTotal').innerText='Rp '+total.toLocaleString('id-ID');document.getElementById('inputTotal').value=total;document.getElementById('textTotalAkhir').innerText='Rp '+akhir.toLocaleString('id-ID');document.getElementById('inputTotalAkhir').value=akhir;document.getElementById('cartDataInput').value=JSON.stringify(cart);calculateKembalian();}
function calculateKembalian(){const akhir=parseFloat(document.getElementById('inputTotalAkhir').value)||0;const bayar=parseFloat(document.getElementById('inputBayar').value)||0;const kembali=Math.max(0,bayar-akhir);document.getElementById('textKembalian').innerText='Rp '+kembali.toLocaleString('id-ID');document.getElementById('inputKembalian').value=kembali;document.getElementById('btnSimpan').disabled=(!cart.length||bayar<akhir);}
// Bluetooth Web API: mendukung perangkat BLE/GATT yang kompatibel.
let selectedBtDevice=null,selectedBtServer=null;
const btSavedName=localStorage.getItem('karsih_bt_name');if(btSavedName){document.getElementById('btStatus').textContent='Perangkat tersimpan: '+btSavedName+' (ketuk Pairing untuk menyambungkan kembali)';document.getElementById('btDeviceName').textContent='Nama perangkat: '+btSavedName;}
async function pairBluetoothPrinter(){const status=document.getElementById('btStatus'),name=document.getElementById('btDeviceName');if(!navigator.bluetooth){alert('Browser ini tidak mendukung Web Bluetooth. Untuk printer Bluetooth Classic/SPP, pasangkan melalui Pengaturan Bluetooth Android lalu gunakan RawBT atau aplikasi bridge printer.');return;}try{status.textContent='Mencari perangkat BLE...';selectedBtDevice=await navigator.bluetooth.requestDevice({acceptAllDevices:true,optionalServices:[]});name.textContent='Perangkat dipilih: '+selectedBtDevice.name;localStorage.setItem('karsih_bt_name',selectedBtDevice.name||'Printer Bluetooth');localStorage.setItem('karsih_bt_id',selectedBtDevice.id||'');selectedBtDevice.addEventListener('gattserverdisconnected',()=>{status.textContent='Terputus dari '+(selectedBtDevice?.name||'printer');});if(selectedBtDevice.gatt){status.textContent='Menghubungkan ke '+(selectedBtDevice.name||'perangkat')+'...';selectedBtServer=await selectedBtDevice.gatt.connect();status.textContent='Terhubung BLE: '+(selectedBtDevice.name||'perangkat');}else status.textContent='Perangkat dipilih. Layanan cetak GATT tidak tersedia.';}catch(err){status.textContent='Pairing dibatalkan atau gagal.';if(err&&err.name!=='NotFoundError')alert('Gagal pairing: '+err.message);}}
function testBluetoothConnection(){if(selectedBtDevice&&selectedBtDevice.gatt&&selectedBtDevice.gatt.connected)alert('Koneksi BLE aktif dengan '+(selectedBtDevice.name||'perangkat Bluetooth')+'.');else if(localStorage.getItem('karsih_bt_name'))alert('Nama perangkat tersimpan, tetapi koneksi browser belum aktif. Tekan Pairing Bluetooth untuk menyambungkan kembali.');else alert('Belum ada printer yang dipilih.');}
function forgetBluetoothPrinter(){if(selectedBtDevice&&selectedBtDevice.gatt&&selectedBtDevice.gatt.connected)selectedBtDevice.gatt.disconnect();selectedBtDevice=null;selectedBtServer=null;localStorage.removeItem('karsih_bt_name');localStorage.removeItem('karsih_bt_id');document.getElementById('btStatus').textContent='Belum ada printer dipilih';document.getElementById('btDeviceName').textContent='';}
</script>
<?php require_once 'footer.php'; ?>
