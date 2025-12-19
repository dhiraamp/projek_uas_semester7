<?php
// ==========================
// SUMMARY
// ==========================
$totalOrders = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) total FROM pesanan
"))['total'];

$totalCustomers = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) total FROM members
"))['total'];

$totalSales = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(total_harga) total FROM pesanan WHERE status='done'
"))['total'] ?? 0;


// ==========================
// ORDER BY STATUS
// ==========================
$statusData = mysqli_query($conn, "
    SELECT status, COUNT(*) total
    FROM pesanan
    GROUP BY status
");

// ==========================
// SALES TREND (LAST 7 DAYS)
// ==========================
$salesTrend = mysqli_query($conn, "
    SELECT DATE(tanggal) tgl, SUM(total_harga) total
    FROM pesanan
    WHERE status='done'
    AND tanggal >= CURDATE() - INTERVAL 7 DAY
    GROUP BY DATE(tanggal)
    ORDER BY tgl
");

// ==========================
// LOW STOCK ALERT
// ==========================
$lowStock = mysqli_query($conn, "
    SELECT nama_bahan, jumlah, satuan
    FROM stok_bahan
    WHERE jumlah <= minimum_stock
    ORDER BY jumlah ASC
");

// ==========================
// RECENT ORDERS
// ==========================
$recentOrders = mysqli_query($conn, "
    SELECT p.pesanan_id, m.nama, p.status
    FROM pesanan p
    JOIN members m ON p.member_id = m.member_id
    ORDER BY p.pesanan_id DESC
    LIMIT 5
");


$salesLabels = [];
$salesValues = [];

$trend = mysqli_query($conn, "
    SELECT DATE(tanggal) tgl, SUM(total_harga) total
    FROM pesanan
    WHERE status='done'
    AND tanggal >= CURDATE() - INTERVAL 6 DAY
    GROUP BY DATE(tanggal)
    ORDER BY tgl
");

while ($t = mysqli_fetch_assoc($trend)) {
    $salesLabels[] = $t['tgl'];
    $salesValues[] = $t['total'];
}


$statusLabels = [];
$statusValues = [];

$q = mysqli_query($conn, "
    SELECT status, COUNT(*) total
    FROM pesanan
    GROUP BY status
");

while ($s = mysqli_fetch_assoc($q)) {
    $statusLabels[] = ucfirst($s['status']);
    $statusValues[] = $s['total'];
}


$menuLabels = [];
$menuValues = [];

$menu = mysqli_query($conn, "
    SELECT b.nama_bahan, SUM(p.jumlah_pakai) total
    FROM penggunaan_bahan p
    JOIN stok_bahan b ON p.bahan_id = b.bahan_id
    GROUP BY b.bahan_id
    ORDER BY total DESC
    LIMIT 5
");

while ($m = mysqli_fetch_assoc($menu)) {
    $menuLabels[] = $m['nama_bahan'];
    $menuValues[] = $m['total'];
}
?>
<div class="dashboard">

    <!-- SUMMARY -->
    <div class="summary">
        <div class="card">
            <h4>Total Orders</h4>
            <b><?= number_format($totalOrders) ?></b>
        </div>
        <div class="card">
            <h4>Customers</h4>
            <b><?= number_format($totalCustomers) ?></b>
        </div>
        <div class="card">
            <h4>Total Sales</h4>
            <b>Rp <?= number_format($totalSales, 0, ',', '.') ?></b>
        </div>
    </div>


    <!-- RECENT ORDERS -->
    <div class="box mt-20 mb-20">
        <h4>Recent Orders</h4>
        <table class="table table-striped">
            <?php while ($r = mysqli_fetch_assoc($recentOrders)): ?>
                <tr>
                    <td>#<?= $r['pesanan_id'] ?></td>
                    <td><?= $r['nama'] ?></td>
                    <td><?= ucfirst($r['status']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- GRID -->
    <div class="dashboard-grid">
        <!-- ORDER STATUS -->
        <div class="box">
            <h4>Order Status</h4>
            <div class="chart-wrapper">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- SALES TREND -->
        <div class="box">
            <h4>Sales (Last 7 Days)</h4>
            <canvas id="salesChart"></canvas>
        </div>

    </div>


    <!-- LOW STOCK -->
    <div class="box">
        <h4>Top Ingredients Used</h4>
        <canvas id="menuChart"></canvas>
    </div>



</div>