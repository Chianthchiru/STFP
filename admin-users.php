<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    die("Access Denied");
}

$mysqli = require __DIR__ . "/database.php";

// DELETE USER
if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $mysqli->query("DELETE FROM user WHERE user_id = $id");
    header("Location: admin-users.php?success=deleted");
    exit;
}

// UPDATE USER
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update"])) {
    $stmt = $mysqli->prepare("UPDATE user SET name=?, email=?, is_verified=?, id_number=?, id_type=?, country=?, is_id_verified=?, verification_code=? WHERE user_id=?");
    $stmt->bind_param("ssisssisi", $_POST["name"], $_POST["email"], $_POST["is_verified"], $_POST["id_number"], $_POST["id_type"], $_POST["country"], $_POST["is_id_verified"], $_POST["verification_code"], $_POST["user_id"]);
    $stmt->execute();
    header("Location: admin-users.php?success=updated");
    exit;
}

$result = $mysqli->query("SELECT * FROM user ORDER BY user_id DESC");
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminHub • Users</title>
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

    .nav-active {
        background: linear-gradient(90deg, #8b5cf6, #ec4899);
        color: white;
        box-shadow: 0 0 25px rgba(139, 92, 246, 0.6);
    }

    .table-row {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
        background: rgba(124, 58, 237, 0.15);
        transform: translateX(10px);
    }

    .modal {
        animation: modalPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.7) translateY(50px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }

    .plane {
        animation: flyPlane 30s linear infinite;
    }
    @keyframes flyPlane {
        0% { transform: translateX(-300px) rotate(-12deg); }
        100% { transform: translateX(2200px) rotate(12deg); }
    }
    </style>
</head>
<body class="text-white">

<div class="hero-bg flex min-h-screen">

    <!-- SIDEBAR -->
    <div class="w-72 glass border-r border-white/10 flex flex-col backdrop-blur-2xl">
        <div class="p-6 flex items-center gap-4 border-b border-white/10">
            <div class="w-12 h-12 bg-white rounded-3xl flex items-center justify-center text-4xl shadow-xl">✈️</div>
            <div>
                <h1 class="text-4xl font-bold logo-font tracking-tighter">ADMINHUB</h1>
                <p class="text-white/70 text-sm">Qatar Cargo</p>
            </div>
        </div>
        
        <nav class="flex-1 p-4 space-y-2">
            <a href="#" class="nav-active flex items-center gap-4 px-6 py-5 rounded-3xl text-lg">
                <i class="fa-solid fa-users"></i>
                <span class="font-medium">Users</span>
            </a>
            <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl text-white/70 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-solid fa-chart-pie"></i>
                <span class="font-medium">Analytics</span>
            </a>
            <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl text-white/70 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-solid fa-shield-halved"></i>
                <span class="font-medium">Verification</span>
            </a>
            <a href="#" class="flex items-center gap-4 px-6 py-5 rounded-3xl text-white/70 hover:text-white hover:bg-white/10 transition-all">
                <i class="fa-solid fa-cog"></i>
                <span class="font-medium">Settings</span>
            </a>
        </nav>

        <div class="p-6 border-t border-white/10">
            <div class="glass rounded-3xl p-6 text-center">
                <p class="text-white/60 text-sm">Total Users</p>
                <p class="text-5xl font-bold"><?= $result->num_rows ?></p>
            </div>
        </div>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-8 overflow-auto relative">
        
        <!-- Flying Plane -->
        <div class="absolute top-12 left-0 text-[120px] opacity-10 plane pointer-events-none">✈️</div>

        <div class="max-w-7xl mx-auto">
            <!-- Top Header -->
            <div class="flex justify-between items-center mb-10">
                <h2 class="text-5xl font-bold">All Users</h2>
                
                <div class="flex items-center gap-6">
                    <div class="relative w-96">
                        <input type="text" id="searchInput" 
                               class="w-full bg-white/10 border border-white/20 focus:border-violet-400 rounded-3xl py-4 px-6 pl-12 outline-none text-white placeholder-white/50"
                               placeholder="Search users...">
                        <i class="fa-solid fa-magnifying-glass absolute left-5 top-4.5 text-white/50"></i>
                    </div>
                    <button onclick="location.reload()" class="px-6 py-4 bg-white/10 hover:bg-white/20 rounded-3xl transition-all">
                        <i class="fa-solid fa-rotate"></i>
                    </button>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-4 gap-6 mb-10">
                <div class="glass rounded-3xl p-6">
                    <p class="text-white/60">Total Users</p>
                    <p class="text-4xl font-bold mt-2"><?= $result->num_rows ?></p>
                </div>
                <div class="glass rounded-3xl p-6">
                    <p class="text-white/60">Verified</p>
                    <p class="text-4xl font-bold mt-2 text-emerald-400">187</p>
                </div>
                <div class="glass rounded-3xl p-6">
                    <p class="text-white/60">ID Verified</p>
                    <p class="text-4xl font-bold mt-2 text-amber-400">142</p>
                </div>
                <div class="glass rounded-3xl p-6">
                    <p class="text-white/60">Countries</p>
                    <p class="text-4xl font-bold mt-2">34</p>
                </div>
            </div>

            <!-- Users Table -->
            <div class="glass rounded-3xl overflow-hidden border border-white/10">
                <table class="w-full">
                    <thead class="bg-black/40">
                        <tr class="text-white/70 text-sm">
                            <th class="px-8 py-6 text-left">ID</th>
                            <th class="px-8 py-6 text-left">User</th>
                            <th class="px-8 py-6 text-left">Email</th>
                            <th class="px-8 py-6 text-left">Verified</th>
                            <th class="px-8 py-6 text-left">ID Type</th>
                            <th class="px-8 py-6 text-left">Country</th>
                            <th class="px-8 py-6 text-left">ID Verified</th>
                            <th class="px-8 py-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10">
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="table-row" data-search="<?= strtolower($row['name'].' '.$row['email']) ?>">
                            <td class="px-8 py-6"><?= $row['user_id'] ?></td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center font-bold">
                                        <?= strtoupper(substr($row['name'],0,1)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($row['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="px-8 py-6">
                                <span class="px-6 py-2 rounded-3xl text-sm <?= $row['is_verified'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= $row['is_verified'] ? 'Verified' : 'Not Verified' ?>
                                </span>
                            </td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['id_type'] ?? '—') ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['country'] ?? '—') ?></td>
                            <td class="px-8 py-6">
                                <span class="px-6 py-2 rounded-3xl text-sm <?= $row['is_id_verified'] ? 'bg-amber-500/20 text-amber-400' : 'bg-zinc-500/20 text-zinc-400' ?>">
                                    <?= $row['is_id_verified'] ? 'Verified' : 'Pending' ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <button onclick="editUser(<?= $row['user_id'] ?>, '<?= addslashes($row['name']) ?>', '<?= addslashes($row['email']) ?>', <?= $row['is_verified'] ?>, '<?= addslashes($row['id_number'] ?? '') ?>', '<?= addslashes($row['id_type'] ?? '') ?>', '<?= addslashes($row['country'] ?? '') ?>', <?= $row['is_id_verified'] ?>, '<?= addslashes($row['verification_code'] ?? '') ?>')" 
                                        class="px-7 py-3 bg-violet-600 hover:bg-violet-700 rounded-3xl text-sm font-medium transition-all">
                                    Edit
                                </button>
                                <a href="?delete=<?= $row['user_id'] ?>" onclick="return confirm('Delete this user permanently?')" 
                                   class="ml-5 text-red-400 hover:text-red-500">
                                    <i class="fa-solid fa-trash text-xl"></i>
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

<!-- EDIT MODAL -->
<div id="editModal" class="hidden fixed inset-0 bg-black/80 backdrop-blur-xl flex items-center justify-center z-50">
    <div class="modal glass w-full max-w-2xl mx-4 rounded-3xl p-10">
        <form method="POST">
            <input type="hidden" name="user_id" id="modal_user_id">
            <h3 class="text-3xl font-bold mb-8">Edit User</h3>
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-white/70 mb-2">Full Name</label>
                    <input type="text" id="modal_name" name="name" class="w-full bg-white/10 border border-white/20 rounded-3xl px-6 py-4 text-white">
                </div>
                <div>
                    <label class="block text-white/70 mb-2">Email</label>
                    <input type="email" id="modal_email" name="email" class="w-full bg-white/10 border border-white/20 rounded-3xl px-6 py-4 text-white">
                </div>
                <!-- You can add more fields here -->
            </div>

            <div class="flex gap-4 mt-10">
                <button type="button" onclick="closeModal()" class="flex-1 py-5 rounded-3xl border border-white/30 hover:bg-white/10">Cancel</button>
                <button type="submit" name="update" class="flex-1 py-5 bg-gradient-to-r from-violet-600 to-fuchsia-600 rounded-3xl font-semibold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUser(id, name, email, verified, id_number, id_type, country, id_verified, code) {
    document.getElementById('modal_user_id').value = id;
    document.getElementById('modal_name').value = name;
    document.getElementById('modal_email').value = email;
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Search
document.getElementById('searchInput').addEventListener('keyup', function() {
    let term = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        row.style.display = row.getAttribute('data-search').includes(term) ? '' : 'none';
    });
});

// Toast Notification
<?php if (isset($_GET['success'])): ?>
setTimeout(() => {
    let toast = document.createElement('div');
    toast.style.cssText = 'position:fixed; bottom:30px; right:30px; background:#10b981; color:white; padding:18px 28px; border-radius:9999px; display:flex; align-items:center; gap:12px; z-index:9999; box-shadow:0 10px 30px -5px rgb(0 0 0);';
    toast.innerHTML = `<i class="fa-solid fa-check-circle"></i> User <?= $_GET['success'] === 'updated' ? 'updated' : 'deleted' ?> successfully!`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}, 600);
<?php endif; ?>
</script>

</body>
</html>