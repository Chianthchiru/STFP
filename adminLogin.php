
<?php
$is_invalid = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $mysqli = require __DIR__ . "/database.php";
    
    $sql = sprintf("SELECT * FROM admin WHERE name = '%s'",
                    $mysqli->real_escape_string($_POST['name']));

    $result = $mysqli->query($sql);
    $user = $result->fetch_assoc();

    if ($user && $_POST['password'] === $user['password']) {
        session_start();
        $_SESSION["admin_id"] = $user["admin_id"];
        header("Location: adminDashboard.php");
        exit;
    }

    $is_invalid = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminHub • Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Poppins', sans-serif; }

    .hero-bg {
        background-image: linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.75)), 
                         url('https://www.aviationbusinessnews.com/resources/uploads/2022/10/Qatar_Airways_Cargo.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
    }
    </style>
</head>
<body>

<div class="flex min-h-screen">

    <!-- LEFT SIDE - LOGIN FORM -->
    <div class="w-full lg:w-5/12 flex items-center justify-center bg-white p-8">
        <div class="max-w-md w-full">
            
            <!-- Logo -->
            <div class="flex items-center gap-3 mb-10">
                <div class="w-14 h-14 bg-gradient-to-br from-violet-600 to-fuchsia-600 rounded-3xl flex items-center justify-center text-4xl text-white shadow-lg">
                    ✈️
                </div>
                <div>
                    <h1 class="text-4xl font-bold logo-font tracking-tight text-gray-900">ADMINHUB</h1>
                   
                </div>
            </div>

            <h2 class="text-3xl font-semibold text-gray-900 mb-2">Welcome Back</h2>
            <p class="text-gray-600 mb-8">Sign in to access the admin dashboard</p>

            <?php if ($is_invalid): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-5 py-4 rounded-2xl mb-6 text-sm">
                    Invalid name or password. Please try again.
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Admin Name</label>
                    <input type="text" name="name" required
                           class="w-full px-6 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-violet-500 transition">
                </div>

                <div>
                    <label class="block text-gray-700 font-medium mb-2">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-6 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-violet-500 transition">
                </div>

                <button type="submit"
                        class="w-full py-5 bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white font-semibold rounded-3xl text-lg hover:brightness-110 transition-all">
                    Sign In
                </button>
            </form>

            <div class="text-center text-gray-500 text-sm mt-8">
               
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE - BACKGROUND IMAGE -->
    <div class="hidden lg:flex w-7/12 hero-bg relative items-center justify-center">
        <div class="text-center text-white z-10 px-10">
            <h2 class="text-5xl font-bold mb-4">Global Cargo Operations</h2>
            <p class="text-xl text-white/90">Secure • Efficient • Real-time</p>
        </div>
        
        <!-- Flying Plane -->
        <div class="absolute bottom-20 left-10 text-8xl opacity-20 animate-[fly_25s_linear_infinite]">
            ✈️
        </div>
    </div>

</div>

<style>
@keyframes fly {
    0% { transform: translateX(-200px); }
    100% { transform: translateX(1200px); }
}
</style>

</body>
</html>
</body>
</html>