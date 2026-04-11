<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit;
}

$mysqli = require __DIR__ . "/database.php";

$sql = "SELECT * FROM admin WHERE admin_id = {$_SESSION['admin_id']}";
$result = $mysqli->query($sql);
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminHub • Qatar Cargo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Poppins', sans-serif; }

    .hero-bg {
        background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.75)), 
                         url('https://www.aviationbusinessnews.com/resources/uploads/2022/10/Qatar_Airways_Cargo.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        height: 100vh;
    }

    .glow-text {
        text-shadow: 0 0 30px rgba(167, 139, 250, 0.8),
                     0 0 60px rgba(236, 72, 153, 0.6);
    }

    .card-hover {
        transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .card-hover:hover {
        transform: translateY(-20px) scale(1.06);
        box-shadow: 0 30px 60px -15px rgba(124, 58, 237, 0.5);
    }

    .plane {
        animation: flyPlane 25s linear infinite;
    }
    @keyframes flyPlane {
        0% { transform: translateX(-200px) rotate(-8deg); }
        100% { transform: translateX(1800px) rotate(8deg); }
    }
    </style>
</head>
<body class="bg-black text-white">

<div class="hero-bg flex items-center relative overflow-hidden">

    <!-- Flying Plane Animation -->
    <div class="absolute top-20 left-0 text-8xl opacity-20 plane">✈️</div>

    <div class="max-w-5xl mx-auto px-8 relative z-10">
        
        <!-- Top Bar -->
        <div class="flex justify-between items-center mb-16">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center text-5xl shadow-2xl">✈️</div>
                <div>
                    <h1 class="text-5xl font-bold logo-font tracking-tighter">ADMINHUB</h1>
                    <p class="text-xl text-white/70">Qatar Cargo Operations</p>
                </div>
            </div>
            
            <div class="flex items-center gap-6">
                <span class="text-white/80">Welcome, <strong><?= htmlspecialchars($user['name'] ?? 'Admin') ?></strong></span>
                <a href="logout.php" class="px-6 py-3 bg-red-600 hover:bg-red-700 rounded-3xl flex items-center gap-2 transition-all">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </div>

        <!-- Catchy Headline -->
        <div class="max-w-3xl">
            <h2 class="text-7xl font-bold leading-tight glow-text">
                Powering Global<br>Cargo Excellence
            </h2>
            <p class="text-2xl text-white/80 mt-6">
                Manage users, track bookings, and control operations with confidence.
            </p>
        </div>

        <!-- Quick Access Cards -->
        <div class="grid grid-cols-2 gap-8 mt-16">
            
            <a href="admin-users.php" 
               class="glass bg-white/10 backdrop-blur-2xl border border-white/20 rounded-3xl p-10 card-hover group">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="w-16 h-16 bg-violet-500 rounded-2xl flex items-center justify-center text-4xl mb-8 group-hover:rotate-12 transition-transform">
                            👥
                        </div>
                        <h3 class="text-3xl font-semibold">Manage Users</h3>
                        <p class="text-white/70 mt-3 text-lg">View, edit &amp; verify all registered users</p>
                    </div>
                    <i class="fa-solid fa-arrow-right text-5xl text-white/30 group-hover:text-violet-400 transition-colors"></i>
                </div>
            </a>

            <a href="admin-bookings.php" 
               class="glass bg-white/10 backdrop-blur-2xl border border-white/20 rounded-3xl p-10 card-hover group">
                <div class="flex justify-between items-start">
                    <div>
                        <div class="w-16 h-16 bg-amber-500 rounded-2xl flex items-center justify-center text-4xl mb-8 group-hover:rotate-12 transition-transform">
                            📦
                        </div>
                        <h3 class="text-3xl font-semibold">Cargo Bookings</h3>
                        <p class="text-white/70 mt-3 text-lg">Monitor &amp; manage all shipments</p>
                    </div>
                    <i class="fa-solid fa-arrow-right text-5xl text-white/30 group-hover:text-amber-400 transition-colors"></i>
                </div>
            </a>

        </div>

        <div class="text-center mt-16 text-white/50 text-sm">
            Qatar Airways Cargo • Secure Admin Portal
        </div>
    </div>
</div>

</body>
</html>