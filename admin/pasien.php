<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

$base_url   = '../';
$page_title = 'Data Pasien - Kliknik Sehat Walafiat';
$flash      = '';

/* --- CRUD --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $id            = (int) ($_POST['id_pasien'] ?? 0);
        $nama_pasien   = trim($_POST['nama_pasien'] ?? '');
        $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
        $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
        $alamat        = trim($_POST['alamat'] ?? '');
        if ($nama_pasien !== '' && $jenis_kelamin !== '' && $tanggal_lahir !== '') {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO tabel_pasien (nama_pasien, jenis_kelamin, tanggal_lahir, alamat) VALUES (:nama,:jk,:tgl,:alamat)");
                $flash = 'Data pasien berhasil ditambahkan.';
            } else {
                $stmt = $pdo->prepare("UPDATE tabel_pasien SET nama_pasien=:nama, jenis_kelamin=:jk, tanggal_lahir=:tgl, alamat=:alamat WHERE id_pasien=:id");
                $flash = 'Data pasien berhasil diperbarui.';
            }
            $params = [':nama'=>$nama_pasien,':jk'=>$jenis_kelamin,':tgl'=>$tanggal_lahir,':alamat'=>$alamat];
            if ($action === 'update') $params[':id'] = $id;
            $stmt->execute($params);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id_pasien'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM tabel_pasien WHERE id_pasien=:id");
            $stmt->execute([':id'=>$id]);
            $flash = 'Data pasien berhasil dihapus.';
        }
    }
    if ($flash) { header('Location: pasien.php?msg='.urlencode($flash)); exit; }
}
if (isset($_GET['msg'])) $flash = $_GET['msg'];
$pasienList = $pdo->query("SELECT * FROM tabel_pasien ORDER BY id_pasien DESC")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="main-content">
    <div class="top-navbar">
        <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
        <div class="search-box"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg><input type="text" placeholder="Cari pasien..." id="searchInput"></div>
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
        <div class="page-header"><h1>Data Pasien</h1><p>Kelola data identitas pasien</p></div>
        <?php if ($flash): ?><div class="alert-msg success" style="display:block;" data-auto-dismiss><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="glass-card-sm data-table-container">
            <div class="table-header"><h3>Daftar Pasien</h3>
                <button class="btn-add" onclick="openAdd()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Tambah Pasien</button>
            </div>
            <div class="table-responsive">
                <table class="data-table" id="dataTable"><thead><tr><th>No</th><th>Nama Pasien</th><th>Jenis Kelamin</th><th>Tanggal Lahir</th><th>Alamat</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($pasienList)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:2.5rem;">Belum ada data pasien.</td></tr>
                <?php else: foreach ($pasienList as $i => $p): ?>
                    <tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($p['nama_pasien']) ?></td>
                    <td><span class="badge-status <?= $p['jenis_kelamin']==='L'?'badge-active':'badge-warning' ?>"><?= $p['jenis_kelamin']==='L'?'Laki-laki':'Perempuan' ?></span></td>
                    <td><?= htmlspecialchars($p['tanggal_lahir'] ?? '-') ?></td><td><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
                    <td><div class="action-btns">
                        <button class="btn-edit" onclick='openEdit(<?= json_encode($p, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)' title="Edit"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data pasien ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_pasien" value="<?= (int)$p['id_pasien'] ?>"><button type="submit" class="btn-delete" title="Hapus"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></form>
                    </div></td></tr>
                <?php endforeach; endif; ?>
                </tbody></table>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" data-reset-on-close="true" data-default-title="Tambah Pasien">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Pasien</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" id="crudForm" onsubmit="return validate()">
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="create"><input type="hidden" name="id_pasien" id="formId">
                <div class="mb-3"><label class="form-label-modal">Nama Pasien <span style="color:#ef4444">*</span></label><input type="text" name="nama_pasien" id="nama_pasien" class="form-control-modal" placeholder="Nama lengkap" required></div>
                <div class="mb-3"><label class="form-label-modal">Jenis Kelamin <span style="color:#ef4444">*</span></label><select name="jenis_kelamin" id="jenis_kelamin" class="form-control-modal" required><option value="">-- Pilih --</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
                <div class="mb-3"><label class="form-label-modal">Tanggal Lahir <span style="color:#ef4444">*</span></label><input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control-modal" required></div>
                <div class="mb-3"><label class="form-label-modal">Alamat</label><textarea name="alamat" id="alamat" class="form-control-modal" placeholder="Alamat lengkap"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-save">Simpan</button></div>
        </form>
    </div></div>
</div>
<script>
function openAdd(){document.getElementById('formAction').value='create';document.getElementById('formId').value='';document.getElementById('crudForm').reset();document.getElementById('modalTitle').textContent='Tambah Pasien';bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();}
function openEdit(d){document.getElementById('formAction').value='update';document.getElementById('formId').value=d.id_pasien;document.getElementById('nama_pasien').value=d.nama_pasien||'';document.getElementById('jenis_kelamin').value=d.jenis_kelamin||'';document.getElementById('tanggal_lahir').value=(d.tanggal_lahir||'').split(' ')[0];document.getElementById('alamat').value=d.alamat||'';document.getElementById('modalTitle').textContent='Edit Pasien';bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();}
function validate(){var n=document.getElementById('nama_pasien').value.trim(),jk=document.getElementById('jenis_kelamin').value,tl=document.getElementById('tanggal_lahir').value;if(!n){alert('Nama pasien wajib diisi.');return false;}if(!jk){alert('Jenis kelamin wajib dipilih.');return false;}if(!tl){alert('Tanggal lahir wajib diisi.');return false;}return true;}
document.getElementById('searchInput').addEventListener('keyup',function(){var f=this.value.toLowerCase(),rows=document.querySelectorAll('#dataTable tbody tr');rows.forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(f)?'':'none';});});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
