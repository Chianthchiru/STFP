<?php
// ==================== ERROR REPORTING (FOR DEBUGGING) ====================
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// =====================================================================

session_start();
if (!isset($_SESSION["admin_id"])) {
    die("Access Denied");
}

$mysqli = require __DIR__ . "/database.php";

// DELETE BOOKING
if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $mysqli->query("DELETE FROM booking WHERE booking_id = $id");
    header("Location: admin-bookings.php?success=deleted");
    exit;
}

// UPDATE BOOKING
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $stmt = $mysqli->prepare("UPDATE booking SET sname=?, rname=?, scountry=?, rcountry=?, amount=?, status=? WHERE booking_id=?");
    $stmt->bind_param("ssssisi", 
        $_POST["sname"], $_POST["rname"], $_POST["scountry"], 
        $_POST["rcountry"], $_POST["amount"], $_POST["status"], $_POST["id"]
    );
    $stmt->execute();
    header("Location: admin-bookings.php?success=updated");
    exit;
}

// FETCH ALL BOOKINGS
$result = $mysqli->query("SELECT * FROM booking ORDER BY booking_id DESC");
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminHub • Bookings</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    .logo-font { font-family: 'Poppins', sans-serif; }

    .hero-bg {
        background-image: linear-gradient(rgba(0, 0, 0, 0.82), rgba(0, 0, 0, 0.88)), 
                         url('https://www.aviationbusinessnews.com/resources/uploads/2022/10/Qatar_Airways_Cargo.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        min-height: 100vh;
    }

    .glass {
        background: rgba(15, 23, 42, 0.92);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255,255,255,0.1);
    }
    </style>
</head>
<body class="text-white">

<div class="hero-bg flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-72 glass border-r border-white/10 flex flex-col">
        <div class="p-6 flex items-center gap-4 border-b border-white/10">
            <div class="w-12 h-12 bg-white rounded-3xl flex items-center justify-center text-4xl shadow-xl">✈️</div>
            <div>
                <h1 class="text-4xl font-bold logo-font tracking-tighter">ADMINHUB</h1>
                <p class="text-white/70 text-sm">Qatar Cargo</p>
            </div>
        </div>
        
        <nav class="flex-1 p-4 space-y-2">
            <a href="admin-users.php" class="flex items-center gap-4 px-6 py-5 rounded-3xl text-white/70 hover:bg-white/10 transition-all">
                <i class="fa-solid fa-users"></i>
                <span>Users</span>
            </a>
            <a href="#" class="nav-active flex items-center gap-4 px-6 py-5 rounded-3xl text-lg bg-gradient-to-r from-violet-600 to-fuchsia-600">
                <i class="fa-solid fa-box"></i>
                <span>Bookings</span>
            </a>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-8 overflow-auto">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-5xl font-bold mb-8">📦 All Bookings</h2>

            <div class="glass rounded-3xl overflow-hidden">
                <table class="w-full">
                    <thead class="bg-black/40">
                        <tr class="text-white/70">
                            <th class="px-8 py-6 text-left">ID</th>
                            <th class="px-8 py-6 text-left">Sender</th>
                            <th class="px-8 py-6 text-left">Receiver</th>
                            <th class="px-8 py-6 text-left">From</th>
                            <th class="px-8 py-6 text-left">To</th>
                            <th class="px-8 py-6 text-left">Amount</th>
                            <th class="px-8 py-6 text-left">Status</th>
                            <th class="px-8 py-6 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="hover:bg-white/5 transition">
                            <td class="px-8 py-6"><?= $row['booking_id'] ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['sname']) ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['rname']) ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['scountry']) ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['rcountry']) ?></td>
                            <td class="px-8 py-6 font-semibold">₹<?= number_format($row['amount'], 2) ?></td>
                            <td class="px-8 py-6">
                                <span class="px-5 py-2 rounded-3xl text-sm <?= $row['status']=='delivered'?'bg-green-500':($row['status']=='shipped'?'bg-blue-500':'bg-yellow-500') ?>">
                                    <?= ucfirst($row['status']) ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <button onclick="alert('Edit functionality coming soon')" 
                                        class="px-6 py-2 bg-violet-600 rounded-2xl hover:bg-violet-700">Edit</button>
                                <a href="?delete=<?= $row['booking_id'] ?>" onclick="return confirm('Delete?')" 
                                   class="ml-4 text-red-400 hover:text-red-500">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>