<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    die("Access Denied");
}

$mysqli = require __DIR__ . "/database.php";

// DELETE
if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $mysqli->query("DELETE FROM user WHERE user_id = $id");
    header("Location: admin-users.php?success=deleted");
    exit;
}

// UPDATE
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    
    body { font-family: 'Inter', sans-serif; }
    
    .glass {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(16px);
    }
    
    .nav-active {
        background: linear-gradient(90deg, #8b5cf6, #ec4899);
        color: white;
        box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
    }
    
    .table-row {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .table-row:hover {
        background: #1e2937;
        transform: translateX(8px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
    }
    
    .card {
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .card:hover {
        transform: translateY(-10px) scale(1.03);
    }
    
    .modal {
        animation: modalPop 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    @keyframes modalPop {
        from { opacity: 0; transform: scale(0.7) translateY(50px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    
    .gradient-text {
        background: linear-gradient(90deg, #a78bfa, #f472b6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    </style>
</head>
<body class="bg-zinc-950 text-zinc-200 min-h-screen">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <div class="w-72 bg-zinc-900 border-r border-zinc-800 flex flex-col">
        <div class="p-6 flex items-center gap-3 border-b border-zinc-800">
            <div class="w-11 h-11 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-2xl flex items-center justify-center text-3xl shadow-lg">✈️</div>
            <div>
                <h1 class="text-3xl font-bold tracking-tight gradient-text">AdminHub</h1>
                <p class="text-xs text-zinc-500">Qatar Cargo</p>
            </div>
        </div>
        
        <nav class="flex-1 p-4 space-y-1">
            <a href="#" class="nav-active flex items-center gap-3 px-5 py-4 rounded-3xl text-lg">
                <i class="fa-solid fa-users"></i>
                <span class="font-medium">Users</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-3xl text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all">
                <i class="fa-solid fa-chart-pie"></i>
                <span class="font-medium">Analytics</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-3xl text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all">
                <i class="fa-solid fa-shield-halved"></i>
                <span class="font-medium">Verification</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-5 py-4 rounded-3xl text-zinc-400 hover:text-white hover:bg-zinc-800 transition-all">
                <i class="fa-solid fa-cog"></i>
                <span class="font-medium">Settings</span>
            </a>
        </nav>
        
        <div class="p-6 border-t border-zinc-800">
            <div class="glass rounded-3xl p-5 text-center">
                <p class="text-sm text-zinc-400">Total Users</p>
                <p class="text-5xl font-bold text-white mt-1"><?= $result->num_rows ?></p>
            </div>
        </div>
    </div>

    <!-- MAIN AREA -->
    <div class="flex-1 flex flex-col">
        
        <!-- Top Bar -->
        <div class="h-16 bg-zinc-900 border-b border-zinc-800 px-8 flex items-center justify-between">
            <h2 class="text-3xl font-semibold">All Users</h2>
            
            <div class="flex items-center gap-6">
                <div class="relative w-96">
                    <input type="text" id="searchInput" 
                           class="w-full bg-zinc-800 border border-zinc-700 focus:border-violet-500 rounded-3xl py-3.5 px-6 pl-12 outline-none transition-all"
                           placeholder="Search users...">
                    <i class="fa-solid fa-magnifying-glass absolute left-5 top-4 text-zinc-500"></i>
                </div>
                
                <button onclick="location.reload()" 
                        class="px-5 py-3 bg-zinc-800 hover:bg-zinc-700 rounded-3xl transition-all">
                    <i class="fa-solid fa-rotate"></i>
                </button>
            </div>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-4 gap-6 p-8 bg-zinc-900 border-b border-zinc-800">
            <div class="glass rounded-3xl p-6 card">
                <div class="flex justify-between">
                    <div>
                        <p class="text-zinc-400 text-sm">Total Users</p>
                        <p class="text-4xl font-bold mt-3"><?= $result->num_rows ?></p>
                    </div>
                    <i class="fa-solid fa-users text-5xl text-violet-400"></i>
                </div>
            </div>
            <div class="glass rounded-3xl p-6 card">
                <div class="flex justify-between">
                    <div>
                        <p class="text-zinc-400 text-sm">Verified</p>
                        <p class="text-4xl font-bold mt-3 text-emerald-400">187</p>
                    </div>
                    <i class="fa-solid fa-check-circle text-5xl text-emerald-400"></i>
                </div>
            </div>
            <div class="glass rounded-3xl p-6 card">
                <div class="flex justify-between">
                    <div>
                        <p class="text-zinc-400 text-sm">ID Verified</p>
                        <p class="text-4xl font-bold mt-3 text-amber-400">142</p>
                    </div>
                    <i class="fa-solid fa-id-card text-5xl text-amber-400"></i>
                </div>
            </div>
            <div class="glass rounded-3xl p-6 card">
                <div class="flex justify-between">
                    <div>
                        <p class="text-zinc-400 text-sm">Countries</p>
                        <p class="text-4xl font-bold mt-3">34</p>
                    </div>
                    <i class="fa-solid fa-globe text-5xl text-sky-400"></i>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="flex-1 p-8 overflow-auto">
            <div class="glass rounded-3xl overflow-hidden border border-zinc-700 shadow-2xl">
                <table class="w-full">
                    <thead class="bg-zinc-950">
                        <tr class="text-zinc-400 text-sm">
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
                    <tbody class="divide-y divide-zinc-800">
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr class="table-row" data-search="<?= strtolower($row['name'].' '.$row['email']) ?>">
                            <td class="px-8 py-6 font-mono"><?= $row['user_id'] ?></td>
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-pink-500 rounded-2xl flex items-center justify-center text-white font-bold">
                                        <?= strtoupper(substr($row['name'],0,1)) ?>
                                    </div>
                                    <span class="font-medium"><?= htmlspecialchars($row['name']) ?></span>
                                </div>
                            </td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="px-8 py-6">
                                <span class="px-5 py-2 rounded-3xl text-xs font-medium <?= $row['is_verified'] ? 'bg-emerald-500/20 text-emerald-400' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= $row['is_verified'] ? 'Verified' : 'Not Verified' ?>
                                </span>
                            </td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['id_type'] ?? '—') ?></td>
                            <td class="px-8 py-6"><?= htmlspecialchars($row['country'] ?? '—') ?></td>
                            <td class="px-8 py-6">
                                <span class="px-5 py-2 rounded-3xl text-xs font-medium <?= $row['is_id_verified'] ? 'bg-amber-500/20 text-amber-400' : 'bg-zinc-500/20 text-zinc-400' ?>">
                                    <?= $row['is_id_verified'] ? 'Verified' : 'Pending' ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <button onclick="editUser(<?= $row['user_id'] ?>, '<?= addslashes($row['name']) ?>', '<?= addslashes($row['email']) ?>', <?= $row['is_verified'] ?>, '<?= addslashes($row['id_number'] ?? '') ?>', '<?= addslashes($row['id_type'] ?? '') ?>', '<?= addslashes($row['country'] ?? '') ?>', <?= $row['is_id_verified'] ?>, '<?= addslashes($row['verification_code'] ?? '') ?>')"
                                        class="px-6 py-3 bg-violet-600 hover:bg-violet-700 rounded-2xl text-sm font-medium transition-all active:scale-95">
                                    Edit
                                </button>
                                <a href="?delete=<?= $row['user_id'] ?>" onclick="return confirm('Delete this user?')" 
                                   class="ml-4 text-red-400 hover:text-red-500 text-xl">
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

<!-- EDIT MODAL -->
<div id="editModal" class="hidden fixed inset-0 bg-black/70 backdrop-blur-2xl flex items-center justify-center z-50">
    <div class="modal bg-zinc-900 w-full max-w-2xl rounded-3xl p-8 border border-violet-500/30">
        <form method="POST">
            <input type="hidden" name="user_id" id="modal_user_id">
            
            <h3 class="text-2xl font-semibold mb-8">Edit User Information</h3>
            
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="text-sm text-zinc-400">Full Name</label>
                    <input type="text" id="modal_name" name="name" class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-4 mt-2 focus:border-violet-500 outline-none">
                </div>
                <div>
                    <label class="text-sm text-zinc-400">Email</label>
                    <input type="email" id="modal_email" name="email" class="w-full bg-zinc-800 border border-zinc-700 rounded-2xl px-5 py-4 mt-2 focus:border-violet-500 outline-none">
                </div>
                <!-- Add other fields similarly if needed -->
            </div>
            
            <div class="flex gap-4 mt-10">
                <button type="button" onclick="closeModal()" class="flex-1 py-5 rounded-3xl border border-zinc-700 hover:bg-zinc-800 transition">Cancel</button>
                <button type="submit" name="update" class="flex-1 py-5 bg-gradient-to-r from-violet-600 to-fuchsia-600 rounded-3xl font-semibold hover:brightness-110">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editUser(id, name, email, verified, id_number, id_type, country, id_verified, code) {
    document.getElementById('modal_user_id').value = id;
    document.getElementById('modal_name').value = name;
    document.getElementById('modal_email').value = email;
    // Add other fields here if you expand the modal
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
}

// Live Search
document.getElementById('searchInput').addEventListener('keyup', function() {
    let term = this.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        let text = row.getAttribute('data-search');
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Success Toast
<?php if (isset($_GET['success'])): ?>
setTimeout(() => {
    let toast = document.createElement('div');
    toast.style.cssText = 'position:fixed; bottom:30px; right:30px; background:#10b981; color:white; padding:16px 24px; border-radius:9999px; display:flex; align-items:center; gap:12px; box-shadow:0 10px 15px -3px rgb(0 0 0); z-index:9999';
    toast.innerHTML = `<i class="fa-solid fa-check-circle"></i> User <?= $_GET['success'] === 'updated' ? 'updated' : 'deleted' ?> successfully`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3500);
}, 800);
<?php endif; ?>
</script>

</body>
</html>