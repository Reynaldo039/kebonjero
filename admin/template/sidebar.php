<!-- Overlay untuk latar belakang saat sidebar mobile terbuka -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden lg-hidden"></div>

<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-primary text-white min-h-screen p-4 flex flex-col fixed inset-y-0 left-0
           transform -translate-x-full lg:relative lg:translate-x-0 
           transition-transform duration-300 ease-in-out z-30">
    
    <!-- Logo dan Judul -->
    <div class="flex items-center space-x-3 mb-10">
        <div class="w-12 h-12 rounded-full border-2 border-blue-300 bg-secondary flex items-center justify-center flex-shrink-0">
            <i class="fas fa-user fa-lg text-white"></i>
        </div>
        <div>
            <h1 class="text-lg font-bold text-white truncate" title="<?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?>">
                <?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin'); ?>
            </h1>
            <p class="text-xs text-blue-200">Administrator</p>
        </div>
    </div>
    
    <!-- Navigasi Menu (dengan path yang sudah disesuaikan dengan struktur baru) -->
    <nav class="flex-grow">
        <a href="/WebDesa/admin/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 rounded-lg transition-colors">
            <i class="fas fa-tachometer-alt fa-fw"></i><span>Dashboard</span>
        </a>
        <a href="/WebDesa/admin/berita/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-newspaper fa-fw"></i><span>Manajemen Berita</span>
        </a>
        <a href="/WebDesa/admin/galeri/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-images fa-fw"></i><span>Manajemen Galeri</span>
        </a>
        <a href="/WebDesa/admin/struktur/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-sitemap fa-fw"></i><span>Struktur Desa</span>
        </a>
        <a href="/WebDesa/admin/profile/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-id-card fa-fw"></i><span>Edit Profil Desa</span>
        </a>
        <a href="/WebDesa/admin/data-desa/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-chart-bar fa-fw"></i><span>Edit Data Desa</span>
        </a>
        <a href="/WebDesa/admin/users/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-users-cog fa-fw"></i><span>Manajemen User</span>
        </a>
        <a href="/WebDesa/admin/pkk/index.php" class="flex items-center space-x-3 text-blue-100 hover:bg-secondary hover:text-white p-2 mt-2 rounded-lg transition-colors">
            <i class="fas fa-female fa-fw"></i><span>Struktur PKK</span>
        </a>

    </nav>
    
    <!-- Tombol Logout -->
    <div>
        <a href="/WebDesa/admin/logout.php" class="flex items-center space-x-3 text-blue-100 hover:bg-red-600 hover:text-white p-2 rounded-lg transition-colors">
            <i class="fas fa-sign-out-alt fa-fw"></i><span>Logout</span>
        </a>
    </div>
</aside>