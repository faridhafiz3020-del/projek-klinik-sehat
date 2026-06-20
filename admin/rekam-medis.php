<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: ../index.php'); exit; }

$base_url   = '../';
$page_title = 'Rekam Medis - Kliknik Sehat Walafiat';
$flash      = '';

/* --- CRUD --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'create' || $action === 'update') {
        $id        = (int) ($_POST['id_rekam_medis'] ?? 0);
        $id_pasien = (int) ($_POST['id_pasien'] ?? 0);
        $id_dokter = (int) ($_POST['id_dokter'] ?? 0);
        $id_obat   = (int) ($_POST['id_obat'] ?? 0);
        $tanggal   = trim($_POST['tanggal'] ?? '');
        $keluhan   = trim($_POST['keluhan'] ?? '');
        $diagnosa  = trim($_POST['diagnosa'] ?? '');
        $tindakan  = trim($_POST['tindakan'] ?? '');
        if ($id_pasien > 0 && $id_dokter > 0 && $id_obat > 0 && $tanggal !== '') {
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO tabel_rekam_medis (id_pasien, id_dokter, id_obat, tanggal, keluhan, diagnosa, tindakan) VALUES (:pasien,:dokter,:obat,:tgl,:keluhan,:diagnosa,:tindakan)");
                $flash = 'Rekam medis berhasil ditambahkan.';
            } else {
                $stmt = $pdo->prepare("UPDATE tabel_rekam_medis SET id_pasien=:pasien, id_dokter=:dokter, id_obat=:obat, tanggal=:tgl, keluhan=:keluhan, diagnosa=:diagnosa, tindakan=:tindakan WHERE id_rekam_medis=:id");
                $flash = 'Rekam medis berhasil diperbarui.';
            }
            $params = [':pasien'=>$id_pasien,':dokter'=>$id_dokter,':obat'=>$id_obat,':tgl'=>$tanggal,':keluhan'=>$keluhan,':diagnosa'=>$diagnosa,':tindakan'=>$tindakan];
            if ($action === 'update') $params[':id'] = $id;
            $stmt->execute($params);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id_rekam_medis'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM tabel_rekam_medis WHERE id_rekam_medis=:id");
            $stmt->execute([':id'=>$id]);
            $flash = 'Rekam medis berhasil dihapus.';
        }
    }
    if ($flash) { header('Location: rekam-medis.php?msg='.urlencode($flash)); exit; }
}
if (isset($_GET['msg'])) $flash = $_GET['msg'];

// Fetch master data for dropdowns
$pasienOpts = $pdo->query("SELECT id_pasien, nama_pasien FROM tabel_pasien ORDER BY nama_pasien")->fetchAll();
$dokterOpts = $pdo->query("SELECT id_dokter, nama_dokter FROM tabel_dokter ORDER BY nama_dokter")->fetchAll();
$obatOpts   = $pdo->query("SELECT id_obat, nama_obat FROM tabel_obat ORDER BY nama_obat")->fetchAll();

// Fetch records with JOINs (PRD 3.4 - relational data)
$rekamList = $pdo->query(
    "SELECT rm.id_rekam_medis, rm.tanggal, rm.keluhan, rm.diagnosa, rm.tindakan,
            rm.id_pasien, rm.id_dokter, rm.id_obat,
            p.nama_pasien, d.nama_dokter, d.spesialis, o.nama_obat
     FROM tabel_rekam_medis rm
     JOIN tabel_pasien p ON rm.id_pasien = p.id_pasien
     JOIN tabel_dokter d ON rm.id_dokter = d.id_dokter
     JOIN tabel_obat   o ON rm.id_obat   = o.id_obat
     ORDER BY rm.id_rekam_medis DESC"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="main-content">
    <div class="top-navbar">
        <button class="hamburger-btn" id="hamburgerBtn" aria-label="Menu"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
        <div class="search-box"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg><input type="text" placeholder="Cari rekam medis..." id="searchInput"></div>
        <div class="dropdown">
            <div class="admin-profile dropdown-toggle" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                <div class="admin-name">
                    <?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?>
                    <small>Administrator</small>
                </div>
                <img src="<?= $base_url ?>assets/icons/avatar-admin.svg" alt="Avatar" class="admin-avatar">
            </div>
            <ul class="dropdown-menu dropdown-menu-end glass-dropdown" aria-labelledby="adminDropdown">
                <li><a class="dropdown-item" href="<?= $base_url ?>admin/dashboard.php">Dashboard</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= $base_url ?>logout.php">Keluar</a></li>
            </ul>
        </div>
    </div>
    <div class="page-content">
        <div class="page-header"><h1>Rekam Medis</h1><p>Catatan riwayat medis pasien klinik</p></div>
        <?php if ($flash): ?><div class="alert-msg success" style="display:block;" data-auto-dismiss><?= htmlspecialchars($flash) ?></div><?php endif; ?>
        <div class="glass-card-sm data-table-container">
            <div class="table-header"><h3>Daftar Rekam Medis</h3>
                <button class="btn-add" onclick="openAdd()"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Tambah Rekam Medis</button>
            </div>
            <div class="table-responsive">
                <table class="data-table" id="dataTable"><thead><tr><th>No</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Obat</th><th>Keluhan</th><th>Diagnosa</th><th>Tindakan</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php if (empty($rekamList)): ?>
                    <tr><td colspan="9" style="text-align:center;padding:2.5rem;">Belum ada data rekam medis.</td></tr>
                <?php else: foreach ($rekamList as $i => $r): ?>
                    <tr><td><?= $i+1 ?></td><td><?= htmlspecialchars($r['tanggal']) ?></td><td><?= htmlspecialchars($r['nama_pasien']) ?></td><td><?= htmlspecialchars($r['nama_dokter']) ?><br><small style="color:var(--slate-500)"><?= htmlspecialchars($r['spesialis']) ?></small></td><td><?= htmlspecialchars($r['nama_obat']) ?></td><td><?= htmlspecialchars(mb_strimwidth($r['keluhan'] ?? '-', 0, 40, '...')) ?></td><td><?= htmlspecialchars(mb_strimwidth($r['diagnosa'] ?? '-', 0, 40, '...')) ?></td><td><?= htmlspecialchars(mb_strimwidth($r['tindakan'] ?? '-', 0, 40, '...')) ?></td>
                    <td><div class="action-btns">
                        <button class="btn-edit" onclick='openEdit(<?= json_encode($r, JSON_HEX_APOS|JSON_HEX_QUOT) ?>)' title="Edit"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg></button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus rekam medis ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id_rekam_medis" value="<?= (int)$r['id_rekam_medis'] ?>"><button type="submit" class="btn-delete" title="Hapus"><svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></button></form>
                    </div></td></tr>
                <?php endforeach; endif; ?>
                </tbody></table>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="modalForm" tabindex="-1" data-reset-on-close="true" data-default-title="Tambah Rekam Medis">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title" id="modalTitle">Tambah Rekam Medis</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form method="POST" id="crudForm" onsubmit="return validate()">
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="create"><input type="hidden" name="id_rekam_medis" id="formId">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label-modal">Pasien <span style="color:#ef4444">*</span></label>
                        <select name="id_pasien" id="id_pasien" class="form-control-modal" required>
                            <option value="">-- Pilih Pasien --</option>
                            <?php foreach ($pasienOpts as $p): ?><option value="<?= (int)$p['id_pasien'] ?>"><?= htmlspecialchars($p['nama_pasien']) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-6"><label class="form-label-modal">Dokter <span style="color:#ef4444">*</span></label>
                        <select name="id_dokter" id="id_dokter" class="form-control-modal" required>
                            <option value="">-- Pilih Dokter --</option>
                            <?php foreach ($dokterOpts as $d): ?><option value="<?= (int)$d['id_dokter'] ?>"><?= htmlspecialchars($d['nama_dokter']) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-6"><label class="form-label-modal">Obat <span style="color:#ef4444">*</span></label>
                        <select name="id_obat" id="id_obat" class="form-control-modal" required>
                            <option value="">-- Pilih Obat --</option>
                            <?php foreach ($obatOpts as $o): ?><option value="<?= (int)$o['id_obat'] ?>"><?= htmlspecialchars($o['nama_obat']) ?></option><?php endforeach; ?>
                        </select></div>
                    <div class="col-md-6"><label class="form-label-modal">Tanggal <span style="color:#ef4444">*</span></label><input type="date" name="tanggal" id="tanggal" class="form-control-modal" required></div>
                    <div class="col-12"><label class="form-label-modal">Keluhan</label><textarea name="keluhan" id="keluhan" class="form-control-modal" placeholder="Keluhan pasien"></textarea></div>
                    <div class="col-12"><label class="form-label-modal">Diagnosa</label><textarea name="diagnosa" id="diagnosa" class="form-control-modal" placeholder="Hasil diagnosa"></textarea></div>
                    <div class="col-12"><label class="form-label-modal">Tindakan</label><textarea name="tindakan" id="tindakan" class="form-control-modal" placeholder="Tindakan / resep"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn-save">Simpan</button></div>
        </form>
    </div></div>
</div>
<script>
function openAdd(){
    document.getElementById('formAction').value='create';
    document.getElementById('formId').value='';
    document.getElementById('crudForm').reset();
    document.getElementById('tanggal').value=new Date().toISOString().split('T')[0];
    document.getElementById('modalTitle').textContent='Tambah Rekam Medis';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();
}
function openEdit(d){
    document.getElementById('formAction').value='update';
    document.getElementById('formId').value=d.id_rekam_medis;
    document.getElementById('id_pasien').value=d.id_pasien || '';
    document.getElementById('id_dokter').value=d.id_dokter || '';
    document.getElementById('id_obat').value=d.id_obat || '';
    document.getElementById('tanggal').value=(d.tanggal||'').split(' ')[0];
    document.getElementById('keluhan').value=d.keluhan||'';
    document.getElementById('diagnosa').value=d.diagnosa||'';
    document.getElementById('tindakan').value=d.tindakan||'';
    document.getElementById('modalTitle').textContent='Edit Rekam Medis';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalForm')).show();
}
function validate(){var p=document.getElementById('id_pasien').value,d=document.getElementById('id_dokter').value,o=document.getElementById('id_obat').value,t=document.getElementById('tanggal').value;if(!p){alert('Pasien wajib dipilih.');return false;}if(!d){alert('Dokter wajib dipilih.');return false;}if(!o){alert('Obat wajib dipilih.');return false;}if(!t){alert('Tanggal wajib diisi.');return false;}return true;}
document.getElementById('searchInput').addEventListener('keyup',function(){var f=this.value.toLowerCase(),rows=document.querySelectorAll('#dataTable tbody tr');rows.forEach(function(r){r.style.display=r.textContent.toLowerCase().includes(f)?'':'none';});});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
