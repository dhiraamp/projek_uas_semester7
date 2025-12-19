<?php
$pesanan_id = $_GET['id'] ?? null;
if (!$pesanan_id) {
    die("Pesanan tidak valid");
}
if (isset($_POST['simpan_bahan'])) {

    $bahan_ids = $_POST['bahan_id'];
    $jumlahs   = $_POST['jumlah_pakai'];

    foreach ($bahan_ids as $i => $bahan_id) {

        $jumlah = (float) $jumlahs[$i];
        if ($jumlah <= 0) continue;

        $cek = mysqli_query($conn, "
            SELECT jumlah FROM stok_bahan
            WHERE bahan_id = '$bahan_id'
        ");

        if (mysqli_num_rows($cek) == 0) continue;

        $stok = mysqli_fetch_assoc($cek);
        if ($jumlah > $stok['jumlah']) continue;

        mysqli_query($conn, "
            INSERT INTO penggunaan_bahan
            (pesanan_id, bahan_id, jumlah_pakai)
            VALUES ('$pesanan_id', '$bahan_id', '$jumlah')
        ");

        mysqli_query($conn, "
            UPDATE stok_bahan
            SET jumlah = jumlah - $jumlah
            WHERE bahan_id = '$bahan_id'
        ");
    }

    mysqli_query($conn, "
        UPDATE pesanan
        SET status = 'in_progress'
        WHERE pesanan_id = '$pesanan_id'
    ");

    echo "<script>
        alert('Semua bahan berhasil dicatat');
        window.location.href = 'index.php?page=orders';
    </script>";
    exit;
}



$bahan = mysqli_query($conn, "
SELECT bahan_id, nama_bahan, jumlah, satuan
FROM stok_bahan
ORDER BY nama_bahan
");
?>

<form method="POST">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Bahan</th>
                <th>Jumlah Pakai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="bahan-wrapper">
            <tr>
                <td>
                    <select name="bahan_id[]" class="form-control" required>
                        <option value="">-- Pilih Bahan --</option>
                        <?php
                        mysqli_data_seek($bahan, 0);
                        while ($row = mysqli_fetch_assoc($bahan)) {
                            echo "<option value='{$row['bahan_id']}'>
                                {$row['nama_bahan']} ({$row['jumlah']} {$row['satuan']})
                            </option>";
                        }
                        ?>
                    </select>
                </td>
                <td>
                    <input type="number" step="0.01" name="jumlah_pakai[]" class="form-control" required>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm remove-row">
                        Hapus
                    </button>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="d-flex gap-2 align-items-center mb-3">
        <button type="button" id="add-row" class="btn btn-secondary">
            + Tambah Bahan
        </button>

        <button name="simpan_bahan" class="btn btn-success">
            Simpan Semua
        </button>
    </div>

</form>