<?php
session_start();

// Cek login
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Koneksi database
require_once '../config/database.php';

// CEK KONEKSI DATABASE
if (!isset($pdo)) {
    die("Error: Koneksi database gagal. Cek file config/database.php");
}

// HAPUS DATA
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $sql = "DELETE FROM portofolio WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header('Location: portofolio.php');
    exit();
}

// TAMBAH DATA
if(isset($_POST['tambah'])) {
    $sql = "INSERT INTO portofolio (title, category, location, price, rating, image_url) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'],
        $_POST['category'],
        $_POST['location'],
        $_POST['price'],
        $_POST['rating'],
        $_POST['image_url']
    ]);
    header('Location: portofolio.php');
    exit();
}

// EDIT DATA
if(isset($_POST['edit'])) {
    $sql = "UPDATE portofolio SET title=?, category=?, location=?, price=?, rating=?, image_url=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'],
        $_POST['category'],
        $_POST['location'],
        $_POST['price'],
        $_POST['rating'],
        $_POST['image_url'],
        $_POST['id']
    ]);
    header('Location: portofolio.php');
    exit();
}

// Ambil semua data
$data = $pdo->query("SELECT * FROM portofolio ORDER BY id DESC")->fetchAll();

// Data untuk edit
$edit = null;
if(isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM portofolio WHERE id = ?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Portofolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- SIDEBAR -->
        <div class="w-64 bg-gray-900 text-white min-h-screen p-5">
            <h2 class="text-xl font-bold mb-5">Admin Panel</h2>
            <ul>
                <li class="mb-2"><a href="dashboard.php" class="block p-2 hover:bg-gray-700 rounded">Dashboard</a></li>
                <li class="mb-2"><a href="portofolio.php" class="block p-2 bg-pink-600 rounded">Portofolio</a></li>
                <li class="mb-2"><a href="testimoni.php" class="block p-2 hover:bg-gray-700 rounded">Testimoni</a></li>
                <li class="mb-2"><a href="bookings.php" class="block p-2 hover:bg-gray-700 rounded">Booking</a></li>
                <li class="mt-10"><a href="logout.php" class="block p-2 bg-red-600 rounded">Logout</a></li>
            </ul>
        </div>
        
        <!-- CONTENT -->
        <div class="flex-1 p-6">
            <h1 class="text-2xl font-bold mb-5">Kelola Portofolio</h1>
            
            <!-- FORM TAMBAH/EDIT -->
            <div class="bg-white p-5 rounded shadow mb-5">
                <h2 class="font-bold mb-3"><?php echo $edit ? 'Edit' : 'Tambah'; ?> Portofolio</h2>
                <form method="POST">
                    <?php if($edit): ?>
                        <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm">Judul</label>
                            <input type="text" name="title" value="<?php echo $edit['title'] ?? ''; ?>" class="w-full p-2 border rounded" required>
                        </div>
                        <div>
                            <label class="block text-sm">Kategori</label>
                            <select name="category" class="w-full p-2 border rounded">
                                <option value="wedding" <?php echo ($edit['category'] ?? '') == 'wedding' ? 'selected' : ''; ?>>Wedding</option>
                                <option value="graduation" <?php echo ($edit['category'] ?? '') == 'graduation' ? 'selected' : ''; ?>>Graduation</option>
                                <option value="party" <?php echo ($edit['category'] ?? '') == 'party' ? 'selected' : ''; ?>>Party</option>
                                <option value="photoshoot" <?php echo ($edit['category'] ?? '') == 'photoshoot' ? 'selected' : ''; ?>>Photoshoot</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm">Lokasi</label>
                            <input type="text" name="location" value="<?php echo $edit['location'] ?? ''; ?>" class="w-full p-2 border rounded">
                        </div>
                        <div>
                            <label class="block text-sm">Harga</label>
                            <input type="number" name="price" value="<?php echo $edit['price'] ?? ''; ?>" class="w-full p-2 border rounded">
                        </div>
                        <div>
                            <label class="block text-sm">Rating</label>
                            <input type="number" step="0.1" name="rating" value="<?php echo $edit['rating'] ?? 5; ?>" class="w-full p-2 border rounded">
                        </div>
                        <div>
                            <label class="block text-sm">URL Gambar</label>
                            <input type="text" name="image_url" value="<?php echo $edit['image_url'] ?? ''; ?>" class="w-full p-2 border rounded">
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <?php if($edit): ?>
                            <button type="submit" name="edit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                            <a href="portofolio.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
                        <?php else: ?>
                            <button type="submit" name="tambah" class="bg-pink-500 text-white px-4 py-2 rounded">Simpan</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- TABEL DATA -->
            <div class="bg-white p-5 rounded shadow">
                <h2 class="font-bold mb-3">Daftar Portofolio</h2>
                
                <?php if(count($data) == 0): ?>
                    <p class="text-gray-500 text-center py-5">Belum ada data. Silakan tambah portofolio.</p>
                <?php else: ?>
                    <table class="w-full">
                        <thead class="border-b">
                            <tr>
                                <th class="text-left py-2">ID</th>
                                <th class="text-left py-2">Gambar</th>
                                <th class="text-left py-2">Judul</th>
                                <th class="text-left py-2">Kategori</th>
                                <th class="text-left py-2">Harga</th>
                                <th class="text-left py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($data as $row): ?>
                            <tr class="border-b">
                                <td class="py-2"><?php echo $row['id']; ?></td>
                                <td class="py-2">
                                    <?php if($row['image_url']): ?>
                                        <img src="<?php echo $row['image_url']; ?>" class="w-10 h-10 object-cover rounded">
                                    <?php else: ?>
                                        <div class="w-10 h-10 bg-gray-200 rounded"></div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-2"><?php echo $row['title']; ?></td>
                                <td class="py-2"><?php echo $row['category']; ?></td>
                                <td class="py-2">Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
                                <td class="py-2">
                                    <a href="?edit=<?php echo $row['id']; ?>" class="text-blue-500">Edit</a>
                                    <a href="?hapus=<?php echo $row['id']; ?>" class="text-red-500 ml-2" onclick="return confirm('Yakin hapus?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>