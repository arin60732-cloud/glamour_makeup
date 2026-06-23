<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// Proses Tambah
if(isset($_POST['tambah'])) {
    $stmt = $pdo->prepare("INSERT INTO testimoni (customer_name, customer_type, content, rating, is_approved) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['customer_name'], $_POST['customer_type'], $_POST['content'], $_POST['rating'], $_POST['is_approved'] ?? 0]);
    header('Location: testimoni.php');
    exit();
}

// Proses Hapus
if(isset($_GET['hapus'])) {
    $stmt = $pdo->prepare("DELETE FROM testimoni WHERE id = ?");
    $stmt->execute([$_GET['hapus']]);
    header('Location: testimoni.php');
    exit();
}

// Proses Update Status Approve
if(isset($_GET['approve'])) {
    $stmt = $pdo->prepare("UPDATE testimoni SET is_approved = 1 WHERE id = ?");
    $stmt->execute([$_GET['approve']]);
    header('Location: testimoni.php');
    exit();
}

$testimonials = $pdo->query("SELECT * FROM testimoni ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Testimoni - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-pink-400">GlamourMakeup</h2>
            <nav class="space-y-2">
                <a href="dashboard.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">Dashboard</a>
                <a href="portofolio.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">Portofolio</a>
                <a href="testimoni.php" class="block py-2 px-4 bg-pink-500 rounded-lg">Testimoni</a>
                <a href="bookings.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">Booking</a>
                <a href="logout.php" class="block py-2 px-4 hover:bg-red-600 rounded-lg mt-8">Logout</a>
            </nav>
        </div>
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Kelola Testimoni</h1>
            
            <!-- Form Tambah -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-xl font-bold mb-4">Tambah Testimoni</h2>
                <form method="POST">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="customer_name" placeholder="Nama Customer" required class="p-2 border rounded">
                        <input type="text" name="customer_type" placeholder="Tipe Acara (Wedding/Graduation/etc)" class="p-2 border rounded">
                        <textarea name="content" placeholder="Isi Testimoni" required class="p-2 border rounded col-span-2" rows="3"></textarea>
                        <select name="rating" class="p-2 border rounded">
                            <option value="5">⭐⭐⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                        </select>
                        <label class="flex items-center"><input type="checkbox" name="is_approved" value="1"> Langsung Approve</label>
                    </div>
                    <button type="submit" name="tambah" class="bg-pink-500 text-white px-4 py-2 rounded mt-4">Simpan</button>
                </form>
            </div>
            
            <!-- Tabel Data -->
            <div class="bg-white rounded-xl shadow-sm p-6">
                <table class="w-full">
                    <thead class="border-b">
                        <tr><th>Nama</th><th>Testimoni</th><th>Rating</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($testimonials as $t): ?>
                        <tr class="border-b">
                            <td class="py-2"><?php echo $t['customer_name']; ?></td>
                            <td><?php echo substr($t['content'], 0, 50); ?>...</td>
                            <td><?php echo $t['rating']; ?>⭐</td>
                            <td><?php echo $t['is_approved'] ? '✅ Approved' : '⏳ Pending'; ?></td>
                            <td>
                                <?php if(!$t['is_approved']): ?>
                                    <a href="?approve=<?php echo $t['id']; ?>" class="text-green-500">Approve</a>
                                <?php endif; ?>
                                <a href="?hapus=<?php echo $t['id']; ?>" class="text-red-500 ml-2" onclick="return confirm('Hapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>