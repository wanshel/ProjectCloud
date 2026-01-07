<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    background: radial-gradient(circle at top, #0f2027, #000000);
    color: #ffffff;
    overflow: hidden;
}

/* Efek cahaya background */
body::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, rgba(0,255,255,0.15), transparent 70%);
    top: -200px;
    left: -200px;
    z-index: 0;
}

body::after {
    content: "";
    position: absolute;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(255,0,255,0.15), transparent 70%);
    bottom: -200px;
    right: -200px;
    z-index: 0;
}

.container {
    position: relative;
    z-index: 1;
    width: 340px;
    padding: 45px 40px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 
        0 0 20px rgba(0, 255, 255, 0.2),
        0 0 40px rgba(255, 0, 255, 0.15);
    text-align: center;
}

h2 {
    margin-bottom: 25px;
    font-size: 26px;
    font-weight: 600;
    letter-spacing: 1.5px;
    background: linear-gradient(90deg, #00f2ff, #ff00e0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

input {
    width: 100%;
    padding: 12px 14px;
    margin: 12px 0;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.25);
    background: rgba(0, 0, 0, 0.4);
    color: #ffffff;
    font-size: 14px;
    outline: none;
    transition: 0.3s ease;
}

input::placeholder {
    color: #bbbbbb;
}

input:focus {
    border-color: #00f2ff;
    box-shadow: 0 0 10px rgba(0, 242, 255, 0.6);
    background: rgba(0, 0, 0, 0.6);
}

.g-recaptcha {
    display: flex;
    justify-content: center;
    margin: 18px 0;
}

button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    letter-spacing: 1px;
    color: #000000;
    background: linear-gradient(90deg, #00f2ff, #ff00e0);
    transition: 0.4s ease;
    box-shadow: 0 0 15px rgba(0, 242, 255, 0.6);
}

button:hover {
    transform: translateY(-2px);
    box-shadow: 
        0 0 25px rgba(0, 242, 255, 0.9),
        0 0 35px rgba(255, 0, 224, 0.8);
}

a {
    margin-top: 18px;
    display: inline-block;
    font-size: 14px;
    color: #dddddd;
    text-decoration: none;
    opacity: 0.85;
    transition: 0.3s ease;
}

a:hover {
    opacity: 1;
    color: #00f2ff;
    text-shadow: 0 0 8px rgba(0, 242, 255, 0.8);
}

</style>
<!-- ✅ reCAPTCHA script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form action="" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <div class="g-recaptcha" data-sitekey="6Ld7WEMsAAAAAKoIX9nYDKcU3REpL60rwiiMv0_E"></div>

        <button type="submit" name="login">Masuk</button>
    </form>
    <a href="register.php">Belum punya akun? Daftar</a>
</div>
</body>
</html>

<?php
include "connect.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $captcha  = $_POST['g-recaptcha-response'];

    if (!$captcha) {
        echo "<script>alert('Silakan centang reCAPTCHA terlebih dahulu!');</script>";
        exit();
    }

    // ✅ Verifikasi ke server Google
    $secretKey = "6Ld7WEMsAAAAAPWgLNbzPN1vjL_rZu1Mt3bNL8Wp";
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret={$secretKey}&response={$captcha}");
    $response = json_decode($verify);

    if (!$response->success) {
        echo "<script>alert('Verifikasi reCAPTCHA gagal!');</script>";
        exit();
    }

    // ✅ Jika reCAPTCHA valid, lanjut login
    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>
