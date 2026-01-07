<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at top, #0f2027, #000000);
    margin: 0;
    padding: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    color: #ffffff;
    overflow: hidden;
}

/* Efek cahaya background */
body::before {
    content: "";
    position: absolute;
    width: 650px;
    height: 650px;
    background: radial-gradient(circle, rgba(0,255,255,0.15), transparent 70%);
    top: -220px;
    left: -220px;
    z-index: 0;
}

body::after {
    content: "";
    position: absolute;
    width: 520px;
    height: 520px;
    background: radial-gradient(circle, rgba(255,0,255,0.15), transparent 70%);
    bottom: -220px;
    right: -220px;
    z-index: 0;
}

/* ==== NAVBAR ==== */
.navbar {
    position: relative;
    z-index: 1;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(14px);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 42px;
    box-shadow:
        0 0 18px rgba(0, 255, 255, 0.25),
        0 0 30px rgba(255, 0, 255, 0.15);
    border-bottom: 1px solid rgba(255, 255, 255, 0.25);
}

.navbar h2 {
    margin: 0;
    font-size: 22px;
    font-weight: 600;
    letter-spacing: 1.5px;
    background: linear-gradient(90deg, #00f2ff, #ff00e0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Tombol logout di navbar */
.navbar a {
    text-decoration: none;
    padding: 9px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.5px;
    color: #000000;
    background: linear-gradient(90deg, #00f2ff, #ff00e0);
    transition: 0.4s ease;
    box-shadow: 0 0 12px rgba(0, 242, 255, 0.6);
}

.navbar a:hover {
    transform: translateY(-2px);
    box-shadow:
        0 0 22px rgba(0, 242, 255, 0.9),
        0 0 32px rgba(255, 0, 224, 0.8);
}

/* ==== CARD CONTAINER ==== */
.container {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    flex: 1;
}

/* ==== CARD ==== */
.card {
    width: 420px;
    padding: 45px 42px;
    border-radius: 20px;
    text-align: center;
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow:
        0 0 22px rgba(0, 255, 255, 0.25),
        0 0 42px rgba(255, 0, 255, 0.18);
    animation: fadeIn 0.9s ease;
}

.card h1 {
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 14px;
    background: linear-gradient(90deg, #00f2ff, #ff00e0);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.card p {
    font-size: 15px;
    line-height: 1.7;
    color: #dddddd;
}

/* ==== BUTTON ==== */
button {
    margin-top: 28px;
    padding: 12px 30px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.8px;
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

/* ==== ANIMASI ==== */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(18px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
</head>
<body>

<div class="navbar">
    <h2>⚙️ Dashboard</h2>
    <a href="logout.php">Keluar</a>
</div>

<div class="container">
    <div class="card">
        <h1>Selamat Datang, <?php echo htmlspecialchars($username); ?> 👋</h1>
        <p>Anda berhasil login ke sistem.  
        Ini adalah halaman dashboard dengan tampilan monokrom modern dan efek kaca.</p>
        <button onclick="location.href='logout.php'">Logout</button>
    </div>
</div>
</body>
</html>