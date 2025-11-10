<?php
// SELALU letakkan session_start() di baris paling atas
session_start();

// Jika sudah login, langsung lempar ke portofolio
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: portfolio.php");
    exit;
}

$message = ""; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $visitorName = trim($_POST['visitorName']);
    
    if (!empty($visitorName)) {
        // Simpan status login dan nama pengunjung di session
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = htmlspecialchars($visitorName);
        
        // Arahkan ke halaman portofolio
        header("Location: portfolio.php");
        exit;
    } else {
        $message = "<span style='color: #ff6b6b;'>Mohon masukkan nama Anda.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portopolio Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container">
        
        <h2 class="pre-title">Hi this is my</h2>
        <h1 class="title">PORTOPOLIO</h1>

        <div class="login-box">
            
            <img src="profil.png" alt="Foto Profil" class="profile-pic">

            <form class="login-form" method="POST" action="index.php">
                <h3 class="welcome-text" style="color: white !important;">Welcome to My Portfolio</h3>
                
                <label for="visitorName" class="name-label" style="color: white !important;">Enter Your Name</label>
                <input type="text" id="visitorName" name="visitorName" required 
                       placeholder="Type your name here..." 
                       autocomplete="off">

                <?php if (!empty($message)): ?>
                    <div class="login-status"><?php echo $message; ?></div>
                <?php endif; ?>

                <button type="submit" class="login-button">Enter Portfolio</button>
            </form>
        </div>
    </div>
</body>
</html>