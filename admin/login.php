<?php
session_start();

// Koneksi database
$host = 'localhost';
$dbname = 'glamour_makeup';
$username_db = 'root';
$password_db = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username_db, $password_db);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Cek dengan MD5
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = MD5(?)");
    $stmt->execute([$username, $password]);
    $admin = $stmt->fetch();
    
    if($admin) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Glamour Makeup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-pink-100 to-rose-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl p-8 w-full max-w-md">
        <div class="text-center mb-8">
            <i class="fas fa-brush text-pink-500 text-5xl mb-3"></i>
            <h1 class="text-2xl font-bold text-pink-500">GlamourMakeup</h1>
            <p class="text-gray-500">Admin Panel</p>
        </div>
        
        <?php if($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 border border-red-200">
                <i class="fas fa-exclamation-triangle mr-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="mb-3">
                <label class="block text-sm font-medium mb-1 text-gray-700">Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required 
                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>git 
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1 text-gray-700">Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required 
                       class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500">
            </div>
            <button type="submit" class="w-full bg-pink-500 text-white py-3 rounded-lg font-bold hover:bg-pink-600 transition">
                <i class="fas fa-sign-in-alt mr-2"></i> Login
            </button>
        </form>
        
        <p class="text-center text-sm text-gray-500 mt-4">
            <i class="fas fa-info-circle"></i> Username: admin | Password: admin123
        </p>
    </div>
</body>
</html>