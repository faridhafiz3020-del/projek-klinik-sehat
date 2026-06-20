<?php
require_once __DIR__ . '/../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session protection (PRD 4.2)
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit;
}

$base_url = '../';
$page_title = 'Dashboard - Kliknik Sehat Walafiat';

// --- Statistics (COUNT queries) ---
$totalPasien = (int) $pdo->query("SELECT COUNT(*) FROM tabel_pasien")->fetchColumn();
$totalDokter = (int) $pdo->query("SELECT COUNT(*) FROM tabel_dokter")->fetchColumn();
$totalObat   = (int) $pdo->query("SELECT COUNT(*) FROM tabel_obat")->fetchColumn();
$totalRekam  = (int) $pdo->query("SELECT COUNT(*) FROM tabel_rekam_medis")->fetchColumn();

// --- Patient visits per month (current year) ---
$year       = date('Y');
$monthNames = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
$visits     = array_fill(0, 12, 0);

// Detect the date column name dynamically
$dateCol = 'tanggal';
$cols = $pdo->query("SHOW COLUMNS FROM tabel_rekam_medis")->fetchAll(PDO::FETCH_COLUMN);
$possibleDateCols = ['tanggal','tanggal_periksa','tgl','created_at','tgl_periksa','tanggal_kunjungan'];
foreach ($possibleDateCols as $c) {
    if (in_array($c, $cols, true)) {
        $dateCol = $c;
        break;
    }
}

try {
    $trendStmt = $pdo->prepare(
        "SELECT MONTH($dateCol) AS m, COUNT(*) AS cnt
         FROM tabel_rekam_medis
         WHERE YEAR($dateCol) = :year
         GROUP BY MONTH($dateCol)"
    );
    $trendStmt->execute([':year' => $year]);
    foreach ($trendStmt->fetchAll() as $row) {
        $visits[(int)$row['m'] - 1] = (int)$row['cnt'];
    }
} catch (PDOException $e) {
    // If the date column query fails, keep zeros
}

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar.php';
?>
<div class="main-content">
    <!-- Top Navbar -->
    <div class="top-navbar">
        <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
            </svg>
        </button>

        <div class="search-box">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <input type="text" placeholder="Cari pasien, dokter, obat...">
        </div>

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

    <!-- Page Content -->
    <div class="page-content">
        <div class="page-header">
            <h1>Dashboard</h1>
            <p>Ringkasan data klinik - <?= $year ?></p>
        </div>

        <!-- Stat Cards -->
        <div class="stat-cards">
            <div class="glass-card-sm stat-card emerald">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>
                <div class="stat-card-value" data-count="<?= $totalPasien ?>">0</div>
                <div class="stat-card-label">Total Pasien</div>
            </div>

            <div class="glass-card-sm stat-card cyan">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                    </svg>
                </div>
                <div class="stat-card-value" data-count="<?= $totalDokter ?>">0</div>
                <div class="stat-card-label">Total Dokter</div>
            </div>

            <div class="glass-card-sm stat-card amber">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/>
                    </svg>
                </div>
                <div class="stat-card-value" data-count="<?= $totalObat ?>">0</div>
                <div class="stat-card-label">Total Obat</div>
            </div>

            <div class="glass-card-sm stat-card violet">
                <div class="stat-card-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                </div>
                <div class="stat-card-value" data-count="<?= $totalRekam ?>">0</div>
                <div class="stat-card-label">Rekam Medis</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-section">
            <div class="glass-card-sm chart-container">
                <h3>Tren Kunjungan Pasien - <?= $year ?></h3>
                <canvas id="patientTrendChart"
                        data-months='<?= json_encode($monthNames) ?>'
                        data-visits='<?= json_encode($visits) ?>'></canvas>
            </div>

            <div class="glass-card-sm chart-container">
                <h3>Distribusi Data</h3>
                <canvas id="distributionChart"
                        data-labels='<?= json_encode(['Dokter','Pasien','Obat','Rekam Medis']) ?>'
                        data-values='<?= json_encode([$totalDokter,$totalPasien,$totalObat,$totalRekam]) ?>'></canvas>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
