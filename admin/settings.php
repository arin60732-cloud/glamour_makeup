<?php
session_start();
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
require_once '../config/database.php';

// Proses update settings
if(isset($_POST['update'])) {
    $whatsapp = $_POST['whatsapp_number'];
    $instagram = $_POST['instagram_url'];
    $hero_title = $_POST['hero_title'];
    $hero_subtitle = $_POST['hero_subtitle'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    // Update atau insert setiap setting
    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    
    $stmt->execute(['whatsapp_number', $whatsapp, $whatsapp]);
    $stmt->execute(['instagram_url', $instagram, $instagram]);
    $stmt->execute(['hero_title', $hero_title, $hero_title]);
    $stmt->execute(['hero_subtitle', $hero_subtitle, $hero_subtitle]);
    $stmt->execute(['email', $email, $email]);
    $stmt->execute(['address', $address, $address]);
    $stmt->execute(['phone', $phone, $phone]);
    
    $success = "Pengaturan berhasil disimpan!";
    
    // Refresh settings
    $settings = getSettings($pdo);
}

// Ambil semua settings
$allSettings = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
$settingValues = [];
foreach($allSettings as $s) {
    $settingValues[$s['setting_key']] = $s['setting_value'];
}

// Default values jika belum ada
$whatsapp = $settingValues['whatsapp_number'] ?? '628123456789';
$instagram = $settingValues['instagram_url'] ?? 'https://instagram.com/glamourmakeup';
$hero_title = $settingValues['hero_title'] ?? 'Tampil Sempurna di Setiap Momen Spesial Anda';
$hero_subtitle = $settingValues['hero_subtitle'] ?? 'Sentuhan makeup profesional dari Glamour Makeup untuk Pernikahan, Wisuda, atau Acara Pesta langsung ke lokasi Anda.';
$email = $settingValues['email'] ?? 'info@glamourmakeup.com';
$address = $settingValues['address'] ?? 'Jakarta, Indonesia';
$phone = $settingValues['phone'] ?? '(021) 1234 5678';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengaturan - Admin Glamour Makeup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <div class="w-64 bg-slate-900 text-white p-6">
            <h2 class="text-xl font-bold mb-8 text-pink-400">
                <i class="fas fa-brush"></i> GlamourMakeup
            </h2>
            <nav class="space-y-2">
                <a href="dashboard.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-chart-line mr-2"></i> Dashboard
                </a>
                <a href="portofolio.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-images mr-2"></i> Portofolio
                </a>
                <a href="testimoni.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-star mr-2"></i> Testimoni
                </a>
                <a href="bookings.php" class="block py-2 px-4 hover:bg-slate-700 rounded-lg">
                    <i class="fas fa-calendar-check mr-2"></i> Booking
                </a>
                <a href="settings.php" class="block py-2 px-4 bg-pink-500 rounded-lg">
                    <i class="fas fa-cog mr-2"></i> Pengaturan
                </a>
                <a href="logout.php" class="block py-2 px-4 hover:bg-red-600 rounded-lg mt-8">
                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                </a>
            </nav>
        </div>
        
        <!-- MAIN CONTENT -->
        <div class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Pengaturan Website</h1>
            
            <?php if(isset($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center">
                    <i class="fas fa-check-circle mr-2"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <!-- Informasi Kontak -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">
                        <i class="fas fa-phone-alt text-pink-500 mr-2"></i> Informasi Kontak
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                <i class="fab fa-whatsapp text-green-500 mr-1"></i> Nomor WhatsApp
                            </label>
                            <input type="text" name="whatsapp_number" value="<?php echo $whatsapp; ?>" 
                                   class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                            <p class="text-xs text-gray-400 mt-1">Format: 628xxxxxxxxx (tanpa tanda +)</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                <i class="fab fa-instagram text-pink-500 mr-1"></i> Instagram URL
                            </label>
                            <input type="url" name="instagram_url" value="<?php echo $instagram; ?>" 
                                   class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                <i class="fas fa-envelope text-blue-500 mr-1"></i> Email
                            </label>
                            <input type="email" name="email" value="<?php echo $email; ?>" 
                                   class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                <i class="fas fa-phone text-blue-500 mr-1"></i> Telepon
                            </label>
                            <input type="text" name="phone" value="<?php echo $phone; ?>" 
                                   class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium mb-1 text-gray-700">
                                <i class="fas fa-map-marker-alt text-red-500 mr-1"></i> Alamat
                            </label>
                            <input type="text" name="address" value="<?php echo $address; ?>" 
                                   class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
                        </div>
                    </div>
                </div>
                
                <!-- Hero Section Settings -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">
                        <i class="fas fa-image text-pink-500 mr-2"></i> Hero Section
                    </h2>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Judul Utama (Hero Title)</label>
                            <textarea name="hero_title" rows="2" 
                                      class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"><?php echo $hero_title; ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1 text-gray-700">Subtitle</label>
                            <textarea name="hero_subtitle" rows="3" 
                                      class="w-full p-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500"><?php echo $hero_subtitle; ?></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Preview -->
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold mb-4 border-b pb-2">
                        <i class="fas fa-eye text-pink-500 mr-2"></i> Preview
                    </h2>
                    <div class="bg-gradient-to-br from-pink-50 to-rose-100 p-4 rounded-lg">
                        <div class="text-center">
                            <div class="text-lg font-bold text-pink-500 mb-1">🔍 Preview Hero Section:</div>
                            <div class="font-bold text-slate-800" id="previewTitle"><?php echo $hero_title; ?></div>
                            <div class="text-sm text-slate-500 mt-1" id="previewSubtitle"><?php echo $hero_subtitle; ?></div>
                            <div class="mt-2">
                                <span class="inline-block bg-pink-500 text-white text-xs px-3 py-1 rounded-full">Booking Sekarang</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Simpan -->
                <div class="flex justify-end">
                    <button type="submit" name="update" class="bg-pink-500 text-white px-6 py-3 rounded-lg font-bold hover:bg-pink-600 transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
            
            <!-- Informasi Tambahan -->
            <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
                <h3 class="font-bold text-blue-800 mb-2">
                    <i class="fas fa-info-circle"></i> Informasi
                </h3>
                <ul class="text-sm text-blue-700 space-y-1">
                    <li>• Nomor WhatsApp akan digunakan untuk tombol "Chat Admin" di halaman utama</li>
                    <li>• Hero Title dan Subtitle akan tampil di bagian atas halaman utama</li>
                    <li>• Perubahan akan langsung terlihat setelah menyimpan</li>
                </ul>
            </div>
        </div>
    </div>
    
    <script>
    // Live preview
    const titleInput = document.querySelector('textarea[name="hero_title"]');
    const subtitleInput = document.querySelector('textarea[name="hero_subtitle"]');
    const previewTitle = document.getElementById('previewTitle');
    const previewSubtitle = document.getElementById('previewSubtitle');
    
    if(titleInput) {
        titleInput.addEventListener('input', function() {
            previewTitle.textContent = this.value || '(kosong)';
        });
    }
    
    if(subtitleInput) {
        subtitleInput.addEventListener('input', function() {
            previewSubtitle.textContent = this.value || '(kosong)';
        });
    }
    </script>
</body>
</html>