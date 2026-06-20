<?php
require_once __DIR__ . '/config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: admin/dashboard.php');
    exit;
}

$error = '';

// Process login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tabel_admin WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch();

        // PRD: SHA-256 hash verification
        $hashedPassword = hash('sha256', $password);

        if ($admin && $admin['password'] === $hashedPassword) {
            $_SESSION['admin_id']       = $admin['id_admin'] ?? $admin['id'] ?? null;
            $_SESSION['admin_username'] = $admin['username'];
            $_SESSION['admin_nama']     = $admin['nama_admin'] ?? $admin['nama'] ?? $admin['username'];
            header('Location: admin/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$page_title = 'Login - Kliknik Sehat Walafiat';
$base_url   = '';
require_once __DIR__ . '/includes/header.php';
?>
<div class="gradient-bg"></div>

<div class="login-wrapper">
    <div class="glass-card login-card">
        <!-- Animated Logo SVG -->
        <img src="assets/icons/icon-klinik.jpeg" alt="Logo Klinik" class="login-logo">

        <h1 class="login-title">Kliknik</h1>
        <p class="login-subtitle">Sehat Walafiat &mdash; Sistem Rekam Medis</p>

        <!-- Alert -->
        <?php if ($error): ?>
            <div class="alert-msg error" style="display:block;" data-auto-dismiss>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form id="loginForm" method="POST" action="index.php" novalidate>
            <div class="input-group-icon">
                <input type="text" id="username" name="username" placeholder="Username" autocomplete="username" autofocus>
                <img src="assets/icons/icon-user.png" alt="" class="input-icon">
            </div>

            <div class="input-group-icon">
                <input type="password" id="password" name="password" placeholder="Password" autocomplete="current-password">
                <img src="assets/icons/icon-password.png" alt="" class="input-icon icon-lock-rotate">
            </div>

            <button type="submit" class="btn-primary-glow">
                <span class="spinner"></span>
                <span class="btn-text">Masuk</span>
                <span class="btn-loading-text">Mengautentikasi...</span>
            </button>
        </form>

        <p style="margin-top:1.5rem; font-size:0.75rem; color: var(--slate-500);">
            &copy; <?= date('Y') ?> Kliknik - Sehat Walafiat
        </p>
    </div>
</div>

<!-- Hidden alert container for JS validation -->
<div id="loginAlert" class="alert-msg error"></div>

<!-- Bootstrap + Custom JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/animation.js"></script>
</body>
</html>
