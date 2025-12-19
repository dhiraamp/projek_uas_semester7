<?php
/* ==========================
   HANDLE CRUD ACTION
========================== */

// CREATE
if (isset($_POST['create_pesanan'])) {
    $member_id   = $_POST['member_id'];
    $total_harga = $_POST['total_harga'];
    $status      = $_POST['status'];

    mysqli_query($conn, "
        INSERT INTO pesanan (member_id, tanggal, total_harga, status)
        VALUES ('$member_id', NOW(), '$total_harga', '$status')
    ");

    $_SESSION['alert'] = [
        'type' => 'success',
        'msg'  => 'Pesanan berhasil ditambahkan'
    ];

    header("Location: index.php?page=orders");
    exit;
}

if (isset($_POST['update_status'])) {

    $pesanan_id = $_POST['pesanan_id'];
    $status_baru = $_POST['status'];

    // ambil status lama
    $q = mysqli_query($conn, "
        SELECT status FROM pesanan WHERE pesanan_id = $pesanan_id
    ");
    $old = mysqli_fetch_assoc($q)['status'];

    // jika dari new → in_progress → potong stok
    if ($old == 'new' && $status_baru == 'in_progress') {
        $bahan = mysqli_query($conn, "
            SELECT bahan_id, jumlah_pakai 
            FROM penggunaan_bahan 
            WHERE pesanan_id = $pesanan_id
        ");

        while ($b = mysqli_fetch_assoc($bahan)) {
            mysqli_query($conn, "
                UPDATE stok_bahan
                SET jumlah = jumlah - {$b['jumlah_pakai']}
                WHERE bahan_id = {$b['bahan_id']}
            ");
        }
    }

    // jika dibatalkan → rollback stok
    if ($old == 'in_progress' && $status_baru == 'cancelled') {
        $bahan = mysqli_query($conn, "
            SELECT bahan_id, jumlah_pakai 
            FROM penggunaan_bahan 
            WHERE pesanan_id = $pesanan_id
        ");

        while ($b = mysqli_fetch_assoc($bahan)) {
            mysqli_query($conn, "
                UPDATE stok_bahan
                SET jumlah = jumlah + {$b['jumlah_pakai']}
                WHERE bahan_id = {$b['bahan_id']}
            ");
        }
    }

    mysqli_query($conn, "
        UPDATE pesanan 
        SET status = '$status_baru'
        WHERE pesanan_id = $pesanan_id
    ");

    $_SESSION['alert'] = [
        'type' => 'success',
        'msg'  => 'Status pesanan berhasil diperbarui'
    ];

    header("Location: index.php?page=orders");
    exit;
}


// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM pesanan WHERE pesanan_id = '$id'");

    $_SESSION['alert'] = [
        'type' => 'danger',
        'msg'  => 'Pesanan berhasil dihapus'
    ];

    header("Location: index.php?page=orders");
    exit;
}

/* ==========================
   TOTAL PESANAN HARI INI
========================== */
$q1 = mysqli_query($conn, "
    SELECT COUNT(*) AS total_pesanan
    FROM pesanan
    WHERE DATE(tanggal) = CURDATE()
");
$total_pesanan = mysqli_fetch_assoc($q1)['total_pesanan'] ?? 0;

/* ==========================
   TOTAL OMZET HARI INI
========================== */
$q2 = mysqli_query($conn, "
    SELECT SUM(total_harga) AS total_omzet
    FROM pesanan
    WHERE DATE(tanggal) = CURDATE()
");
$total_omzet = mysqli_fetch_assoc($q2)['total_omzet'] ?? 0;

/* ==========================
   LIST PESANAN
========================== */
$q3 = mysqli_query($conn, "
    SELECT 
        p.*,
        m.nama,
        m.nomor_hp
    FROM pesanan p
    JOIN members m ON p.member_id = m.member_id
    ORDER BY p.pesanan_id DESC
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
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Daftar Pesanan</h4>

        <?php if ($role === 'kasir'): ?>
            <a href="index.php?page=orders_create" class="btn btn-primary">
                + Tambah Pesanan
            </a>
        <?php endif; ?>

    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Pembeli</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($q3)) { ?>
                <!-- ROW PESANAN -->
                <tr>
                    <td><?= $row['pesanan_id'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['tanggal'] ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>

                    <td>
                        <form method="POST" class="d-flex gap-2">
                            <input type="hidden" name="pesanan_id" value="<?= $row['pesanan_id'] ?>">
                            <select name="status" class="form-select form-select-sm">
                                <option value="new" <?= $row['status'] == 'new' ? 'selected' : '' ?>>New</option>
                                <option value="in_progress" <?= $row['status'] == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                <option value="done" <?= $row['status'] == 'done' ? 'selected' : '' ?>>Done</option>
                                <option value="cancelled" <?= $row['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                            <button name="update_status" class="btn btn-sm btn-success">
                                Update
                            </button>
                        </form>
                    </td>

                    <td>
                        <?php if ($role === 'barista'): ?>
                            <a href="index.php?page=orders_bahan&id=<?= $row['pesanan_id'] ?>"
                                class="btn btn-sm btn-warning">
                                Input Bahan
                            </a>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($role === 'admin'): ?>
                            <a href="index.php?page=orders&delete=<?= $row['pesanan_id'] ?>"
                                onclick="return confirm('Hapus pesanan ini?')"
                                class="btn btn-sm btn-danger">
                                Hapus
                            </a>
                        <?php endif; ?>
                    </td>
                </tr>

                <!-- SUB TABLE BAHAN -->
                <tr class="bg-light">
                    <td colspan="7">
                        <?php
                        $detail = mysqli_query($conn, "
                SELECT 
                    sb.nama_bahan,
                    pb.jumlah_pakai,
                    sb.satuan
                FROM penggunaan_bahan pb
                JOIN stok_bahan sb ON pb.bahan_id = sb.bahan_id
                WHERE pb.pesanan_id = {$row['pesanan_id']}
            ");
                        ?>

                        <?php if (mysqli_num_rows($detail) > 0): ?>
                            <strong>Bahan Digunakan:</strong>
                            <ul class="mb-0">
                                <?php while ($d = mysqli_fetch_assoc($detail)) { ?>
                                    <li>
                                        <?= $d['nama_bahan'] ?> :
                                        <?= $d['jumlah_pakai'] . ' ' . $d['satuan'] ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php else: ?>
                            <em class="text-muted">Belum ada bahan dicatat</em>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php } ?>
        </tbody>

    </table>
</div>