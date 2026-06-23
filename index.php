<?php
require_once 'config/database.php';

// Ambil data testimoni
$stmtTesti = $pdo->query("SELECT * FROM testimoni WHERE is_approved = 1 ORDER BY id DESC LIMIT 6");
$testimonials = $stmtTesti->fetchAll();

// Harga per paket
$hargaPaket = [
    'wedding' => 2500000,
    'graduation' => 450000,
    'party' => 850000,
    'photoshoot' => 1200000
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Glamour Makeup - Professional Makeup Artist</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        h1, h2, h3, .playfair, .logo-glamour {
            font-family: 'Playfair Display', serif;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        
        @keyframes flutter {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-5px) rotate(-5deg); }
            75% { transform: translateY(5px) rotate(5deg); }
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .animate-fadeUp {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        .animate-fadeLeft {
            animation: fadeInLeft 0.8s ease-out forwards;
        }
        
        .animate-fadeRight {
            animation: fadeInRight 0.8s ease-out forwards;
        }
        
        .animate-scale {
            animation: scaleIn 0.6s ease-out forwards;
        }
        
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        
        .animate-flutter {
            animation: flutter 3s ease-in-out infinite;
        }
        
        .delay-100 { animation-delay: 0.1s; opacity: 0; }
        .delay-200 { animation-delay: 0.2s; opacity: 0; }
        .delay-300 { animation-delay: 0.3s; opacity: 0; }
        .delay-400 { animation-delay: 0.4s; opacity: 0; }
        .delay-500 { animation-delay: 0.5s; opacity: 0; }
        
        .gradient-bg {
            background: linear-gradient(135deg, #fff5f7 0%, #ffe4e9 50%, #ffd6e0 100%);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .service-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .service-card:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 30px 40px -20px rgba(236, 72, 153, 0.4);
        }
        
        .testimonial-card {
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 30px -15px rgba(236, 72, 153, 0.3);
        }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2.5px;
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            transition: width 0.3s ease;
            border-radius: 10px;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(236, 72, 153, 0.5);
        }
        
        .btn-outline {
            border: 2px solid #ec4899;
            transition: all 0.3s ease;
        }
        
        .btn-outline:hover {
            background: #ec4899;
            color: white;
            transform: translateY(-3px);
        }
        
        .input-focus:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.2);
        }
        
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #ffe4e9;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            border-radius: 10px;
        }
        
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .loading.active {
            display: flex;
        }
        
        .spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #ffe4e9;
            border-top: 4px solid #ec4899;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        .floating-heart {
            position: absolute;
            font-size: 20px;
            color: #ec4899;
            opacity: 0.3;
            pointer-events: none;
        }
        
        .floating-butterfly {
            position: absolute;
            font-size: 24px;
            pointer-events: none;
            opacity: 0.25;
        }
        
        /* Hero Logo Style */
        .hero-logo {
            text-align: center;
        }
        .hero-logo .butterfly-icon {
            font-size: 80px;
            color: #ec4899;
            display: inline-block;
            filter: drop-shadow(0 10px 15px rgba(236, 72, 153, 0.3));
        }
        .hero-logo .main-title {
            font-size: 72px;
            font-weight: 800;
            letter-spacing: 4px;
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: -15px;
            margin-top: 10px;
        }
        .hero-logo .sub-title {
            font-size: 28px;
            font-weight: 400;
            letter-spacing: 8px;
        }
        .hero-logo .tagline {
            font-size: 14px;
            letter-spacing: 6px;
            color: #f472b6;
        }
        .hero-logo .divider {
            width: 80px;
            height: 2px;
            background: linear-gradient(135deg, #ec4899, #f43f5e);
            margin: 20px auto;
        }
        
        @media (max-width: 768px) {
            .hero-logo .butterfly-icon { font-size: 60px; }
            .hero-logo .main-title { font-size: 48px; }
            .hero-logo .sub-title { font-size: 20px; letter-spacing: 4px; }
            .hero-logo .tagline { font-size: 10px; letter-spacing: 3px; }
        }
        
        /* Booking Form lebih kecil */
        .booking-container {
            max-width: 900px;
            margin: 0 auto;
        }
        .booking-form-card {
            padding: 1.5rem;
        }
        @media (max-width: 768px) {
            .booking-form-card {
                padding: 1rem;
            }
        }

        /* Service Card tanpa gambar - background gradient */
        .service-card.no-image {
            background: linear-gradient(135deg, #ffffff 0%, #fef2f6 100%);
        }
        .service-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .service-card:hover .service-icon-wrapper {
            transform: scale(1.05);
        }
        .service-card .service-header {
            padding-top: 1rem;
        }
    </style>
</head>
<body class="gradient-bg">
    
    <!-- Loading -->
    <div id="loading" class="loading">
        <div class="spinner"></div>
    </div>

    <!-- Floating Butterflies & Hearts -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="floating-butterfly animate-flutter" style="top: 10%; left: 3%; animation-duration: 4s;">🦋</div>
        <div class="floating-butterfly animate-flutter" style="top: 20%; right: 5%; animation-duration: 5s; animation-delay: 1s;">🦋</div>
        <div class="floating-butterfly animate-flutter" style="bottom: 15%; left: 8%; animation-duration: 4.5s; animation-delay: 0.5s;">🦋</div>
        <div class="floating-butterfly animate-flutter" style="bottom: 30%; right: 10%; animation-duration: 3.5s; animation-delay: 2s;">🦋</div>
        <div class="floating-butterfly animate-flutter" style="top: 40%; left: 12%; animation-duration: 5.5s; animation-delay: 1.5s;">🦋</div>
        <div class="floating-heart" style="top: 15%; left: 5%; animation: float 6s ease-in-out infinite;">🌸</div>
        <div class="floating-heart" style="top: 25%; right: 8%; animation: float 5s ease-in-out infinite 1s;">💕</div>
        <div class="floating-heart" style="bottom: 20%; left: 10%; animation: float 7s ease-in-out infinite 2s;">✨</div>
        <div class="floating-heart" style="top: 50%; right: 3%; animation: float 4.5s ease-in-out infinite 0.5s;">🌸</div>
        <div class="floating-heart" style="bottom: 35%; right: 15%; animation: float 5.5s ease-in-out infinite 1.5s;">💖</div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-md py-4 shadow-sm transition-all duration-300 border-b border-pink-100">
        <div class="max-w-7xl mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-3 cursor-pointer group" onclick="scrollToSection('home')">
                <i class="fas fa-butterfly text-3xl text-pink-500 group-hover:scale-110 transition duration-300"></i>
                <div>
                    <div class="text-xl font-bold playfair leading-tight">
                        <span class="text-pink-500">Glamour</span><span class="text-slate-800 text-sm">MAKEUP</span>
                    </div>
                    <div class="text-[10px] text-gray-400 tracking-wider">BEAUTY ARTISTRY</div>
                </div>
            </div>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="#home" class="nav-link text-slate-600 hover:text-pink-500 transition font-medium">Beranda</a>
                <a href="#services" class="nav-link text-slate-600 hover:text-pink-500 transition font-medium">Layanan</a>
                <a href="#booking" class="nav-link text-slate-600 hover:text-pink-500 transition font-medium">Booking</a>
                <a href="#testimonials" class="nav-link text-slate-600 hover:text-pink-500 transition font-medium">Testimoni</a>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="admin/index.php" class="hidden md:flex bg-white border border-pink-300 text-pink-500 px-4 py-2 rounded-full hover:bg-pink-500 hover:text-white transition-all duration-300 text-sm items-center gap-2">
                    <i class="fas fa-user-shield"></i> Admin
                </a>
                <button onclick="scrollToSection('booking')" class="btn-primary text-white px-5 py-2.5 rounded-full shadow-md flex items-center gap-2 text-sm font-semibold">
                    <i class="fab fa-whatsapp"></i> Booking Now
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="min-h-screen pt-32 pb-20 px-6 flex items-center relative overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-64 h-64 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"></div>
            <div class="absolute bottom-20 right-10 w-80 h-80 bg-rose-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float" style="animation-delay: 2s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-pink-100 rounded-full filter blur-3xl opacity-20"></div>
        </div>
        
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="animate-fadeLeft">
                    <div class="inline-flex items-center gap-2 bg-white/60 backdrop-blur-sm rounded-full px-4 py-1.5 mb-6 border border-pink-200">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-pink-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-pink-500"></span>
                        </span>
                        <span class="text-pink-600 text-sm font-medium">🦋 Professional Makeup Artist 🦋</span>
                    </div>
                    
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-slate-800 leading-tight playfair">
                        Tampil Sempurna di <br> 
                        <span class="gradient-text">Setiap Momen Spesial</span>
                    </h1>
                    
                    <p class="text-lg text-slate-600 mb-8 leading-relaxed">
                        Sentuhan makeup profesional untuk pernikahan, wisuda, pesta, atau photoshoot. 
                        Layanan home service, datang ke lokasi Anda dengan produk premium internasional.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <button onclick="scrollToSection('booking')" class="btn-primary text-white px-8 py-4 rounded-2xl font-bold text-lg shadow-lg flex items-center gap-2">
                            <i class="fas fa-calendar-check"></i> Booking Sekarang
                        </button>
                        <button onclick="scrollToSection('services')" class="btn-outline text-pink-500 px-8 py-4 rounded-2xl font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-heart"></i> Lihat Layanan
                        </button>
                    </div>
                    
                    <div class="flex flex-wrap items-center gap-6 mt-10 pt-6 border-t border-pink-200">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-star text-yellow-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">500+</p>
                                <p class="text-xs text-slate-500">Customer Puas</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-clock text-pink-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">12+ Jam</p>
                                <p class="text-xs text-slate-500">Tahan Lama</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-truck text-pink-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">Home Service</p>
                                <p class="text-xs text-slate-500">Datang ke Lokasi</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-certificate text-pink-400 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-bold text-slate-800">Premium</p>
                                <p class="text-xs text-slate-500">Produk Internasional</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - LOGO KUPU-KUPU -->
                <div class="relative animate-fadeRight flex justify-center items-center">
                    <div class="hero-logo relative z-10 animate-float">
                        <i class="fas fa-butterfly butterfly-icon"></i>
                        <div class="main-title">Glamour</div>
                        <div class="sub-title tracking-widest">MAKEUP</div>
                        <div class="divider"></div>
                        <div class="tagline tracking-[0.3em] text-pink-400 text-sm mt-3">BEAUTY ARTISTRY</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section - TANPA GAMBAR/FOTO -->
    <section id="services" class="py-16 max-w-7xl mx-auto px-6 relative">
        <div class="text-center mb-10">
            <span class="text-pink-500 font-semibold text-sm uppercase tracking-wider">🦋 Our Services 🦋</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4 playfair">Layanan Kami</h2>
            <p class="text-slate-500 max-w-2xl mx-auto">Pilih kategori yang sesuai dengan acara Anda</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Wedding - Tanpa Gambar -->
            <div onclick="selectPackage('wedding', 2500000)" class="service-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer border border-pink-100 transition-all hover:shadow-2xl">
                <div class="service-header p-6 text-center">
                    <div class="service-icon-wrapper bg-gradient-to-br from-pink-100 to-pink-200 mx-auto mb-4">
                        <i class="fas fa-heart text-4xl text-pink-500"></i>
                    </div>
                    <h3 class="font-bold text-xl text-slate-800 mb-1">Wedding Makeup</h3>
                    <div class="w-16 h-0.5 bg-gradient-to-r from-pink-400 to-rose-500 mx-auto my-3"></div>
                    <p class="text-pink-500 font-bold text-2xl mt-2">Rp 2.500.000</p>
                    <p class="text-slate-400 text-xs mt-1">✨ Makeup Pengantin Premium</p>
                    <p class="text-slate-400 text-xs">💄 Trial Makeup + Revisi</p>
                    <p class="text-slate-400 text-xs">🌸 Long Lasting 12+ Jam</p>
                    <button class="mt-4 btn-primary text-white px-5 py-2 rounded-full text-sm font-semibold flex items-center justify-center gap-2 mx-auto">
                        Pilih Paket <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
            
            <!-- Graduation - Tanpa Gambar -->
            <div onclick="selectPackage('graduation', 450000)" class="service-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer border border-pink-100 transition-all hover:shadow-2xl">
                <div class="service-header p-6 text-center">
                    <div class="service-icon-wrapper bg-gradient-to-br from-blue-100 to-cyan-100 mx-auto mb-4">
                        <i class="fas fa-graduation-cap text-4xl text-blue-500"></i>
                    </div>
                    <h3 class="font-bold text-xl text-slate-800 mb-1">Graduation Makeup</h3>
                    <div class="w-16 h-0.5 bg-gradient-to-r from-blue-400 to-cyan-500 mx-auto my-3"></div>
                    <p class="text-pink-500 font-bold text-2xl mt-2">Rp 450.000</p>
                    <p class="text-slate-400 text-xs mt-1">🎓 Makeup Wisuda Natural Glow</p>
                    <p class="text-slate-400 text-xs">📸 Foto Siap Tampil Cantik</p>
                    <p class="text-slate-400 text-xs">⏱️ Durasi 1-2 Jam</p>
                    <button class="mt-4 btn-primary text-white px-5 py-2 rounded-full text-sm font-semibold flex items-center justify-center gap-2 mx-auto">
                        Pilih Paket <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
            
            <!-- Party - Tanpa Gambar -->
            <div onclick="selectPackage('party', 850000)" class="service-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer border border-pink-100 transition-all hover:shadow-2xl">
                <div class="service-header p-6 text-center">
                    <div class="service-icon-wrapper bg-gradient-to-br from-purple-100 to-indigo-100 mx-auto mb-4">
                        <i class="fas fa-champagne-glasses text-4xl text-purple-500"></i>
                    </div>
                    <h3 class="font-bold text-xl text-slate-800 mb-1">Party Makeup</h3>
                    <div class="w-16 h-0.5 bg-gradient-to-r from-purple-400 to-indigo-500 mx-auto my-3"></div>
                    <p class="text-pink-500 font-bold text-2xl mt-2">Rp 850.000</p>
                    <p class="text-slate-400 text-xs mt-1">🎉 Party Makeup Glamorous</p>
                    <p class="text-slate-400 text-xs">💎 Full Coverage + Glitter</p>
                    <p class="text-slate-400 text-xs">🌙 Tahan Malam Hari</p>
                    <button class="mt-4 btn-primary text-white px-5 py-2 rounded-full text-sm font-semibold flex items-center justify-center gap-2 mx-auto">
                        Pilih Paket <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
            
            <!-- Photoshoot - Tanpa Gambar -->
            <div onclick="selectPackage('photoshoot', 1200000)" class="service-card bg-white rounded-2xl shadow-lg overflow-hidden cursor-pointer border border-pink-100 transition-all hover:shadow-2xl">
                <div class="service-header p-6 text-center">
                    <div class="service-icon-wrapper bg-gradient-to-br from-emerald-100 to-teal-100 mx-auto mb-4">
                        <i class="fas fa-camera text-4xl text-emerald-500"></i>
                    </div>
                    <h3 class="font-bold text-xl text-slate-800 mb-1">Photoshoot Makeup</h3>
                    <div class="w-16 h-0.5 bg-gradient-to-r from-emerald-400 to-teal-500 mx-auto my-3"></div>
                    <p class="text-pink-500 font-bold text-2xl mt-2">Rp 1.200.000</p>
                    <p class="text-slate-400 text-xs mt-1">📸 Makeup for Camera</p>
                    <p class="text-slate-400 text-xs">🎨 Flawless HD Finish</p>
                    <p class="text-slate-400 text-xs">✨ 2-3 Look Change</p>
                    <button class="mt-4 btn-primary text-white px-5 py-2 rounded-full text-sm font-semibold flex items-center justify-center gap-2 mx-auto">
                        Pilih Paket <i class="fas fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking Form Section - DIPERKECIL -->
    <section id="booking" class="py-16 bg-white/50">
        <div class="booking-container px-4">
            <div class="text-center mb-8">
                <span class="text-pink-500 font-semibold text-sm uppercase tracking-wider">🦋 BOOKING FORM 🦋</span>
                <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mt-2 mb-2 playfair">Pesan Sekarang</h2>
                <p class="text-slate-500 text-sm">Isi data Anda dengan lengkap untuk melakukan booking</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-xl p-5 md:p-6 border border-pink-100 animate-scale">
                <form id="bookingForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-user text-pink-500 mr-1 text-sm"></i> Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" required 
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition"
                                placeholder="Masukkan nama lengkap Anda">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fab fa-whatsapp text-pink-500 mr-1 text-sm"></i> No. WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="phone" required 
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition"
                                placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <i class="fas fa-envelope text-pink-500 mr-1 text-sm"></i> Email
                        </label>
                        <input type="email" name="email" 
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition"
                            placeholder="email@example.com">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-calendar-alt text-pink-500 mr-1 text-sm"></i> Jenis Acara <span class="text-red-500">*</span>
                            </label>
                            <select name="event_type" id="event_type" required onchange="updateHarga()"
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition">
                                <option value="">Pilih Jenis Acara</option>
                                <option value="wedding">💍 Wedding Makeup - Rp 2.500.000</option>
                                <option value="graduation">🎓 Graduation Makeup - Rp 450.000</option>
                                <option value="party">🎉 Party Makeup - Rp 850.000</option>
                                <option value="photoshoot">📸 Photoshoot Makeup - Rp 1.200.000</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">
                                <i class="fas fa-calendar-day text-pink-500 mr-1 text-sm"></i> Tanggal Acara <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="event_date" id="event_date" required 
                                class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <i class="fas fa-map-marker-alt text-pink-500 mr-1 text-sm"></i> Alamat / Lokasi Acara <span class="text-red-500">*</span>
                        </label>
                        <textarea name="location" id="location" required rows="2"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition"
                            placeholder="Jl. Contoh No. 12, Kota, Kecamatan..."></textarea>
                        <p class="text-xs text-gray-400 mt-1">*Layanan home service, MUA akan datang ke lokasi Anda</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <i class="fas fa-pen text-pink-500 mr-1 text-sm"></i> Catatan Tambahan
                        </label>
                        <textarea name="notes" rows="2"
                            class="w-full px-3 py-2 text-sm border border-gray-200 rounded-lg focus:border-pink-400 focus:ring-2 focus:ring-pink-200 outline-none transition"
                            placeholder="Contoh: riasan natural, butuh untuk acara malam hari..."></textarea>
                    </div>
                    
                    <!-- Total Harga -->
                    <div class="bg-gradient-to-r from-pink-50 to-rose-50 rounded-lg p-3 border border-pink-200">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-semibold text-gray-700 text-sm">💎 Perkiraan Total Biaya</span>
                            <span class="text-xs text-gray-400">*Pilih paket terlebih dahulu</span>
                        </div>
                        <div class="text-2xl font-bold text-pink-500" id="totalHarga">Rp 0</div>
                        <p class="text-xs text-gray-400 mt-1">*Harga sudah termasuk Pajak.</p>
                    </div>
                    
                    <button type="submit" class="btn-primary w-full text-white py-2.5 rounded-lg font-semibold text-sm shadow-md flex items-center justify-center gap-2">
                        <i class="fab fa-whatsapp"></i> Kirim Booking
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-16 max-w-7xl mx-auto px-6">
        <div class="text-center mb-10">
            <span class="text-pink-500 font-semibold text-sm uppercase tracking-wider">🦋 Testimonials 🦋</span>
            <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mt-2 mb-4 playfair">Apa Kata Mereka?</h2>
            <p class="text-slate-500 max-w-2xl mx-auto">Testimoni dari customer yang sudah menggunakan layanan kami</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if(count($testimonials) > 0): ?>
                <?php foreach($testimonials as $index => $testi): ?>
                <div class="testimonial-card bg-white rounded-2xl p-5 shadow-lg border border-pink-100 animate-scale" style="animation-delay: <?php echo $index * 0.1; ?>s">
                    <div class="flex items-center gap-1 mb-3">
                        <?php for($i=0; $i<5; $i++): ?>
                            <i class="fas fa-star <?php echo $i < $testi['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?> text-xs"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-slate-600 italic mb-4 text-sm leading-relaxed">"<?php echo htmlspecialchars($testi['content']); ?>"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-rose-500 rounded-full flex items-center justify-center text-white font-bold text-md shadow-md">
                            <?php echo strtoupper(substr($testi['customer_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800 text-sm"><?php echo htmlspecialchars($testi['customer_name']); ?></h4>
                            <p class="text-xs text-pink-500 flex items-center gap-1">
                                <i class="fas <?php echo $testi['customer_type'] == 'Wedding Customer' ? 'fa-heart' : 'fa-graduation-cap'; ?>"></i>
                                <?php echo htmlspecialchars($testi['customer_type']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="testimonial-card bg-white rounded-2xl p-5 shadow-lg border border-pink-100">
                    <div class="flex items-center gap-1 mb-3"><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i></div>
                    <p class="text-slate-600 italic mb-4 text-sm">"Puas banget sama hasil makeupnya! Tahan lama dari pagi sampai malam. Terima kasih Glamour Makeup!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-rose-500 rounded-full flex items-center justify-center text-white font-bold text-md">P</div>
                        <div><h4 class="font-bold text-slate-800 text-sm">Putri Rahayu</h4><p class="text-xs text-pink-500"><i class="fas fa-heart"></i> Wedding Customer</p></div>
                    </div>
                </div>
                <div class="testimonial-card bg-white rounded-2xl p-5 shadow-lg border border-pink-100">
                    <div class="flex items-center gap-1 mb-3"><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i></div>
                    <p class="text-slate-600 italic mb-4 text-sm">"Makeupnya natural dan glowing! Banyak teman yang nanya makeup di mana. Recommended banget!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-rose-500 rounded-full flex items-center justify-center text-white font-bold text-md">S</div>
                        <div><h4 class="font-bold text-slate-800 text-sm">Siska Amelia</h4><p class="text-xs text-pink-500"><i class="fas fa-graduation-cap"></i> Graduation Customer</p></div>
                    </div>
                </div>
                <div class="testimonial-card bg-white rounded-2xl p-5 shadow-lg border border-pink-100">
                    <div class="flex items-center gap-1 mb-3"><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i><i class="fas fa-star text-yellow-400 text-xs"></i></div>
                    <p class="text-slate-600 italic mb-4 text-sm">"MUA-nya dateng tepat waktu, ramah, dan hasilnya bagus banget. Langsung booking lagi!"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-rose-500 rounded-full flex items-center justify-center text-white font-bold text-md">D</div>
                        <div><h4 class="font-bold text-slate-800 text-sm">Dinda Lestari</h4><p class="text-xs text-pink-500"><i class="fas fa-ring"></i> Engagement Customer</p></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="mt-10 bg-gradient-to-r from-pink-500 to-rose-500 rounded-2xl p-6 text-white text-center">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><div class="text-3xl font-bold playfair">4.9</div><div class="flex justify-center gap-1 mt-1"><i class="fas fa-star text-yellow-300 text-xs"></i><i class="fas fa-star text-yellow-300 text-xs"></i><i class="fas fa-star text-yellow-300 text-xs"></i><i class="fas fa-star text-yellow-300 text-xs"></i><i class="fas fa-star-half-alt text-yellow-300 text-xs"></i></div><p class="text-pink-100 text-xs mt-1">Rating Rata-rata</p></div>
                <div><div class="text-3xl font-bold playfair">500+</div><p class="text-pink-100 text-xs mt-1">Customer Puas</p></div>
                <div><div class="text-3xl font-bold playfair">98%</div><p class="text-pink-100 text-xs mt-1">Rekomendasi Customer</p></div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="flex items-center justify-center gap-3 mb-4">
                <i class="fas fa-butterfly text-xl text-pink-400"></i>
                <div>
                    <div class="text-lg font-bold playfair leading-tight">
                        <span class="text-pink-400">Glamour</span><span class="text-white text-sm">MAKEUP</span>
                    </div>
                    <div class="text-[9px] text-gray-400 tracking-wider">BEAUTY ARTISTRY</div>
                </div>
            </div>
            <p class="text-gray-400 text-xs mb-3">Professional Makeup Artist - Home Service Available</p>
            <div class="flex items-center justify-center gap-3 mb-4">
                <a href="#" class="w-8 h-8 bg-slate-700 rounded-full flex items-center justify-center hover:bg-pink-500 transition text-sm"><i class="fab fa-instagram"></i></a>
                <a href="#" class="w-8 h-8 bg-slate-700 rounded-full flex items-center justify-center hover:bg-pink-500 transition text-sm"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="w-8 h-8 bg-slate-700 rounded-full flex items-center justify-center hover:bg-pink-500 transition text-sm"><i class="fab fa-tiktok"></i></a>
                <a href="#" class="w-8 h-8 bg-slate-700 rounded-full flex items-center justify-center hover:bg-pink-500 transition text-sm"><i class="fab fa-youtube"></i></a>
            </div>
            <p class="text-gray-500 text-xs">&copy; 2026 Glamour Makeup - Professional Makeup Artist.</p>
        </div>
    </footer>

    <script>
        const hargaPaket = {
            'wedding': 2500000,
            'graduation': 450000,
            'party': 850000,
            'photoshoot': 1200000
        };
        
        function selectPackage(paket, harga) {
            document.getElementById('event_type').value = paket;
            updateHarga();
            document.getElementById('booking').scrollIntoView({ behavior: 'smooth' });
            const form = document.querySelector('#bookingForm');
            form.style.boxShadow = '0 0 0 2px #ec4899';
            setTimeout(() => { form.style.boxShadow = ''; }, 800);
        }
        
        function updateHarga() {
            const select = document.getElementById('event_type');
            const harga = hargaPaket[select.value] || 0;
            document.getElementById('totalHarga').innerHTML = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
        }
        
        const today = new Date().toISOString().split('T')[0];
        const eventDateInput = document.getElementById('event_date');
        if(eventDateInput) eventDateInput.min = today;
        
        document.getElementById('bookingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const data = {
                name: formData.get('name'),
                phone: formData.get('phone'),
                email: formData.get('email'),
                event_type: formData.get('event_type'),
                event_date: formData.get('event_date'),
                location: formData.get('location'),
                notes: formData.get('notes')
            };
            
            if (!data.name || !data.phone || !data.event_type || !data.event_date || !data.location) {
                alert('❌ Silakan lengkapi semua field yang wajib diisi!');
                return;
            }
            
            document.getElementById('loading').classList.add('active');
            try {
                const response = await fetch('api/booking.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await response.json();
                if (result.success) {
                    alert('✅ ' + result.message);
                    e.target.reset();
                    document.getElementById('totalHarga').innerHTML = 'Rp 0';
                    const harga = hargaPaket[data.event_type] || 0;
                    const message = `Halo *${data.name}*, terima kasih telah melakukan booking di *Glamour Makeup*!%0A%0A📝 *Detail Booking Anda:*%0A🎭 Acara: ${data.event_type}%0A📅 Tanggal: ${data.event_date}%0A📍 Lokasi: ${data.location}%0A💰 Total: Rp ${new Intl.NumberFormat('id-ID').format(harga)}%0A%0AAdmin akan segera menghubungi Anda. Terima kasih! 💄✨🦋`;
                    window.open(`https://wa.me/${data.phone}?text=${message}`, '_blank');
                } else {
                    alert('❌ ' + result.message);
                }
            } catch (error) {
                alert('❌ Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                document.getElementById('loading').classList.remove('active');
            }
        });
        
        function scrollToSection(id) {
            document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
        }
        
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-lg', 'bg-white/90');
            } else {
                navbar.classList.remove('shadow-lg', 'bg-white/90');
                navbar.classList.add('bg-white/80');
            }
        });
    </script>
</body>
</html>