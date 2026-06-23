<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// Proses Update Status
if(isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE booking SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    
    header('Location: bookings.php');
    exit();
}

// Proses Hapus Booking
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $pdo->prepare("DELETE FROM booking WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: bookings.php');
    exit();
}

// Ambil semua data booking
$bookings = $pdo->query("SELECT * FROM booking ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Booking - Admin Glamour Makeup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-pink-400">
                <i class="fas fa-brush"></i> GlamourMakeup
            </h2>
            <nav class="space-y-2">
                <a href="dashboard.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                </a>
                <a href="portfolio.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-images mr-2"></i> Portofolio
                </a>
                <a href="testimoni.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-star mr-2"></i> Testimoni
                </a>
                <a href="bookings.php" class="block py-2 px-4 bg-pink-500 rounded-lg">
                    <i class="fas fa-calendar-check mr-2"></i> Booking
                </a>
                <a href="settings.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-cog mr-2"></i> Pengaturan
                </a>
                <a href="logout.php" class="block py-2 px-4 hover:bg-red-600 rounded-lg mt-8">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Kelola Booking Customer</h1>
            
            <div class="bg-white rounded-xl shadow-sm p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b">
                            <tr class="text-left">
                                <th class="py-2">ID</th>
                                <th class="py-2">Nama</th>
                                <th class="py-2">WA/Email</th>
                                <th class="py-2">Acara</th>
                                <th class="py-2">Tanggal Acara</th>
                                <th class="py-2">Lokasi</th>
                                <th class="py-2">Status</th>
                                <th class="py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($bookings as $booking): ?>
                            <tr class="border-b">
                                <td class="py-2"><?php echo $booking['id']; ?></td>
                                <td class="py-2 font-medium"><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td class="py-2">
                                    <?php echo htmlspecialchars($booking['customer_phone']); ?><br>
                                    <small class="text-gray-400"><?php echo htmlspecialchars($booking['customer_email']); ?></small>
                                </td>
                                <td class="py-2"><?php echo ucfirst($booking['event_type']); ?></td>
                                <td class="py-2"><?php echo date('d/m/Y', strtotime($booking['event_date'])); ?></td>
                                <td class="py-2"><?php echo htmlspecialchars($booking['event_location']); ?></td>
                                <td class="py-2">
                                    <form method="POST" class="inline">
                                        <input type="hidden" name="id" value="<?php echo $booking['id']; ?>">
                                        <select name="status" onchange="this.form.submit()" class="px-2 py-1 text-sm rounded <?php 
                                            echo $booking['status'] == 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                ($booking['status'] == 'confirmed' ? 'bg-green-100 text-green-800' : 
                                                ($booking['status'] == 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-red-100 text-red-800')); 
                                        ?>">
                                            <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                        <input type="submit" name="update_status" style="display: none;">
                                    </form>
                                </td>
                                <td class="py-2">
                                    <a href="?hapus=<?php echo $booking['id']; ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Yakin hapus booking ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(count($bookings) == 0): ?>
                            <tr>
                                <td colspan="8" class="py-4 text-center text-gray-400">Belum ada booking</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Tombol WhatsApp -->
            <div class="mt-6">
                <a href="https://wa.me/628123456789" target="_blank" class="inline-block bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                    <i class="fab fa-whatsapp mr-2"></i> Buka WhatsApp Admin
                </a>
            </div>
        </div>
    </div>
</body>
</html>