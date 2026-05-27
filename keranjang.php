<?php
session_start();
include('./koneksi.php');

// Proses Aksi Form (Update Porsi, Hapus Satuan, atau Nuke Semua)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    // 1. Fitur Update Porsi
    if ($action === 'update_porsi') {
        $keranjang_id = $_POST['keranjang_id'] ?? false;
        $new_porsi = $_POST['porsi'] ?? false;
        
        if ($keranjang_id && $new_porsi > 0) {
            $keranjang->updatePorsi($keranjang_id, $new_porsi);
            $_SESSION['success'] = "Porsi berhasil diperbarui!";
        }
        header('Location: keranjang.php');
        exit();
    }

    // 2. Fitur Hapus Item Tertentu
    if ($action === 'hapus_item') {
        $keranjang_id = $_POST['keranjang_id'] ?? false;
        if ($keranjang_id) {
            $keranjang->destroy($keranjang_id);
            $_SESSION['success'] = "Bahan berhasil dihapus dari keranjang!";
        }
        header('Location: keranjang.php');
        exit();
    }

    // 3. Fitur Nuke (Hapus Semua)
    if ($action === 'nuke_semua') {
        $keranjang->nuke();
        $_SESSION['success'] = "Semua isi keranjang berhasil dikosongkan!";
        header('Location: keranjang.php');
        exit();
    }
}

// Ambil data terbaru dari keranjang
$listKeranjang = $keranjang->fetchAllData();

// Hitung total harga keseluruhan
$grandTotal = 0;
foreach ($listKeranjang as $item) {
    $grandTotal += $item['total_harga'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - <?= $namaToko ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .alert { padding: 10px; background-color: #4CAF50; color: white; margin-bottom: 15px; }
        .btn-danger { background-color: #f44336; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .btn-nuke { background-color: #ff9800; color: white; border: none; padding: 10px 15px; cursor: pointer; font-weight: bold; }
        .input-porsi { width: 50px; text-align: center; }
        .action-container { margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
        .nav-link { text-decoration: none; color: #2196F3; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Keranjang Racikan Jamu</h2>
    <a href="/" class="nav-link">&larr; Kembali Pilih Bahan</a>
    <br><br>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (empty($listKeranjang)): ?>
        <p><em>Keranjang Anda masih kosong. Silakan pilih bahan terlebih dahulu di halaman utama.</em></p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nama Bahan</th>
                    <th>Jenis</th>
                    <th>Harga Satuan</th>
                    <th>Porsi</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listKeranjang as $k): ?>
                <tr>
                    <td><?= htmlspecialchars($k['nama']) ?></td>
                    <td><?= htmlspecialchars($k['jenis']) ?></td>
                    <td>Rp <?= number_format($k['harga'], 0, ',', '.') ?></td>
                    <td>
                        <form action="keranjang.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="update_porsi">
                            <input type="hidden" name="keranjang_id" value="<?= $k['keranjang_id'] ?>">
                            <input type="number" name="porsi" class="input-porsi" value="<?= $k['porsi'] ?>" min="1" onchange="this.form.submit()">
                        </form>
                    </td>
                    <td>Rp <?= number_format($k['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <form action="keranjang.php" method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="hapus_item">
                            <input type="hidden" name="keranjang_id" value="<?= $k['keranjang_id'] ?>">
                            <button type="submit" class="btn-danger" onclick="return confirm('Hapus bahan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <tr style="font-weight: bold; background-color: #f9f9f9;">
                    <td colspan="4" style="text-align: right;">Total Keseluruhan:</td>
                    <td colspan="2">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="action-container">
            <form action="keranjang.php" method="POST">
                <input type="hidden" name="action" value="nuke_semua">
                <button type="submit" class="btn-nuke" onclick="return confirm('Apakah Anda yakin ingin membayar?')">Bayar</button>
            </form>
        </div>
    <?php endif; ?>

</body>
</html>