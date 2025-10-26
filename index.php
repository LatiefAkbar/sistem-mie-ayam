<?php
// === Konfigurasi dasar ===
$harga_jual = 5000;
$modal_per_porsi = 3591;
$file_csv = __DIR__ . '/data_penjualan.csv'; // simpan di folder project

// === Jika file belum ada, buat header CSV ===
if (!file_exists($file_csv)) {
    $header = ["Tanggal", "Terjual", "Pemasukan", "Modal", "Keuntungan"];
    $file = fopen($file_csv, 'w');
    fputcsv($file, $header);
    fclose($file);
}

// === Tambah data baru ===
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['terjual'])) {
    $tanggal = date("d-m-Y");
    $terjual = (int) $_POST['terjual'];
    $pemasukan = $terjual * $harga_jual;
    $modal = $terjual * $modal_per_porsi;
    $keuntungan = $pemasukan - $modal;

    $data = [$tanggal, $terjual, $pemasukan, $modal, $keuntungan];

    $file = fopen($file_csv, 'a');
    fputcsv($file, $data);
    fclose($file);
}

// === Reset data ===
if (isset($_POST['reset'])) {
    if (file_exists($file_csv)) {
        unlink($file_csv);
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// === Baca data dari CSV ===
$data_penjualan = [];
if (file_exists($file_csv)) {
    $file = fopen($file_csv, 'r');
    while (($row = fgetcsv($file)) !== false) {
        $data_penjualan[] = $row;
    }
    fclose($file);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Catatan Keuntungan Mie Ayam</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #fafafa; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        h2 { color: #333; }
        input[type=number] { padding: 6px; width: 100px; }
        button { padding: 8px 14px; margin-left: 5px; cursor: pointer; }
        .form-row { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .reset { background-color: red; color: white; border: none; }
    </style>
</head>
<body>
    <h2>📊 Catatan Keuntungan Harian Mie Ayam</h2>

    <form method="POST" class="form-row">
        <label>Masukkan jumlah mangkuk terjual hari ini:</label>
        <input type="number" name="terjual" min="1" required>
        <button type="submit">Tambah Data</button>
        <button type="submit" name="reset" value="1" class="reset">Reset Semua</button>
    </form>

    <?php if (count($data_penjualan) > 1): ?>
        <table>
            <tr>
                <th>Tanggal</th>
                <th>Terjual</th>
                <th>Pemasukan (Rp)</th>
                <th>Modal (Rp)</th>
                <th>Keuntungan (Rp)</th>
            </tr>
            <?php
            $totalKeuntungan = 0;
            for ($i = 1; $i < count($data_penjualan); $i++):
                $row = $data_penjualan[$i];
                $totalKeuntungan += (int) $row[4];
            ?>
                <tr>
                    <td><?= $row[0]; ?></td>
                    <td><?= $row[1]; ?></td>
                    <td><?= number_format($row[2], 0, ',', '.'); ?></td>
                    <td><?= number_format($row[3], 0, ',', '.'); ?></td>
                    <td><?= number_format($row[4], 0, ',', '.'); ?></td>
                </tr>
            <?php endfor; ?>
            <tr style="background:#e8ffe8;">
                <td colspan="4"><b>Total Keuntungan</b></td>
                <td><b>Rp <?= number_format($totalKeuntungan, 0, ',', '.'); ?></b></td>
            </tr>
        </table>
    <?php else: ?>
        <p>Belum ada data penjualan.</p>
    <?php endif; ?>
</body>
</html>
