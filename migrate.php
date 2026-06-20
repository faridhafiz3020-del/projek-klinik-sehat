<?php
require_once __DIR__ . '/config/database.php';

echo "<h2>Database Migration - Klinik Sehat Walafiat</h2><pre>";

try {
    // 1. Update tabel_obat - add missing columns
    $cols = $pdo->query("SHOW COLUMNS FROM tabel_obat")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('kategori', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_obat ADD COLUMN kategori varchar(50) NULL");
        echo "✅ Added 'kategori' to tabel_obat\n";
    } else {
        echo "⏭️ 'kategori' already exists in tabel_obat\n";
    }
    
    if (!in_array('stok', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_obat ADD COLUMN stok int DEFAULT 0");
        echo "✅ Added 'stok' to tabel_obat\n";
    } else {
        echo "⏭️ 'stok' already exists in tabel_obat\n";
    }
    
    if (!in_array('satuan', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_obat ADD COLUMN satuan varchar(20) NULL");
        echo "✅ Added 'satuan' to tabel_obat\n";
    } else {
        echo "⏭️ 'satuan' already exists in tabel_obat\n";
    }
    
    if (!in_array('harga', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_obat ADD COLUMN harga decimal(10,2) DEFAULT 0.00");
        echo "✅ Added 'harga' to tabel_obat\n";
    } else {
        echo "⏭️ 'harga' already exists in tabel_obat\n";
    }

    // 2. Update tabel_rekam_medis
    $cols = $pdo->query("SHOW COLUMNS FROM tabel_rekam_medis")->fetchAll(PDO::FETCH_COLUMN);
    
    if (in_array('tanggal_obat', $cols, true) && !in_array('tanggal', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_rekam_medis CHANGE COLUMN tanggal_obat tanggal date NOT NULL");
        echo "✅ Renamed 'tanggal_obat' to 'tanggal' in tabel_rekam_medis\n";
    } else {
        echo "⏭️ 'tanggal' column OK in tabel_rekam_medis\n";
    }
    
    if (!in_array('tindakan', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_rekam_medis ADD COLUMN tindakan text NULL");
        echo "✅ Added 'tindakan' to tabel_rekam_medis\n";
    } else {
        echo "⏭️ 'tindakan' already exists in tabel_rekam_medis\n";
    }

    // 3. Update tabel_pasien
    $cols = $pdo->query("SHOW COLUMNS FROM tabel_pasien")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('no_telepon', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_pasien ADD COLUMN no_telepon varchar(20) NULL");
        echo "✅ Added 'no_telepon' to tabel_pasien\n";
    } else {
        echo "⏭️ 'no_telepon' already exists in tabel_pasien\n";
    }

    // 4. Update tabel_dokter
    $cols = $pdo->query("SHOW COLUMNS FROM tabel_dokter")->fetchAll(PDO::FETCH_COLUMN);
    
    if (!in_array('no_telepon', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_dokter ADD COLUMN no_telepon varchar(20) NULL");
        echo "✅ Added 'no_telepon' to tabel_dokter\n";
    } else {
        echo "⏭️ 'no_telepon' already exists in tabel_dokter\n";
    }
    if (!in_array('email', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_dokter ADD COLUMN email varchar(100) NULL");
        echo "✅ Added 'email' to tabel_dokter\n";
    } else {
        echo "⏭️ 'email' already exists in tabel_dokter\n";
    }
    if (!in_array('alamat', $cols, true)) {
        $pdo->exec("ALTER TABLE tabel_dokter ADD COLUMN alamat text NULL");
        echo "✅ Added 'alamat' to tabel_dokter\n";
    } else {
        echo "⏭️ 'alamat' already exists in tabel_dokter\n";
    }

    echo "\n🎉 Database migration completed successfully!\n";
    echo "\n⚠️ PENTING: Hapus file migrate.php ini setelah selesai digunakan.\n";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "</pre>";
