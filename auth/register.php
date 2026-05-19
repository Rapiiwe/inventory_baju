<?php
$error = '';
$success = '';

// Proteksi jika user sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: index.php?page=dashboard");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if (!$username || !$password || !$confirm) {
        $error = "Semua field wajib diisi!";
    } elseif ($password !== $confirm) {
        $error = "Konfirmasi password tidak sama!";
    } else {

        // Cek username sudah ada atau belum
        $stmt = $koneksi->prepare(
            "SELECT id FROM users WHERE username = ? LIMIT 1"
        );
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {

            // Hash password (AMAN)
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $koneksi->prepare(
                "INSERT INTO users (username, password) VALUES (?, ?)"
            );
            $insert->bind_param("ss", $username, $hashedPassword);

            if ($insert->execute()) {
                $_SESSION['flash_success'] = "Registrasi berhasil! Silakan login.";
                header("Location: index.php?page=login");
                exit;
            } else {
                $error = "Registrasi gagal, coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Inventory Baju</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Google Fonts Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-card">
    <h2>Register</h2>
    <p class="login-subtitle">Buat akun baru</p>

    <?php if ($error): ?>
        <div class="login-error">
            <i class="fa-solid fa-triangle-exclamation me-2"></i><?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="login-success">
            <i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form method="post" action="index.php?page=register">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm_password" placeholder="Ulangi Password" required>

        <button type="submit" class="btn-login">
            <i class="fa-solid fa-user-plus me-2"></i>Daftar
        </button>
    </form>

    <p class="login-footer">
        Sudah punya akun?
        <a href="index.php?page=login">Login</a>
    </p>
</div>

</body>
</html>

