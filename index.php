<?php
ob_start();
session_start();
include 'config/koneksi.php';
// Jika belum login, kembali ke login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}


$role = $_SESSION['role'];
$nama = $_SESSION['nama'];



// Redirect awal berdasarkan role
if (!isset($_GET['page'])) {
    if ($role === 'barista') {
        header("Location: index.php?page=overview");
        exit;
    } else {
        header("Location: index.php?page=dashboard");
        exit;
    }
}

?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/styles.css">
    <?php echo isset($styles) ? $styles : ''; ?>
</head>

<body>
    <div class="app-layout">

        <?php include 'component/menu.php'; ?>

        <div class="app-content">

            <!-- TOPBAR -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h4 class="mb-0">
                        <?php echo ucfirst($_GET['page'] ?? 'Dashboard'); ?>
                    </h4>
                </div>

            </header>

            <!-- PAGE CONTENT -->
            <main class="page-content">
                <?php
                $page = $_GET['page'] ?? 'dashboard';

                switch ($page) {

                    case 'dashboard':
                        if ($role !== 'admin') {
                            echo "<h3>Akses ditolak</h3>";
                            break;
                        }
                        include 'modules/dashboard.php';
                        break;

                    case 'overview':
                        if ($role !== 'barista') {
                            echo "<h3>Akses ditolak</h3>";
                            break;
                        }
                        include 'modules/overview.php';
                        break;

                    case 'orders':
                        include 'modules/pesanan.php';
                        break;

                    case 'orders_create':
                        if ($role !== 'kasir') {
                            echo "<h3>Akses ditolak</h3>";
                            break;
                        }
                        include 'modules/form_pesanan.php';
                        break;

                    case 'orders_bahan':
                        if ($role !== 'barista') {
                            echo "<h3>Akses ditolak</h3>";
                            break;
                        }
                        include 'modules/form_bahan_pesanan.php';
                        break;


                    case 'inventory':
                        // if ($role !== 'admin') {
                        //     echo "<h3>Akses ditolak</h3>";
                        //     break;
                        // }
                        include 'modules/inventory.php';
                        break;

                    default:
                        echo "<h3>Halaman tidak ditemukan</h3>";
                }

                ?>
            </main>

        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($salesLabels) ?>,
            datasets: [{
                label: 'Total Sales',
                data: <?= json_encode($salesValues) ?>,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });


    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($statusLabels) ?>,
            datasets: [{
                data: <?= json_encode($statusValues) ?>
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    new Chart(document.getElementById('menuChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($menuLabels) ?>,
            datasets: [{
                data: <?= json_encode($menuValues) ?>,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    ticks: {
                        autoSkip: false
                    }
                }
            }
        }
    });
</script>

<script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('active');
        document.querySelector('.content').classList.toggle('shift');
    }
</script>
<script>
    function tambahBahan() {
        let tabel = document.querySelector("#tabelBahan tbody");
        let row = tabel.rows[0].cloneNode(true);

        row.querySelectorAll("input").forEach(i => i.value = "");
        row.querySelector("select").selectedIndex = 0;

        tabel.appendChild(row);
    }

    function hapusBaris(btn) {
        let row = btn.closest("tr");
        let tabel = document.querySelector("#tabelBahan tbody");
        if (tabel.rows.length > 1) {
            row.remove();
        }
    }
</script>

<script>
    document.getElementById('add-row').addEventListener('click', function() {
        let wrapper = document.getElementById('bahan-wrapper');
        let row = wrapper.children[0].cloneNode(true);

        row.querySelectorAll('input').forEach(i => i.value = '');
        row.querySelectorAll('select').forEach(s => s.selectedIndex = 0);

        wrapper.appendChild(row);
    });

    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            let rows = document.querySelectorAll('#bahan-wrapper tr');
            if (rows.length > 1) {
                e.target.closest('tr').remove();
            }
        }
    });
</script>


</html>

<?php ob_end_flush(); ?>