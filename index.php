<?php
// Langkah 1: Menghubungkan ke database.
require_once 'admin/db.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <base target="_self">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi RW 006 - Kebonjero</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#1e40af",
                        secondary: "#1e3a8a",
                        accent: "#f59e0b"   
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { scroll-behavior: smooth; }
        .nav-link.active { background-color: #f59e0b; color: white; }
        .nav-link { padding: 0.75rem 1rem; border-radius: 0.375rem; transition: all 0.3s; }
        .nav-link:hover { background-color: #002aff; color: white; }
        .img-profile { object-fit: cover; aspect-ratio: 1 / 1; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-900">

    <!-- Header -->
    <header class="bg-primary text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center">
                    <div class="border-l-4 border-accent pl-3">
                        <h1 class="text-xl font-bold leading-none">RW 006</h1>
                        <p class="text-[10px] opacity-80 uppercase tracking-widest mt-1">Kebonjero</p>
                    </div>
                </div>

                <div class="flex items-center">
                    <nav class="hidden lg:flex items-center space-x-1 font-medium">
                        <ul class="flex space-x-1">
                            <li><a href="#beranda" class="nav-link active">Beranda</a></li>
                            <li><a href="#profil" class="nav-link">Profil</a></li>
                            <li><a href="#struktur" class="nav-link">Struktur</a></li>
                            <li><a href="#peta" class="nav-link">Peta</a></li>
                            <li><a href="#berita" class="nav-link">Berita</a></li>
                            <li><a href="#galeri" class="nav-link">Galeri</a></li>                            
                        </ul>
                        <a href="admin/login.php" class="ml-4 bg-accent hover:bg-yellow-600 text-white font-bold py-2 px-5 rounded-full transition-all text-sm shadow-md uppercase">
                            Login Admin
                        </a>
                    </nav>
                    <button id="mobile-menu-button" class="lg:hidden p-2 text-2xl ml-auto">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
            
            <nav id="mobile-menu" class="hidden lg:hidden pb-4 border-t border-blue-800">
                <ul class="flex flex-col space-y-2 mt-4 font-medium">
                    <li><a href="#beranda" class="block px-4 py-2 hover:bg-secondary rounded-lg">Beranda</a></li>
                    <li><a href="#profil" class="block px-4 py-2 hover:bg-secondary rounded-lg">Profil</a></li>
                    <li><a href="#struktur" class="block px-4 py-2 hover:bg-secondary rounded-lg">Struktur</a></li>
                    <li><a href="#peta" class="block px-4 py-2 hover:bg-secondary rounded-lg">Peta</a></li>
                    <li><a href="#berita" class="block px-4 py-2 hover:bg-secondary rounded-lg">Berita</a></li>
                    <li><a href="#galeri" class="block px-4 py-2 hover:bg-secondary rounded-lg">Galeri</a></li>
                    <li class="px-4 pt-2">
                        <a href="admin/login.php" class="block w-full text-center bg-accent py-2.5 rounded-xl font-bold uppercase">Login Admin</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section id="beranda" class="relative h-[85vh] flex items-center justify-center text-white bg-cover bg-center" style="background-image:url('/WebDesa/uploads/PROFIL.JPG');">
            <div class="absolute inset-0 bg-primary opacity-30"></div>
            <div class="relative z-10 container mx-auto px-4 text-center">
                <h2 class="text-4xl md:text-6xl font-bold mb-4 leading-tight">Selamat Datang</h2>
                <p class="text-lg md:text-xl mb-8 max-w-3xl mx-auto opacity-90 tracking-wide font-light uppercase">Portal informasi dan layanan publik untuk seluruh warga</p>
                <a href="#berita" class="bg-white hover:bg-gray-100 text-primary font-bold py-3.5 px-10 rounded-full transition-all hover:scale-105 shadow-xl inline-block uppercase text-sm tracking-widest uppercase">
                    Berita Terkini
                </a>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="bg-white py-12 shadow-sm border-b border-gray-100">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-2 gap-4 max-w-2xl mx-auto mb-10 text-center">
                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center">
                        <i class="fas fa-users text-primary text-3xl mb-3"></i>
                        <h3 class="font-bold text-xs md:text-lg mb-1 uppercase tracking-tighter text-gray-500">Penduduk</h3>
                        <p class="text-primary font-black text-lg md:text-2xl">2003 <span class="text-xs font-normal text-gray-400">Jiwa</span></p>
                    </div>
                    <div class="bg-gray-50 p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center">
                        <i class="fas fa-map-marked-alt text-primary text-3xl mb-3"></i>
                        <h3 class="font-bold text-xs md:text-lg mb-1 uppercase tracking-tighter text-gray-500">Wilayah</h3>
                        <p class="text-primary font-black text-lg md:text-2xl">4,2 km²</p>
                    </div>
                </div>

                <div class="flex flex-wrap justify-center gap-3">
                    <?php 
                    $data_rt = [
                        ['nama_rt' => 'RT 01', 'jumlah_kk' => 24], ['nama_rt' => 'RT 02', 'jumlah_kk' => 32],
                        ['nama_rt' => 'RT 03', 'jumlah_kk' => 33], ['nama_rt' => 'RT 04', 'jumlah_kk' => 35],
                        ['nama_rt' => 'RT 05', 'jumlah_kk' => 16], ['nama_rt' => 'RT 06', 'jumlah_kk' => 36],
                        ['nama_rt' => 'RT 07', 'jumlah_kk' => 35],
                    ];
                    foreach ($data_rt as $rt): ?>
                        <div class="bg-white p-4 rounded-2xl text-center border border-gray-100 shadow-sm basis-[46%] sm:basis-[22%] lg:flex-1 flex flex-col items-center">
                            <div class="relative w-12 h-12 bg-blue-50 text-primary rounded-full mb-3">
                                <i class="fas fa-house-user fa-fw text-xl absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></i>
                            </div>
                            <h3 class="font-bold text-sm text-gray-800 uppercase tracking-tighter"><?= $rt['nama_rt']; ?></h3>
                            <p class="text-[10px] text-gray-400 font-medium uppercase mt-1 tracking-widest"><?= $rt['jumlah_kk']; ?> KK</p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Profil Section -->
        <section id="profil" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Profil Padukuhan</h2>
                    <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
                </div>

                <?php
                $profil_sql = "SELECT * FROM profil_desa WHERE id = 1";
                $profil_result = mysqli_query($conn, $profil_sql);
                $profil_data = mysqli_fetch_assoc($profil_result);
                if ($profil_data):
                ?>
                <div class="max-w-4xl mx-auto bg-white rounded-[2.5rem] shadow-xl border border-gray-100 overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2">
                        <div class="bg-blue-50 flex items-center justify-center p-8 md:p-12">
                            <img src="../WEBDESA/uploads/<?= htmlspecialchars($profil_data['foto']); ?>" class="w-48 h-48 md:w-64 md:h-64 img-profile rounded-full border-4 border-white shadow-2xl ring-8 ring-primary/5">
                        </div>
                        <div class="p-8 md:p-12 flex flex-col items-center text-center md:items-start md:text-left bg-white">
                            <h3 class="text-2xl font-bold text-primary mb-2 uppercase tracking-tight">Kebonjero</h3>
                            <p class="text-gray-600 mb-6 leading-relaxed text-sm text-justify font-light uppercase tracking-tight"><?= nl2br(htmlspecialchars($profil_data['deskripsi'])); ?></p>
                            
                            <div class="w-full space-y-3">
                                <div class="flex items-center p-3 bg-gray-50 rounded-2xl border border-gray-100">
                                    <div class="relative w-8 h-8 bg-primary text-white rounded-full mr-4 shrink-0 shadow-sm">
                                        <i class="fas fa-map-marker-alt fa-fw text-[10px] absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></i>
                                    </div>
                                    <span class="text-xs text-gray-700 font-semibold text-left"><?= htmlspecialchars($profil_data['lokasi']); ?></span>
                                </div>
                                <div class="flex items-center p-3 bg-gray-50 rounded-2xl border border-gray-100">
                                    <div class="relative w-8 h-8 bg-primary text-white rounded-full mr-4 shrink-0 shadow-sm">
                                        <i class="fas fa-phone-alt fa-fw text-[10px] absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></i>
                                    </div>
                                    <span class="text-xs text-gray-700 font-semibold text-left"><?= htmlspecialchars($profil_data['telepon']); ?></span>
                                </div>
                            </div>
                            <a href="profil-lengkap.php" class="mt-8 w-full md:w-auto bg-primary hover:bg-secondary text-white text-center font-bold py-3.5 px-8 rounded-2xl transition-all shadow-lg uppercase text-xs tracking-widest">Lihat Profil Lengkap</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Struktur RW -->
        <section id="struktur" class="py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Struktur Organisasi</h2>
                    <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
                </div>

                <?php
                $struktur_sql = "SELECT * FROM struktur_desa ORDER BY id ASC";
                $struktur_result = mysqli_query($conn, $struktur_sql);
                $perangkat_desa = [];
                while($row = mysqli_fetch_assoc($struktur_result)) { $perangkat_desa[] = $row; }

                if (!empty($perangkat_desa)):
                    $ketua = $perangkat_desa[0];
                    $baris2 = array_slice($perangkat_desa, 1, 3);
                    $baris3 = array_slice($perangkat_desa, 4, 7);
                ?>
                    <div class="flex justify-center mb-10 text-center">
                        <div class="bg-white p-5 md:p-8 rounded-[2rem] shadow-xl border border-gray-50 w-52 md:w-72 flex flex-col items-center">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($ketua['foto']); ?>" class="w-24 h-24 md:w-40 md:h-40 img-profile rounded-full mb-4 border-4 border-white shadow-md ring-4 ring-accent/20">
                            <h3 class="text-sm md:text-xl font-bold text-gray-800 leading-tight"><?= htmlspecialchars($ketua['nama']); ?></h3>
                            <p class="text-accent font-black text-[9px] md:text-sm uppercase mt-2 tracking-widest uppercase"><?= htmlspecialchars($ketua['jabatan']); ?></p>
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-center gap-3 md:gap-8 mb-10 max-w-5xl mx-auto">
                        <?php foreach ($baris2 as $p): ?>
                        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-md border border-gray-100 text-center flex flex-col items-center basis-[47%] md:basis-[28%]">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($p['foto']); ?>" class="w-16 h-16 md:w-28 md:h-28 img-profile rounded-full mb-3 border-2 border-white ring-2 ring-gray-100">
                            <h3 class="text-[11px] md:text-md font-bold text-gray-800 leading-tight mb-1"><?= htmlspecialchars($p['nama']); ?></h3>
                            <p class="text-accent font-bold text-[8px] md:text-xs uppercase tracking-tighter"><?= htmlspecialchars($p['jabatan']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex flex-wrap justify-center gap-2 md:gap-4 max-w-6xl mx-auto">
                        <?php foreach ($baris3 as $p): ?>
                        <div class="bg-gray-50/50 p-2 md:p-4 rounded-xl border border-gray-100 text-center basis-[30%] md:basis-[12%] flex flex-col items-center">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($p['foto']); ?>" class="w-10 h-10 md:w-16 md:h-16 img-profile rounded-full mx-auto mb-2">
                            <h3 class="text-[9px] md:text-xs font-bold text-gray-800 leading-tight min-h-[20px] mb-1 uppercase tracking-tighter"><?= htmlspecialchars($p['nama']); ?></h3>
                            <p class="text-[7px] md:text-[9px] text-accent font-bold uppercase"><?= htmlspecialchars($p['jabatan']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="py-16"><div class="w-full h-px bg-gray-100"></div></div>

                <!-- Struktur PKK -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Struktur Organisasi PKK</h2>
                    <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
                </div>

                <?php
                $pkk_sql = "SELECT * FROM struktur_pkk ORDER BY id ASC";
                if ($pkk_result = mysqli_query($conn, $pkk_sql)):
                    $pengurus_pkk = [];
                    while($row = mysqli_fetch_assoc($pkk_result)) { $pengurus_pkk[] = $row; }
                    if (!empty($pengurus_pkk)):
                        $pkk_b1 = array_slice($pengurus_pkk, 0, 3);
                        $pkk_b2 = array_slice($pengurus_pkk, 3, 4);
                        $pkk_b3 = array_slice($pengurus_pkk, 7, 7);
                ?>
                    <div class="flex flex-wrap justify-center gap-3 md:gap-8 mb-10 max-w-5xl mx-auto">
                        <?php foreach($pkk_b1 as $p): ?>
                        <div class="bg-white p-4 md:p-6 rounded-2xl shadow-md border border-gray-100 text-center flex flex-col items-center basis-[47%] md:basis-[28%]">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($p['foto']); ?>" class="w-16 h-16 md:w-28 md:h-28 img-profile rounded-full mb-3 border-2 border-white ring-2 ring-gray-100">
                            <h3 class="text-[11px] md:text-md font-bold text-gray-800 leading-tight mb-1"><?= htmlspecialchars($p['nama']); ?></h3>
                            <p class="text-accent font-bold text-[8px] md:text-xs uppercase tracking-tighter"><?= htmlspecialchars($p['jabatan']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex flex-wrap justify-center gap-3 md:gap-6 mb-10 max-w-6xl mx-auto">
                        <?php foreach ($pkk_b2 as $p): ?>
                        <div class="bg-white p-3 md:p-5 rounded-2xl shadow-sm border border-gray-50 text-center basis-[47%] md:basis-[22%] flex flex-col items-center">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($p['foto']); ?>" class="w-14 h-14 md:w-24 md:h-24 img-profile rounded-full mx-auto mb-2 border border-white shadow-sm">
                            <h3 class="text-[10px] md:text-sm font-bold text-gray-800 leading-tight min-h-[30px] mb-1 uppercase tracking-tighter"><?= htmlspecialchars($p['nama']); ?></h3>
                            <p class="text-[8px] md:text-[10px] text-gray-400 font-medium uppercase tracking-tighter"><?= htmlspecialchars($p['jabatan']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="flex flex-wrap justify-center gap-2 md:gap-4 max-w-6xl mx-auto">
                        <?php foreach ($pkk_b3 as $p): ?>
                        <div class="bg-gray-50/50 p-2 md:p-4 rounded-xl border border-gray-100 text-center basis-[30%] md:basis-[12%] flex flex-col items-center">
                            <img src="/WebDesa/uploads/<?= htmlspecialchars($p['foto']); ?>" class="w-10 h-10 md:w-16 md:h-16 img-profile rounded-full mx-auto mb-2 border border-white shadow-sm">
                            <h3 class="text-[9px] md:text-xs font-bold text-gray-800 leading-tight min-h-[20px] mb-1 uppercase tracking-tighter"><?= htmlspecialchars($p['nama']); ?></h3>
                            <p class="text-[7px] md:text-[9px] text-accent font-bold uppercase tracking-tighter"><?= htmlspecialchars($p['jabatan']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; endif; ?>
            </div>
        </section>

        <!-- Peta Wilayah -->
        <section id="peta" class="py-16 bg-gray-50">
            <div class="container mx-auto px-4 text-center flex flex-col items-center">
                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Peta Wilayah</h2>
                    <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
                </div>
                <div class="bg-white p-3 rounded-[2rem] shadow-xl max-w-5xl w-full overflow-hidden border-8 border-white">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d9726.118296368695!2d110.597328!3d-7.874083!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a4dd400b365e1%3A0xc6d0b18fd3314493!2sBalai%20Dusun%20Kebonjero!5e1!3m2!1sid!2sid!4v1770916104083!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </section>

<!-- Berita & Galeri -->
        <section id="berita" class="py-16 bg-white overflow-hidden text-center flex flex-col items-center">
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Berita Terkini</h2>
                <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
            </div>
            
            <!-- PERBAIKAN: Menambahkan container mx-auto agar tidak terlalu pojok di desktop -->
            <div class="container mx-auto px-4">
                <div class="flex md:grid md:grid-cols-4 gap-6 overflow-x-auto md:overflow-visible snap-x snap-mandatory scrollbar-hide pb-10">
                    <?php
                    $sql = "SELECT * FROM berita ORDER BY tanggal_dibuat DESC LIMIT 4";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)):
                    ?>
                    <div class="flex-shrink-0 w-[80vw] md:w-full bg-white rounded-[2rem] overflow-hidden shadow-xl border border-gray-100 snap-center">
                        <img src="../WEBDESA/uploads/<?= htmlspecialchars($row['gambar']); ?>" class="w-full h-48 object-cover">
                        <div class="p-6 text-center md:text-left flex flex-col items-center md:items-start">
                            <p class="text-[10px] text-accent font-bold uppercase mb-2 tracking-widest"><?= date("d M Y", strtotime($row['tanggal_dibuat'])); ?></p>
                            <h3 class="text-lg font-bold mb-4 line-clamp-2 h-14 text-gray-800 uppercase tracking-tighter leading-none"><?= htmlspecialchars($row['judul']); ?></h3>
                            <a href="detail-berita.php?id=<?= $row['id']; ?>" class="inline-block bg-primary text-white font-bold text-[10px] py-2 px-6 rounded-full uppercase tracking-widest">Baca Detail</a>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <a href="berita-lengkap.php" class="inline-block bg-primary text-white font-bold py-3 px-10 rounded-full shadow-lg shadow-primary/30 text-xs uppercase tracking-widest">Semua Berita</a>
        </section>

        <section id="galeri" class="py-16 bg-gray-50 overflow-hidden text-center flex flex-col items-center">
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-gray-800 mb-2 uppercase tracking-tight">Galeri Foto</h2>
                <div class="w-16 h-1 bg-accent mx-auto rounded-full"></div>
            </div>
            
            <!-- PERBAIKAN: Menambahkan container mx-auto agar tidak terlalu pojok di desktop -->
            <div class="container mx-auto px-4">
                <div class="flex md:grid md:grid-cols-4 gap-4 overflow-x-auto md:overflow-visible snap-x snap-mandatory scrollbar-hide pb-10">
                    <?php
                    $galeri_sql = "SELECT * FROM galeri ORDER BY tanggal_upload DESC LIMIT 4";
                    $galeri_result = mysqli_query($conn, $galeri_sql);
                    while($row = mysqli_fetch_assoc($galeri_result)):
                    ?>
                    <div class="flex-shrink-0 w-[70vw] md:w-full aspect-square overflow-hidden rounded-[2rem] shadow-lg snap-center border-4 border-white">
                        <img src="../WEBDESA/uploads/<?= htmlspecialchars($row['nama_file']); ?>" class="w-full h-full object-cover">
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <a href="galeri-lengkap.php" class="inline-block bg-primary text-white font-bold py-3 px-10 rounded-full shadow-lg shadow-primary/30 text-xs uppercase tracking-widest">Semua Galeri</a>
        </section>

    <!-- Footer -->
    <footer class="bg-secondary text-white pt-16 pb-8">
        <div class="container mx-auto px-4 text-center flex flex-col items-center">
            <h2 class="text-xl font-bold mb-2 uppercase tracking-widest leading-none">RW 006 Padukuhan Kebonjero</h2>
            <p class="text-[10px] opacity-50 font-light mb-8 max-w-sm uppercase tracking-tighter">Bersinergi Membangun Lingkungan yang Harmonis dan Maju</p>
            <div class="flex justify-center space-x-6 text-xl mb-12">
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-white/10 rounded-full hover:bg-accent transition"><i class="fab fa-facebook-f text-sm"></i></a>
                <a href="https://www.instagram.com/padukuhankebonjero" target="_blank" class="w-10 h-10 flex items-center justify-center bg-white/10 rounded-full hover:bg-accent transition"><i class="fab fa-instagram text-sm"></i></a>
                <a href="#" class="w-10 h-10 flex items-center justify-center bg-white/10 rounded-full hover:bg-accent transition"><i class="fab fa-youtube text-sm"></i></a>
            </div>
            <div class="border-t border-white/5 pt-8 w-full">
                <p class="text-[10px] opacity-40 uppercase tracking-widest font-medium">&copy; <?= date("Y"); ?> RW 006 Kebonjero. All Rights Reserved.</p>
                <p class="text-[8px] opacity-30 mt-2 uppercase">Supported by KKN Reguler 155 XI A 2 UAD</p>
            </div>
        </div>
    </footer>

    <script>
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuButton.addEventListener('click', () => { mobileMenu.classList.toggle('hidden'); });
    </script>
</body>
</html>