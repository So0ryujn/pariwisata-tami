<?php
session_start();
include "koneksi.php";

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validasi
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Semua field harus diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } elseif ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } else {
        $checkEmail = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");
        if (mysqli_num_rows($checkEmail) > 0) {
            $error = "Email sudah terdaftar!";
        } else {
            $checkUsername = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
            if (mysqli_num_rows($checkUsername) > 0) {
                $error = "Username sudah digunakan!";
            } else {
                $insert = mysqli_query($koneksi, 
                    "INSERT INTO user (username, email, password) 
                     VALUES ('$username', '$email', '$password')");
                
                if ($insert) {
                    $success = "Pendaftaran berhasil! Silakan login.";
                    header("refresh:2;url=login.php?pesan=berhasil");
                } else {
                    $error = "Pendaftaran gagal! Silakan coba lagi.";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sulawesi Selatan Tourism</title>
    <link rel="stylesheet" href="css/auth.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-left">
            <h1>Bergabunglah Dengan Kami!</h1>
            <p>Daftarkan diri Anda untuk mendapatkan akses ke fitur lengkap: simpan destinasi favorit, tulis review, dan dapatkan rekomendasi perjalanan personal.</p>
            
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-star"></i></div>
                    <span>Akses ke semua destinasi wisata</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bookmark"></i></div>
                    <span>Simpan hingga 50 destinasi favorit</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-gift"></i></div>
                    <span>Dapatkan penawaran khusus member</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bell"></i></div>
                    <span>Notifikasi event dan promo terbaru</span>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="logo">
                <h2><i class="fas fa-user-plus" style="color: var(--gold); margin-right: 10px;"></i>Daftar Akun</h2>
                <p>Mulai petualangan Anda di Sulawesi Selatan</p>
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
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="Username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                           minlength="3" maxlength="50">
                </div>

                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Alamat Email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Password" required
                           minlength="6">
                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" id="confirm_password" 
                           placeholder="Konfirmasi Password" required minlength="6">
                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>

                <div class="remember-forgot">
                    <label class="remember">
                        <input type="checkbox" name="terms" required>
                        Saya menyetujui <a href="#" style="color: var(--maroon);">Syarat & Ketentuan</a>
                    </label>
                </div>

                <button type="submit" name="register" class="btn-auth">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>

                <div class="register-link">
                    Sudah punya akun?
                    <a href="login.php">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleButton = passwordInput.nextElementSibling.querySelector('i');
            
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

        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        
        passwordInput.addEventListener('input', function() {
            checkPasswordStrength(this.value);
        });
        
        confirmInput.addEventListener('input', function() {
            checkPasswordMatch();
        });
        
        function checkPasswordStrength(password) {
            const strength = {
                length: password.length >= 6,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /[0-9]/.test(password)
            };

        }
        
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm && password !== confirm) {
                confirmInput.style.borderColor = 'red';
            } else {
                confirmInput.style.borderColor = '';
            }
        }

        document.querySelector('input[name="username"]').focus();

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