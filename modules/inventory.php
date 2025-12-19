<?php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

/* ==========================
   INVENTORY = STOK BAHAN
========================== */
$stok = mysqli_query($conn, "
    SELECT nama_bahan, jumlah, satuan, tgl_update
    FROM stok_bahan
    ORDER BY nama_bahan ASC
");


/* ==========================
   TAMBAH / RESTOCK BAHAN (ADMIN)
========================== */
if ($role === 'admin' && isset($_POST['tambah_stok'])) {
    $bahan_id = $_POST['bahan_id'];
    $jumlah_tambah = (float) $_POST['jumlah'];

    if ($jumlah_tambah > 0) {
        mysqli_query($conn, "
            UPDATE stok_bahan
            SET jumlah = jumlah + $jumlah_tambah,
                tgl_update = NOW()
            WHERE bahan_id = '$bahan_id'
        ");

        $_SESSION['alert'] = [
            'type' => 'success',
            'msg'  => 'Stok bahan berhasil ditambahkan'
        ];
    } else {
        $_SESSION['alert'] = [
            'type' => 'warning',
            'msg'  => 'Jumlah tambah harus lebih dari 0'
        ];
    }

    header("Location: index.php?page=inventory");
    exit;
}

$stok = mysqli_query($conn, "
    SELECT bahan_id, nama_bahan, jumlah, satuan, tgl_update
    FROM stok_bahan
    ORDER BY nama_bahan ASC
");


?>

<?php if (isset($_SESSION['alert'])): ?>
    <div class="alert alert-<?= $_SESSION['alert']['type'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['alert']['msg'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['alert']); ?>
<?php endif; ?>
<div class="box">
    <h5 class="mb-3">Stok Bahan (Inventory)</h5>
    <?php if ($role === 'admin'): ?>
        <div class="card mb-4">
            <div class="card-body">
                <h6 class="mb-3">Tambah / Restock Bahan</h6>

                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Bahan</label>
                        <select name="bahan_id" class="form-select" required>
                            <option value="">-- Pilih Bahan --</option>
                            <?php
                            $list = mysqli_query($conn, "SELECT bahan_id, nama_bahan, satuan FROM stok_bahan");
                            while ($b = mysqli_fetch_assoc($list)) {
                                echo "<option value='{$b['bahan_id']}'>
                                {$b['nama_bahan']} ({$b['satuan']})
                              </option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jumlah Tambah</label>
                        <input type="number" step="0.01" name="jumlah" class="form-control" required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button name="tambah_stok" class="btn btn-success w-100">
                            Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>


    <table class="table table-bordered table-striped inventory-table">
        <thead>
            <tr>
                <th>Nama Bahan</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Terakhir Update</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($stok) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($stok)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama_bahan']) ?></td>
                        <td><?= $row['jumlah'] ?></td>
                        <td><?= $row['satuan'] ?></td>
                        <td><?= $row['tgl_update'] ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Data stok bahan belum tersedia
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>