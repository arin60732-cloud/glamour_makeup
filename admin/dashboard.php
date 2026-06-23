<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// =============================================
// NAMA TABEL SESUAI DATABASE ANDA:
// - admin
// - booking (tanpa s)
// - portofolio (bukan portfolio)
// - testimoni
// - settings
// =============================================

// Cek kolom yang tersedia di tabel booking
$columns = $pdo->query("SHOW COLUMNS FROM booking")->fetchAll(PDO::FETCH_COLUMN);

// Tentukan nama kolom yang benar untuk phone/HP
$phoneColumn = 'no_hp';
if(in_array('phone', $columns)) $phoneColumn = 'phone';
if(in_array('no_telepon', $columns)) $phoneColumn = 'no_telepon';
if(in_array('whatsapp', $columns)) $phoneColumn = 'whatsapp';

// Tentukan nama kolom untuk alamat/lokasi
$locationColumn = 'lokasi';
if(in_array('location', $columns)) $locationColumn = 'location';
if(in_array('alamat', $columns)) $locationColumn = 'alamat';

// Proses update status booking
if(isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $new_status = $_POST['new_status'];
    $stmt = $pdo->prepare("UPDATE booking SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $booking_id]);
    header('Location: dashboard.php?msg=updated');
    exit();
}

// Proses hapus booking
if(isset($_POST['delete_booking'])) {
    $booking_id = $_POST['booking_id'];
    $stmt = $pdo->prepare("DELETE FROM booking WHERE id = ?");
    $stmt->execute([$booking_id]);
    header('Location: dashboard.php?msg=deleted');
    exit();
}

// Get statistics
$totalBookings = $pdo->query("SELECT COUNT(*) FROM booking")->fetchColumn();
$pendingBookings = $pdo->query("SELECT COUNT(*) FROM booking WHERE status = 'pending'")->fetchColumn();
$completedBookings = $pdo->query("SELECT COUNT(*) FROM booking WHERE status = 'completed'")->fetchColumn();
$cancelledBookings = $pdo->query("SELECT COUNT(*) FROM booking WHERE status = 'cancelled'")->fetchColumn();
$totalPortfolios = $pdo->query("SELECT COUNT(*) FROM portofolio")->fetchColumn();
$totalTestimonials = $pdo->query("SELECT COUNT(*) FROM testimoni")->fetchColumn();
$pendingTestimonials = $pdo->query("SELECT COUNT(*) FROM testimoni WHERE is_approved = 0")->fetchColumn();

// Hitung total pendapatan
$revenue = $pdo->query("
    SELECT SUM(
        CASE event_type
            WHEN 'wedding' THEN 2500000
            WHEN 'graduation' THEN 450000
            WHEN 'party' THEN 850000
            WHEN 'photoshoot' THEN 1200000
            ELSE 0
        END
    ) as total FROM booking WHERE status = 'completed'
")->fetchColumn();

$recentBookings = $pdo->query("SELECT * FROM booking ORDER BY created_at DESC LIMIT 10")->fetchAll();
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Admin Glamour Makeup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-slideIn { animation: slideIn 0.5s ease-out; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        .status-badge { transition: all 0.3s ease; }
        .status-badge:hover { transform: scale(1.05); }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-900 text-white p-6 fixed h-full overflow-y-auto">
            <div class="flex items-center gap-2 mb-8">
                <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-rose-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-brush text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-pink-400">Glamour</h2>
                    <p class="text-xs text-gray-400">Makeup</p>
                </div>
            </div>
            <nav class="space-y-2">
                <a href="dashboard.php" class="block py-2.5 px-4 bg-pink-500 rounded-lg transition">
                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                </a>
                <a href="portofolio.php" class="block py-2.5 px-4 hover:bg-slate-700 rounded-lg transition">
                    <i class="fas fa-images mr-2"></i> Portofolio
                </a>
                <a href="testimoni.php" class="block py-2.5 px-4 hover:bg-slate-700 rounded-lg transition relative">
                    <i class="fas fa-star mr-2"></i> Testimoni
                    <?php if($pendingTestimonials > 0): ?>
                        <span class="absolute right-2 top-2 bg-yellow-500 text-white text-xs px-1.5 py-0.5 rounded-full"><?php echo $pendingTestimonials; ?></span>
                    <?php endif; ?>
                </a>
                <a href="bookings.php" class="block py-2.5 px-4 hover:bg-slate-700 rounded-lg transition">
                    <i class="fas fa-calendar-check mr-2"></i> Booking
                </a>
                <a href="settings.php" class="block py-2.5 px-4 hover:bg-slate-700 rounded-lg transition">
                    <i class="fas fa-cog mr-2"></i> Pengaturan
                </a>
                <a href="logout.php" class="block py-2.5 px-4 hover:bg-red-600 rounded-lg transition mt-8">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </nav>
            
            <div class="absolute bottom-4 left-4 right-4 bg-slate-800 rounded-lg p-3 text-xs">
                <i class="fas fa-user-shield mr-1"></i> Login sebagai Admin
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 ml-64">
            <div class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
                        <p class="text-sm text-gray-500">Selamat datang kembali, Admin!</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-500 text-xl cursor-pointer hover:text-pink-500 transition"></i>
                            <span class="absolute -top-1 -right-1 w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-pink-500 to-rose-600 rounded-full flex items-center justify-center text-white text-sm font-bold">
                                A
                            </div>
                            <span class="text-sm font-medium text-gray-700">Admin</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <?php if($msg == 'updated'): ?>
                    <div class="mb-4 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded animate-slideIn">
                        <i class="fas fa-check-circle mr-2"></i> Status booking berhasil diperbarui!
                    </div>
                <?php elseif($msg == 'deleted'): ?>
                    <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded animate-slideIn">
                        <i class="fas fa-trash mr-2"></i> Booking berhasil dihapus!
                    </div>
                <?php endif; ?>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="stat-card bg-gradient-to-r from-pink-500 to-pink-600 rounded-xl p-6 text-white shadow-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-pink-100 text-sm">Total Booking</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $totalBookings; ?></p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl"><i class="fas fa-calendar-check text-2xl"></i></div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white shadow-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-yellow-100 text-sm">Pending</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $pendingBookings; ?></p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl"><i class="fas fa-clock text-2xl"></i></div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white shadow-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-green-100 text-sm">Selesai</p>
                                <p class="text-3xl font-bold mt-2"><?php echo $completedBookings; ?></p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl"><i class="fas fa-check-circle text-2xl"></i></div>
                        </div>
                    </div>
                    
                    <div class="stat-card bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white shadow-lg">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-blue-100 text-sm">Pendapatan</p>
                                <p class="text-3xl font-bold mt-2">Rp <?php echo number_format($revenue ?: 0, 0, ',', '.'); ?></p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl"><i class="fas fa-money-bill-wave text-2xl"></i></div>
                        </div>
                    </div>
                </div>

                <!-- Second Row Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Portofolio</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalPortfolios; ?></p>
                            </div>
                            <div class="bg-pink-100 p-3 rounded-xl"><i class="fas fa-images text-pink-500 text-2xl"></i></div>
                        </div>
                        <a href="portofolio.php" class="mt-4 inline-block text-pink-500 text-sm hover:underline">Kelola Portofolio →</a>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Total Testimoni</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $totalTestimonials; ?></p>
                            </div>
                            <div class="bg-yellow-100 p-3 rounded-xl"><i class="fas fa-star text-yellow-500 text-2xl"></i></div>
                        </div>
                        <a href="testimoni.php" class="mt-4 inline-block text-pink-500 text-sm hover:underline">Kelola Testimoni →</a>
                    </div>
                    
                    <div class="bg-white rounded-xl p-6 shadow-sm hover:shadow-md transition">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-gray-500 text-sm">Testimoni Pending</p>
                                <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo $pendingTestimonials; ?></p>
                            </div>
                            <div class="bg-orange-100 p-3 rounded-xl"><i class="fas fa-spinner text-orange-500 text-2xl"></i></div>
                        </div>
                        <a href="testimoni.php?filter=pending" class="mt-4 inline-block text-pink-500 text-sm hover:underline">Approve Sekarang →</a>
                    </div>
                </div>

                <!-- Booking Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b bg-gradient-to-r from-pink-50 to-rose-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">
                                    <i class="fas fa-calendar-check text-pink-500 mr-2"></i>
                                    Booking Terbaru
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">Kelola semua booking customer</p>
                            </div>
                            <button onclick="window.location.href='bookings.php'" class="bg-pink-500 text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition text-sm">
                                <i class="fas fa-list mr-2"></i> Lihat Semua
                            </button>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr class="text-left">
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Acara</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Alamat</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">No. HP</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php if(count($recentBookings) > 0): ?>
                                    <?php foreach($recentBookings as $booking): ?>
                                    <?php
                                        $customerName = $booking['customer_name'] ?? $booking['nama'] ?? '-';
                                        $email = $booking['email'] ?? '-';
                                        $eventType = $booking['event_type'] ?? $booking['event'] ?? '-';
                                        $eventDate = $booking['event_date'] ?? $booking['tanggal'] ?? date('Y-m-d');
                                        
                                        // Alamat
                                        $location = '-';
                                        if(isset($booking['lokasi']) && !empty($booking['lokasi'])) $location = $booking['lokasi'];
                                        elseif(isset($booking['location']) && !empty($booking['location'])) $location = $booking['location'];
                                        elseif(isset($booking['alamat']) && !empty($booking['alamat'])) $location = $booking['alamat'];
                                        
                                        // No HP
                                        $phone = '-';
                                        if(isset($booking['no_hp']) && !empty($booking['no_hp'])) $phone = $booking['no_hp'];
                                        elseif(isset($booking['phone']) && !empty($booking['phone'])) $phone = $booking['phone'];
                                        elseif(isset($booking['no_telepon']) && !empty($booking['no_telepon'])) $phone = $booking['no_telepon'];
                                        elseif(isset($booking['whatsapp']) && !empty($booking['whatsapp'])) $phone = $booking['whatsapp'];
                                    ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-3">
                                            <div class="font-medium text-gray-900"><?php echo htmlspecialchars($customerName); ?></div>
                                            <div class="text-xs text-gray-500"><?php echo htmlspecialchars($email); ?></div>
                                        </td>
                                        <td class="px-6 py-3">
                                            <span class="px-2 py-1 text-xs rounded-full bg-pink-100 text-pink-600">
                                                <?php echo ucfirst(htmlspecialchars($eventType)); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-600">
                                            <?php echo date('d/m/Y', strtotime($eventDate)); ?>
                                        </td>
                                        <td class="px-6 py-3 text-sm text-gray-600 max-w-[180px] truncate" title="<?php echo htmlspecialchars($location); ?>">
                                            <i class="fas fa-map-marker-alt text-gray-400 mr-1"></i>
                                            <?php echo htmlspecialchars($location != '-' ? substr($location, 0, 25) . (strlen($location) > 25 ? '...' : '') : '-'); ?>
                                        </td>
                                        <td class="px-6 py-3">
                                            <?php if($phone && $phone != '-' && !empty($phone)): ?>
                                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $phone); ?>" target="_blank" class="text-green-600 hover:text-green-800 text-sm flex items-center gap-1">
                                                    <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($phone); ?>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-gray-400 text-sm">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-3">
                                            <form method="POST" class="inline-block">
                                                <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                <select name="new_status" onchange="this.form.submit()" class="status-badge text-sm px-3 py-1 rounded-full font-semibold border-0 cursor-pointer
                                                    <?php 
                                                        if($booking['status'] == 'pending') echo 'bg-yellow-100 text-yellow-700';
                                                        elseif($booking['status'] == 'completed') echo 'bg-green-100 text-green-700';
                                                        elseif($booking['status'] == 'cancelled') echo 'bg-red-100 text-red-700';
                                                        else echo 'bg-gray-100 text-gray-700';
                                                    ?>">
                                                    <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="completed" <?php echo $booking['status'] == 'completed' ? 'selected' : ''; ?>>Selesai</option>
                                                    <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                        <td class="px-6 py-3">
                                            <div class="flex gap-2">
                                                <button onclick='viewDetail(<?php echo json_encode([
                                                    'id' => $booking['id'],
                                                    'customer_name' => $customerName,
                                                    'email' => $email,
                                                    'phone' => $phone,
                                                    'event_type' => $eventType,
                                                    'event_date' => $eventDate,
                                                    'location' => $location,
                                                    'notes' => $booking['notes'] ?? $booking['catatan'] ?? '-',
                                                    'status' => $booking['status'],
                                                    'created_at' => $booking['created_at'] ?? date('Y-m-d H:i:s')
                                                ]); ?>)' class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <form method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                                    <button type="submit" name="delete_booking" class="text-red-600 hover:text-red-800">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                <?php if($phone && $phone != '-' && !empty($phone)): ?>
                                                <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $phone); ?>?text=Halo%20<?php echo urlencode($customerName); ?>%2C%20booking%20Anda%20telah%20kami%20terima." target="_blank" class="text-green-600 hover:text-green-800">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                            <i class="fas fa-inbox text-4xl mb-2 block"></i>
                                            Belum ada booking
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold mb-2">Quick WhatsApp</h3>
                                <p class="text-purple-100 text-sm">Kirim pesan cepat ke customer</p>
                            </div>
                            <i class="fas fa-comment-dots text-4xl opacity-50"></i>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <input type="text" id="quickMessage" placeholder="Pesan cepat..." class="flex-1 px-3 py-2 rounded-lg text-gray-800 text-sm">
                            <button onclick="sendQuickMessage()" class="bg-white text-pink-500 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                                Kirim
                            </button>
                        </div>
                    </div>
                    
                    <div class="bg-gradient-to-r from-teal-500 to-cyan-500 rounded-xl p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-xl font-bold mb-2">Info Penting</h3>
                                <p class="text-teal-100 text-sm">Tips & update terbaru</p>
                            </div>
                            <i class="fas fa-lightbulb text-4xl opacity-50"></i>
                        </div>
                        <div class="mt-4">
                            <ul class="text-sm space-y-1">
                                <li><i class="fas fa-check-circle mr-2 text-xs"></i> Wedding Makeup: Rp 2.500.000</li>
                                <li><i class="fas fa-check-circle mr-2 text-xs"></i> Graduation: Rp 450.000</li>
                                <li><i class="fas fa-check-circle mr-2 text-xs"></i> Party Makeup: Rp 850.000</li>
                                <li><i class="fas fa-check-circle mr-2 text-xs"></i> Photoshoot: Rp 1.200.000</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Booking -->
    <div id="detailModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center">
        <div class="bg-white rounded-2xl max-w-2xl w-full mx-4 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-info-circle text-pink-500 mr-2"></i>
                    Detail Booking
                </h3>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 text-3xl">&times;</button>
            </div>
            <div id="modalContent" class="space-y-3 max-h-96 overflow-y-auto"></div>
            <button onclick="closeDetailModal()" class="mt-6 w-full bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 transition">
                Tutup
            </button>
        </div>
    </div>

    <script>
        function viewDetail(booking) {
            const modal = document.getElementById('detailModal');
            const content = document.getElementById('modalContent');
            
            const statusText = booking.status === 'pending' ? '⏳ Pending' : 
                              booking.status === 'completed' ? '✅ Selesai' : '❌ Dibatalkan';
            const statusClass = booking.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                                booking.status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700';
            
            content.innerHTML = `
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Nama Lengkap</p>
                    <p class="font-semibold text-gray-800">${booking.customer_name || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Email</p>
                    <p class="font-semibold text-gray-800">${booking.email || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">No. WhatsApp / HP</p>
                    <p class="font-semibold text-gray-800">${booking.phone || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Jenis Acara</p>
                    <p class="font-semibold text-gray-800 capitalize">${booking.event_type || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Tanggal Acara</p>
                    <p class="font-semibold text-gray-800">${booking.event_date ? new Date(booking.event_date).toLocaleDateString('id-ID') : '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Alamat / Lokasi</p>
                    <p class="font-semibold text-gray-800">${booking.location || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Catatan</p>
                    <p class="font-semibold text-gray-800">${booking.notes || '-'}</p>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Status</p>
                    <span class="inline-block px-2 py-1 rounded-full text-xs font-semibold ${statusClass}">${statusText}</span>
                </div>
                <div class="bg-gray-50 p-3 rounded-lg">
                    <p class="text-xs text-gray-500">Dibuat Pada</p>
                    <p class="font-semibold text-gray-800">${booking.created_at ? new Date(booking.created_at).toLocaleString('id-ID') : '-'}</p>
                </div>
            `;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDetailModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function sendQuickMessage() {
            const message = document.getElementById('quickMessage').value;
            if(message.trim() === '') {
                alert('Masukkan pesan terlebih dahulu!');
                return;
            }
            window.open(`https://wa.me/?text=${encodeURIComponent(message)}`, '_blank');
        }

        document.getElementById('detailModal').addEventListener('click', function(e) {
            if(e.target === this) closeDetailModal();
        });
    </script>
</body>
</html>