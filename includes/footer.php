<footer class="bg-white py-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center gap-12">
            <div class="text-center md:text-left">
                <span class="text-2xl font-bold text-pink-500">Glamour<span class="text-slate-900">Makeup</span></span>
                <p class="text-slate-400 text-sm mt-2">Professional Makeup Artist Specialist</p>
            </div>
            <div class="flex space-x-8">
                <a href="https://instagram.com" target="_blank" class="text-slate-500 hover:text-pink-500 transition flex items-center gap-2">
                    <i class="fab fa-instagram"></i> Instagram
                </a>
                <button onclick="openWhatsApp()" class="text-slate-500 hover:text-pink-500 transition flex items-center gap-2">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </button>
            </div>
        </div>
        <div class="mt-12 pt-8 border-t text-center text-xs text-slate-400">
            <p>&copy; 2024 Glamour Makeup Indonesia. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
function openWhatsApp() {
    const number = '628123456789';
    window.open(`https://wa.me/${number}?text=Halo%20Glamour%20Makeup,%20saya%20ingin%20konsultasi%20booking.`, '_blank');
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (navbar) {
        if (window.scrollY > 20) {
            navbar.classList.add('shadow-md', 'bg-white/90', 'backdrop-blur-md');
        } else {
            navbar.classList.remove('shadow-md', 'bg-white/90', 'backdrop-blur-md');
        }
    }
});
</script>
</body>
</html>