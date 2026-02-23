<?php 
$page_title = "Dashboard";
include 'template/header.php'; 
include 'template/sidebar.php'; 

// --- PHP Logika (Tetap Sama) ---
$count_berita = mysqli_query($conn, "SELECT COUNT(id) AS total FROM berita");
$total_berita = mysqli_fetch_assoc($count_berita)['total'];

$count_galeri = mysqli_query($conn, "SELECT COUNT(id) AS total FROM galeri");
$total_galeri = mysqli_fetch_assoc($count_galeri)['total'];
?>

<!-- Kontainer Utama Konten -->
<div class="flex-1 flex flex-col min-w-0 bg-gray-50">
    <!-- Header Konten (Sticky untuk akses cepat) -->
    <header class="bg-white shadow-sm p-4 flex justify-between items-center sticky top-0 z-30">
        <div class="flex items-center space-x-3">
            <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden focus:outline-none p-2">
                <i class="fas fa-bars fa-lg"></i>
            </button>
            <h1 class="text-md md:text-lg font-bold text-gray-800 tracking-tight"><?php echo $page_title; ?></h1>
        </div>
        <a href="logout.php" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all flex items-center">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </a>
    </header>

    <!-- Area Konten Utama Halaman -->
    <main class="flex-1 p-4 md:p-8 lg:p-10">
        
        <!-- Welcome Message -->
        <div class="mb-8 md:mb-10">
            <h1 class="text-2xl md:text-4xl font-black text-gray-800 leading-tight">
                Halo, <span class="text-primary"><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?></span>!
            </h1>
            <p class="text-gray-500 text-sm md:text-base mt-1 italic">Selamat datang di pusat kendali Website Padukuhan.</p>
        </div>

        <!-- Bagian Statistik (Grid 2 Kolom di Mobile) -->
        <section id="statistik" class="mb-10">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <!-- Kartu Total Berita -->
                <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center sm:space-x-4 text-center sm:text-left">
                    <div class="bg-blue-50 p-3 rounded-xl mb-3 sm:mb-0">
                        <i class="fas fa-newspaper text-primary text-xl md:text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-widest leading-none mb-1">Berita</p>
                        <p class="text-lg md:text-2xl font-black text-gray-800 leading-none"><?php echo $total_berita; ?></p>
                    </div>
                </div>

                <!-- Kartu Total Foto Galeri -->
                <div class="bg-white p-4 md:p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center sm:space-x-4 text-center sm:text-left">
                    <div class="bg-purple-50 p-3 rounded-xl mb-3 sm:mb-0">
                        <i class="fas fa-images text-purple-600 text-xl md:text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-[10px] md:text-xs font-bold text-gray-400 uppercase tracking-widest leading-none mb-1">Galeri</p>
                        <p class="text-lg md:text-2xl font-black text-gray-800 leading-none"><?php echo $total_galeri; ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Pintasan Cepat (Grid 2 Kolom di Mobile) -->
        <section>
            <h2 class="text-lg md:text-xl font-bold mb-5 text-gray-800 flex items-center">
                <i class="fas fa-bolt text-accent mr-2"></i> Akses Cepat
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-6">
                
                <a href="/WebDesa/admin/berita/index.php" class="group bg-white hover:bg-primary p-5 md:p-8 rounded-2xl shadow-sm border border-gray-100 text-center transition-all active:scale-95">
                    <i class="fas fa-newspaper text-3xl md:text-4xl text-primary group-hover:text-white mb-3"></i>
                    <h3 class="font-bold text-xs md:text-sm text-gray-700 group-hover:text-white uppercase tracking-tighter">Berita</h3>
                </a>

                <a href="/WebDesa/admin/galeri/index.php" class="group bg-white hover:bg-purple-600 p-5 md:p-8 rounded-2xl shadow-sm border border-gray-100 text-center transition-all active:scale-95">
                    <i class="fas fa-images text-3xl md:text-4xl text-purple-600 group-hover:text-white mb-3"></i>
                    <h3 class="font-bold text-xs md:text-sm text-gray-700 group-hover:text-white uppercase tracking-tighter">Galeri</h3>
                </a>

                <a href="/WebDesa/admin/struktur/index.php" class="group bg-white hover:bg-green-600 p-5 md:p-8 rounded-2xl shadow-sm border border-gray-100 text-center transition-all active:scale-95">
                    <i class="fas fa-sitemap text-3xl md:text-4xl text-green-600 group-hover:text-white mb-3"></i>
                    <h3 class="font-bold text-xs md:text-sm text-gray-700 group-hover:text-white uppercase tracking-tighter">RW & RT</h3>
                </a>

                <a href="pkk/" class="group bg-white hover:bg-pink-500 p-5 md:p-8 rounded-2xl shadow-sm border border-gray-100 text-center transition-all active:scale-95">
                    <i class="fas fa-female text-3xl md:text-4xl text-pink-500 group-hover:text-white mb-3"></i>
                    <h3 class="font-bold text-xs md:text-sm text-gray-700 group-hover:text-white uppercase tracking-tighter">PKK</h3>
                </a>

                <a href="/WebDesa/admin/profile/index.php" class="group bg-white hover:bg-accent p-5 md:p-8 rounded-2xl shadow-sm border border-gray-100 text-center transition-all active:scale-95">
                    <i class="fas fa-id-card text-3xl md:text-4xl text-accent group-hover:text-white mb-3"></i>
                    <h3 class="font-bold text-xs md:text-sm text-gray-700 group-hover:text-white uppercase tracking-tighter">Profil</h3>
                </a>

            </div>
        </section>
    </main>
</div>

<?php include 'template/footer.php'; ?>