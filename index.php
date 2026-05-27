<?php
session_start();
include('./koneksi.php');

$listBahan = $bahan->fetchAllBahan();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bahan_id = $_POST['bahan_id'] ?? false;
    $porsi = $_POST['porsi'] ?? false;
    if (!empty($bahan_id) && !empty($porsi)) {
        $cekData = $keranjang->findDataByFId($bahan_id);
        if ($cekData) {
            $newPorsi = $cekData['porsi'] + $porsi;
            $keranjang->updatePorsi($cekData['id'],  $newPorsi);
        } else {
            $keranjang->create($bahan_id, $porsi);
        }
        $_SESSION['success'] = "Bahan berhasil Dituangkan!";
        header('Location: /');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $namaToko ?></title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f7f9fa; color: #333; padding: 30px; }
        .container { max-width: 1100px; margin: 0 auto; }
        .header-area { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        h1 { color: #2c3e50; font-size: 24px; }
        .btn-cart-nav { display: inline-flex; align-items: center; background-color: #2980b9; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; transition: background 0.2s; }
        .btn-cart-nav:hover { background-color: #3498db; }
        .alert { padding: 15px; background-color: #2ecc71; color: white; border-radius: 5px; margin-bottom: 20px; font-weight: 5px; }
        .table-container { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #2c3e50; color: white; padding: 15px; font-weight: 600; }
        td { padding: 15px; border-bottom: 1px solid #eeeeee; vertical-align: middle; }
        tr:hover { background-color: #fcfcfc; }
        .badge { display: inline-block; padding: 4px 8px; background: #e1f5fe; color: #0288d1; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .form-beli { display: flex; align-items: center; gap: 10px; }
        .porsi-input { width: 60px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; text-align: center; }
        .btn-submit { background-color: #27ae60; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; font-weight: bold; transition: background 0.2s; }
        .btn-submit:hover { background-color: #2ecc71; }
        .harga { font-weight: bold; color: #e67e22; }
    </style>
</head>
<body>

<div class="container">

    <div class="header-area">
        <h1><?= $namaToko ?></h1>
        <a href="keranjang.php" class="btn-cart-nav">Lihat Keranjang &rarr;</a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert" id="success-msg"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Jenis</th>
                    <th style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($listBahan as $b): ?>
                <tr>
                    <td style="font-weight: 500; color: #2c3e50;"><?= htmlspecialchars($b['nama']) ?></td>
                    <td class="harga">Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                    <td style="color: #7f8c8d; font-size: 14px; max-width: 400px;"><?= htmlspecialchars($b['deskripsi']) ?></td>
                    <td><span class="badge"><?= htmlspecialchars($b['jenis']) ?></span></td>
                    <td>
                        <form action="" method="POST" class="form-beli">
                            <input type="hidden" name="bahan_id" value="<?= $b['id'] ?>">
                            <input type="number" name="porsi" class="porsi-input" value="1" min="1">
                            <button type="submit" class="btn-submit">+ Keranjang</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>