<?php
// Menghubungkan ke database
require_once 'admin/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arsip Berita - RW5 Tahunan</title>
    <!-- Salin semua <link> dan <script> config tailwind dari head index.php Anda -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { primary: "#1e40af", secondary: "#1e3a8a", accent: "#f59e0b" },
                    fontFamily: { sans: ['Poppins', 'sans-serif'] }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="font-sans bg-gray-100 flex flex-col min-h-screen">
    <!-- Header Halaman -->
    <header class="bg-primary text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
             <div class="flex flex-wrap justify-between items-center py-3">
                <a href="index.php" class="flex items-center">
                   
                    <div>
                        <h1 class="text-xl font-bold">RW5 Tahunan</h1>
                        <p class="text-xs opacity-80">Tahunan, Kecamatan Umbulharjo</p>
                    </div>
                </a>
                <a href="index.php" class="px-4 py-2 rounded hover:bg-secondary transition font-semibold">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Arsip Berita -->
    <main class="py-12 flex-grow">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">Arsip Berita Desa</h1>
                <div class="w-20 h-1 bg-accent mx-auto"></div>
            </div>

            <!-- Grid untuk semua kartu berita -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                // Mengambil SEMUA berita dari database, diurutkan dari yang terbaru
                $sql = "SELECT * FROM berita ORDER BY tanggal_dibuat DESC";
                $result = mysqli_query($conn, $sql);
                
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                ?>
                <!-- Template Kartu Berita -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden group transform hover:-translate-y-2 transition-transform duration-300">
                   <a href="detail-berita.php?id=<?php echo $row['id']; ?>" class="block">
                        <img src="/WebDesa/uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <p class="text-sm text-gray-500 mb-2"><?php echo date("d F Y", strtotime($row['tanggal_dibuat'])); ?></p>
                            <h3 class="text-xl font-bold text-gray-800 mb-3 group-hover:text-primary transition-colors">
                                <?php echo htmlspecialchars($row['judul']); ?>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">
                                <?php echo substr(htmlspecialchars($row['isi']), 0, 100); ?>...
                            </p>
                            <span class="font-bold text-primary">Baca Selengkapnya &rarr;</span>
                        </div>
                    </a>
                </div>
                <?php
                    }
                } else {
                    // Pesan jika tidak ada berita sama sekali
                    echo "<p class='col-span-full text-center text-gray-500 py-10'>Belum ada berita yang dipublikasikan.</p>";
                }
                ?>
            </div>
        </div>
    </main>

    <!-- Footer Halaman -->
    <footer class="bg-secondary text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; <?php echo date("Y"); ?> Pemerintah Desa . Semua Hak Cipta Dilindungi.</p>
            <p class="text-sm opacity-80 mt-2">
            Support By
                <a href="https://uad.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-accent font-semibold">Universitas Ahmad Dahlan</a>
            </p>
        </div>
    </footer>
</body>
</html>