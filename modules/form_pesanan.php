<?php
if (isset($_POST['simpan_pesanan'])) {

    $nama        = trim($_POST['nama']);
    $no_hp       = trim($_POST['no_hp']);
    $total_harga = $_POST['total_harga'];

    // 1. CEK / AUTO REGISTER MEMBER
    $cek = mysqli_query($conn, "
        SELECT member_id FROM members WHERE nomor_hp = '$no_hp'
    ");

    if (mysqli_num_rows($cek) > 0) {
        $member = mysqli_fetch_assoc($cek);
        $member_id = $member['member_id'];
    } else {
        mysqli_query($conn, "
            INSERT INTO members (nama, nomor_hp)
            VALUES ('$nama', '$no_hp')
        ");
        $member_id = mysqli_insert_id($conn);
    }

    // 2. SIMPAN PESANAN (STATUS NEW)
    mysqli_query($conn, "
        INSERT INTO pesanan (member_id, tanggal, total_harga, status)
        VALUES ('$member_id', NOW(), '$total_harga', 'new')
    ");

    echo "<script>
        alert('Pesanan berhasil dibuat');
        window.location.href='index.php?page=orders';
    </script>";
    exit;
}

?>

<div class="box">
    <h4>Tambah Pesanan</h4>

    <form method="POST" class="row g-3">

        <div class="col-md-4">
            <label>Nomor HP</label>
            <input type="text" name="no_hp" class="form-control" required>
        </div>

        <div class="col-md-4">
            <label>Nama Pembeli</label>
            <input type="text" name="nama" class="form-control"
                placeholder="Isi jika belum member">
        </div>

        <div class="col-md-4">
            <label>Total Harga</label>
            <input type="number" name="total_harga" class="form-control" required>
        </div>

        <div class="col-12 d-flex gap-2 mt-3">
            <button type="submit" name="simpan_pesanan" class="btn btn-success">
                Simpan Pesanan
            </button>
            <a href="index.php?page=orders" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </form>
</div>