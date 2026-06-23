<?php
session_start();
// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

require_once '../config/database.php';

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Cek login di database table admin
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    
    if($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Glamour Makeup</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .animate-fadeUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fade {
            animation: fadeIn 1s ease-out forwards;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #fbcfe8 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .input-group {
            transition: all 0.3s ease;
        }
        
        .input-group:focus-within {
            transform: translateX(5px);
        }
        
        .input-group input:focus {
            box-shadow: none;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.4);
        }
        
        .social-icon {
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 10px -3px rgba(0, 0, 0, 0.1);
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            border-radius: 10px;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <!-- Background Decoration -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-rose-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-20"></div>
            
            <!-- Floating shapes -->
            <div class="absolute top-20 left-10 w-16 h-16 bg-pink-400 rounded-full opacity-10 animate-float"></div>
            <div class="absolute bottom-20 right-10 w-24 h-24 bg-rose-400 rounded-full opacity-10 animate-float" style="animation-delay: 1.5s;"></div>
            <div class="absolute top-40 right-20 w-12 h-12 bg-pink-300 rounded-lg opacity-10 animate-float" style="animation-delay: 0.5s;"></div>
        </div>
        
        <div class="max-w-6xl w-full mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 bg-white rounded-3xl shadow-2xl overflow-hidden animate-fadeUp">
                
                <!-- Left Side - Branding -->
                <div class="bg-gradient-to-br from-pink-500 to-rose-600 p-8 lg:p-12 flex flex-col justify-between text-white">
                    <div>
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                                <i class="fas fa-magic text-white text-2xl"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold tracking-tight">Glamour<span class="font-light">Makeup</span></h2>
                                <p class="text-pink-200 text-sm">Admin Panel</p>
                            </div>
                        </div>
                        
                        <h3 class="text-3xl font-bold mb-4">Selamat Datang!</h3>
                        <p class="text-pink-100 mb-6 leading-relaxed">
                            Akses dashboard admin untuk mengelola portofolio, testimoni, booking customer, dan pengaturan website Glamour Makeup.
                        </p>
                        
                        <div class="space-y-3 mb-8">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-sm"></i>
                                </div>
                                <span class="text-sm">Kelola Portofolio Makeup</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-sm"></i>
                                </div>
                                <span class="text-sm">Review & Approve Testimoni</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-sm"></i>
                                </div>
                                <span class="text-sm">Monitor Booking Customer</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-sm"></i>
                                </div>
                                <span class="text-sm">Update Pengaturan Website</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Stats Preview -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/20">
                        <div class="text-center">
                            <div class="text-2xl font-bold">500+</div>
                            <div class="text-xs text-pink-200">Customer</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold">100+</div>
                            <div class="text-xs text-pink-200">Portofolio</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold">4.9</div>
                            <div class="text-xs text-pink-200">Rating</div>
                        </div>
                    </div>
                    
                    <!-- Quote -->
                    <div class="mt-6 pt-4 border-t border-white/20">
                        <p class="text-sm italic text-pink-100">"Makeup adalah seni, dan seni adalah tentang mengekspresikan kecantikan diri sendiri."</p>
                    </div>
                </div>
                
                <!-- Right Side - Login Form -->
                <div class="p-8 lg:p-12 glass-card">
                    <div class="text-center mb-8">
                        <div class="w-20 h-20 bg-gradient-to-br from-pink-100 to-rose-100 rounded-3xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <i class="fas fa-user-shield text-4xl gradient-text"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800">Login Admin</h3>
                        <p class="text-gray-500 text-sm mt-1">Masukkan kredensial Anda untuk mengakses dashboard</p>
                    </div>
                    
                    <?php if($error): ?>
                        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg animate-fade">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                                <p class="text-red-700 text-sm"><?php echo $error; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($success): ?>
                        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg animate-fade">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-check-circle text-green-500"></i>
                                <p class="text-green-700 text-sm"><?php echo $success; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="space-y-5">
                        <div class="input-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-pink-500 mr-1"></i> Username
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="username" required 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition"
                                    placeholder="Masukkan username">
                            </div>
                        </div>
                        
                        <div class="input-group">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock text-pink-500 mr-1"></i> Password
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                                </div>
                                <input type="password" name="password" required 
                                    class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:border-pink-500 focus:ring-2 focus:ring-pink-200 outline-none transition"
                                    placeholder="Masukkan password">
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="w-4 h-4 text-pink-500 rounded focus:ring-pink-500">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm text-pink-500 hover:text-pink-600 transition">Lupa password?</a>
                        </div>
                        
                        <button type="submit" class="btn-login w-full py-3 rounded-xl text-white font-semibold flex items-center justify-center gap-2">
                            <i class="fas fa-sign-in-alt"></i>
                            Login Sekarang
                        </button>
                    </form>
                    
                    <div class="mt-8 text-center">
                        <p class="text-xs text-gray-400">
                            <i class="fas fa-shield-alt mr-1"></i> 
                            Sistem aman dan terenkripsi
                        </p>
                    </div>
                    
                    <!-- Social/Demo Credentials -->
                    <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                        <p class="text-xs text-gray-500 text-center mb-2">Demo Credentials</p>
                        <div class="flex justify-center gap-4 text-xs">
                            <div class="text-center">
                                <span class="font-mono text-gray-600">admin</span>
                                <span class="text-gray-400 mx-1">/</span>
                                <span class="font-mono text-gray-600">password123</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="text-center mt-8 text-gray-500 text-sm">
                <p>&copy; 2026 Glamour Makeup - Professional Makeup Artist. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>