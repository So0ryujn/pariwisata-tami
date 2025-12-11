<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'berhasil') {
        $success = "Pendaftaran berhasil! Silakan login.";
    } elseif ($_GET['pesan'] == 'logout') {
        $success = "Anda telah berhasil logout.";
    } elseif ($_GET['pesan'] == 'logindulu') {
        $error = "Silakan login terlebih dahulu!";
    }
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password']; 

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
    
    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);
        
        if ($password === $user['password']) {
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['login_time'] = time();
            
            header("Location: index.php?pesan=login_sukses");
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sulawesi Selatan Tourism</title>
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <h1>Selamat Datang Kembali!</h1>
            <p>Masuk ke akun Anda untuk menjelajahi keindahan Sulawesi Selatan, menyimpan destinasi favorit, dan merencanakan petualangan terbaik Anda.</p>
            
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <span>Jelajahi 100+ destinasi wisata</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-heart"></i></div>
                    <span>Simpan destinasi favorit Anda</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-comments"></i></div>
                    <span>Bagikan pengalaman & review</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                    <span>Rencanakan perjalanan dengan mudah</span>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="logo">
                <h2><i class="fas fa-mountain" style="color: var(--gold); margin-right: 10px;"></i>Sulsel Tourism</h2>
                <p>Jiwa Petualang di Sulawesi Selatan</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form class="auth-form" method="POST" action="">
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Alamat Email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required>
                    <button type="button" class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <button type="submit" name="login" class="btn-auth">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>

                <div class="register-link">
                    Belum punya akun?
                    <a href="daftar.php">Daftar Sekarang</a> atau 
                    <a href="index.php">Kembali ke Beranda</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.querySelector('.password-toggle i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleButton.classList.remove('fa-eye');
                toggleButton.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleButton.classList.remove('fa-eye-slash');
                toggleButton.classList.add('fa-eye');
            }
        }

        document.querySelector('input[name="email"]').focus();

        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>