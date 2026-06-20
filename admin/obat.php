<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

$base_url   = '../';
$page_title = 'Data Obat - Kliknik Sehat Walafiat';
$flash      = '';

/* --- CRUD --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $id        = (int) ($_POST['id_obat'] ?? 0);
        $nama_obat = trim($_POST['nama_obat'] ?? '');
        $kategori  = trim($_POST['kategori'] ?? '');
        $stok      = (int) ($_POST['stok'] ?? 0);
        $satuan    = trim($_POST['satuan'] ?? '');
        $harga     = (float) ($_POST['harga'] ?? 0);
        
        $kategori_obat = strtolower($kategori);
        if ($nama_obat !== '') {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO tabel_obat (nama_obat, kategori_obat, stok_obat, satuan_obat, harga_obat, kategori, stok, satuan, harga) VALUES (:nama,:kat_obat,:stok_obat,:satuan_obat,:harga_obat,:kat,:stok,:satuan,:harga)");
                $flash = 'Data obat berhasil ditambahkan.';
            } else {
                $stmt = $pdo->prepare("UPDATE tabel_obat SET nama_obat=:nama, kategori_obat=:kat_obat, stok_obat=:stok_obat, satuan_obat=:satuan_obat, harga_obat=:harga_obat, kategori=:kat, stok=:stok, satuan=:satuan, harga=:harga WHERE id_obat=:id");
                $flash = 'Data obat berhasil diperbarui.';
            }
            $params = [
                ':nama'=>$nama_obat,
                ':kat_obat'=>$kategori_obat,
                ':stok_obat'=>$stok,
                ':satuan_obat'=>$satuan,
                ':harga_obat'=>$harga,
                ':kat'=>ucfirst($kategori),
                ':stok'=>$stok,
                ':satuan'=>$satuan,
                ':harga'=>$harga
            ];
            if ($action === 'update') $params[':id'] = $id;
            $stmt->execute($params);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id_obat'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM tabel_obat WHERE id_obat=:id");
            $stmt->execute([':id'=>$id]);
            $flash = 'Data obat berhasil dihapus.';
        }
    }
    if ($flash) { header('Location: obat.php?msg='.urlencode($flash)); exit; }
}
if (isset($_GET['msg'])) $flash = $_GET['msg'];
$obatList = $pdo->query("SELECT * FROM tabel_obat ORDER BY id_obat DESC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="main-content">
    <div class="top-navbar">
        <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
        <div class="search-box"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg><input type="text" placeholder="Cari obat..." id="searchInput"></div>
        <div class="dropdown">
            <div class="admin-profile dropdown-toggle" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                <div class="admin-name">
                    <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?>
                    <small>Administrator</small>
                </div>
                <img src="<?= $base_url ?>assets/icons/admin-avatar.png" alt="Avatar" class="admin-avatar">
            </div>
            <ul class="dropdown-menu dropdown-menu-end glass-dropdown" aria-labelledby="adminDropdown">
                <li><a class="dropdown-item" href="<?= $base_url ?>admin/dashboard.php">Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $base_url ?>logout.php">Keluar</a></li>
            </ul>
        </div>
    </div>
    <div class="page-content">
        <div class="page-header"><h1>Data Obat</h1><p>Kelola inventaris obat klinik</p></div>
        <?php if ($flash): ?><div class="alert-msg success" style="display:block;" data-auto-dismiss><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="glass-card-sm data-table-container">
            <div class="table-header"><h3>Daftar Obat</h3>
                <button class="btn-add" onclick="openAdd()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Tambah Obat</button>
            </div>
            <div class="table-responsive">
                <table class="data-table" id="dataTable"><thead><tr><th>No</th><th>Nama Obat</th><th>Kategori</th><th>Stok</th><th>Satuan</th><th>Harga</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($obatList)): ?>
                    <tr><td colspan="7" style="text-align:center;padding:2.5rem;">Belum ada data obat.</td></tr>
                <?php else: foreach ($obatList as $i => $o): ?>
                    <tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($o['nama_obat']) ?></td><td><?= htmlspecialchars($o['kategori_obat'] ?? $o['kategori'] ?? '-') ?></td>
                    <td><span class="badge-status <?= (int)($o['stok_obat']??$o['stok']??0) < 10 ? 'badge-warning' : 'badge-active' ?>"><?= (int)($o['stok_obat']??$o['stok']??0) ?></span></td>
                    <td><?= htmlspecialchars($o['satuan_obat'] ?? $o['satuan'] ?? '-') ?></td><td>Rp <?= number_format((float)($o['harga_obat']??$o['harga']??0), 0, ',', '.') ?></td>
                    <td><div class="action-btns">
                        <button class="btn-edit" onclick='openEdit(<?= json_encode($o, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)' title="Edit"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data obat ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_obat" value="<?= (int)$o['id_obat'] ?>"><button type="submit" class="btn-delete" title="Hapus"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></form>
                    </div></td></tr>
                <?php endforeach; endif; ?>
                </tbody></table>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" data-reset-on-close="true" data-default-title="Tambah Obat">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Obat</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" id="crudForm" onsubmit="return validate()">
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="create"><input type="hidden" name="id_obat" id="formId">
                <div class="mb-3"><label class="form-label-modal">Nama Obat <span style="color:#ef4444">*</span></label><input type="text" name="nama_obat" id="nama_obat" class="form-control-modal" placeholder="Nama obat" required></div>
                <div class="mb-3">
                    <label class="form-label-modal">Kategori</label>
                    <select name="kategori" id="kategori" class="form-control-modal">
                        <option value="">-- Pilih Kategori --</option>
                        <option value="sirup">Sirup</option>
                        <option value="kapsul">Kapsul</option>
                    </select>
                </div>
                <div class="mb-3"><label class="form-label-modal">Stok</label><input type="number" name="stok" id="stok" class="form-control-modal" placeholder="0" min="0" value="0"></div>
                <div class="mb-3"><label class="form-label-modal">Satuan</label><input type="text" name="satuan" id="satuan" class="form-control-modal" placeholder="Tablet, Kapsul, dll"></div>
                <div class="mb-3"><label class="form-label-modal">Harga (Rp)</label><input type="number" name="harga" id="harga" class="form-control-modal" placeholder="0" min="0" value="0"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-save">Simpan</button></div>
        </form>
    </div></div>
</div>
<script>
function openAdd(){document.getElementById('formAction').value='create';document.getElementById('formId').value='';document.getElementById('crudForm').reset();document.getElementById('modalTitle').textContent='Tambah Obat';bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();}
function openEdit(d){document.getElementById('formAction').value='update';document.getElementById('formId').value=d.id_obat;document.getElementById('nama_obat').value=d.nama_obat||'';document.getElementById('kategori').value=d.kategori_obat||d.kategori||'';document.getElementById('stok').value=d.stok_obat||d.stok||0;document.getElementById('satuan').value=d.satuan_obat||d.satuan||'';document.getElementById('harga').value=d.harga_obat||d.harga||0;document.getElementById('modalTitle').textContent='Edit Obat';bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();}
function validate(){var n=document.getElementById('nama_obat').value.trim();if(!n){alert('Nama obat wajib diisi.');return false;}return true;}
document.getElementById('searchInput').addEventListener('keyup',function(){var f=this.value.toLowerCase(),rows=document.querySelectorAll('#dataTable tbody tr');rows.forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(f)?'':'none';});});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
