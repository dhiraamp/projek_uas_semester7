<?php

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'barista') {
    header("Location: login.php");
    exit;
}

$pesanan = mysqli_query($conn, "
  SELECT 
    p.*,
    u.nama,
    TIMESTAMPDIFF(MINUTE, p.tanggal, NOW()) AS wait_minutes
  FROM pesanan p
  INNER JOIN members u
    ON p.member_id = u.member_id
  WHERE p.tanggal IS NOT NULL
  ORDER BY p.pesanan_id DESC
  LIMIT 6
");

?>

<!-- CARD -->
<div class="card-custom">
    <h6 class="mb-3">Current Order Queue</h6>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Wait Time</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($pesanan && mysqli_num_rows($pesanan) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($pesanan)): ?>
                    <tr>
                        <td>#<?= $row['pesanan_id'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td>
                            <?php if ($row['status'] == 'new'): ?>
                                <span class="badge-delayed">New</span>
                            <?php elseif ($row['status'] == 'in_progress'): ?>
                                <span class="badge-brewing">In Progress</span>
                            <?php elseif ($row['status'] == 'done'): ?>
                                <span class="badge-ready">Done</span>
                            <?php elseif ($row['status'] == 'cancelled'): ?>
                                <span class="badge-cancel">Cancelled</span>
                            <?php else: ?>
                                <span class="badge-delayed">Unknown</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php
                            if ($row['status'] == 'done') {
                                echo "Selesai";
                            } elseif ($row['status'] == 'cancelled') {
                                echo "Dibatalkan";
                            } else {
                                echo $row['wait_minutes'] . " min";
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No orders available
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>