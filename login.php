<?php
session_start();
include 'config/koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; // ganti md5 jika DB pakai md5

    $query = mysqli_query($conn, "
        SELECT * FROM users 
        WHERE username='$username' 
        AND password='$password'
    ");

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $_SESSION['username'] = $data['username'];
        $_SESSION['nama']     = $data['nama'];
        $_SESSION['role']     = $data['role'];

        // 🔀 REDIRECT BERDASARKAN ROLE
        if ($data['role'] == 'barista') {
            header("Location: index.php?page=overview");
        } elseif ($data['role'] == 'kasir') {
            header("Location: index.php?page=orders");
        } else {
            header("Location: index.php");
        }

        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tree Resto & Coffee Bar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FONT BARU YANG LEBIH MENARIK -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Poppins:wght@400;500;600&family=Cormorant+Garamond:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* BACKGROUND GAMBAR + BLUR */
        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1670295879930-5b3f0e91df51?q=80&w=870&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
            background-size: cover;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Inter', sans-serif;
        }

        /* LAPISAN BLUR */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(0px);
            background: rgba(0, 0, 0, 0.25);
            z-index: 0;
        }

        /* CARD */
        .login-card {
            position: relative;
            z-index: 2;
            width: 380px;
            border-radius: 18px;

            /* --- GLASS + GRADASI HITAM LEMBUT --- */
            background: linear-gradient(to bottom,
                    rgba(88, 87, 87, 0.18),
                    /* putih transparan di atas */
                    rgba(0, 0, 0, 0.35)
                    /* hitam transparan lembut di bawah */
                );

            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);

            padding: 32px;

            /* SHADOW HITAM MEWAH */
            box-shadow: 0 18px 45px rgba(6, 23, 1, 0.55);

            border: 1px solid rgba(1, 46, 12, 0.3);
            /* garis kaca */
        }



        /* FONT JUDUL LEBIH MEWAH */
        h4 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 28px;
            letter-spacing: 0.5px;
            font-weight: 600;
            color: #3d8d42ff;
        }

        label,
        .form-control,
        .btn-green {
            font-family: 'Inter', sans-serif !important;
        }

        .btn-green {
            background: linear-gradient(to right, #0e210fff, #0f2e11ff);
            border: none;
            padding: 10px;
            color: white;
            font-size: 16px;
            border-radius: 8px;
        }

        .btn-green:hover {
            background: linear-gradient(to right, #031b04ff, #072008ff);
            color: #fff;
        }

        .form-control {
            border-radius: 8px;
        }

        .helper {
            font-size: 13px;
            color: #08230bff;
            font-family: 'Poppins', sans-serif;
        }

        .input-group-custom {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            margin-bottom: 20px;
        }

        .input-group-custom i {
            font-size: 20px;
            color: white;
            opacity: 0.9;
        }

        .input-group-custom input {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: white;
            font-size: 15px;
        }

        .input-group-custom input::placeholder {
            color: rgba(255, 255, 255, 0.65);
        }

        .input-success {
            color: #63e67c;
            /* warna ceklis hijau */
            font-size: 19px;
        }

        label {
            color: white !important;
        }

        .form-control {
            color: white !important;
            /* warna teks */
            background: rgba(255, 255, 255, 0.15) !important;
            /* kotak input tetap putih transparan */
            border: 1px solid rgba(255, 255, 255, 0.4) !important;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.85) !important;
            /* placeholder putih */
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h4 class="text-center mb-3">
            <strong>Tree Resto & Coffee Bar</strong>
        </h4>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

            <input type="password" name="password" class="form-control mb-4" placeholder="Password" required>

            <button type="submit" name="login" class="btn btn-green w-100">
                Login
            </button>
        </form>
    </div>

</body>

</html>