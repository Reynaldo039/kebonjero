<?php 
$page_title = "Tambah User Baru";
include '../template/header.php'; 

$error_message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error_message = "Password dan konfirmasi password tidak cocok.";
    } else {
        // Cek apakah username sudah ada
        $stmt_check = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt_check, "s", $username);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);
        if(mysqli_stmt_num_rows($stmt_check) > 0) {
            $error_message = "Username ini sudah digunakan. Silakan pilih yang lain.";
        } else {
            // Hash password untuk keamanan
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt_insert = mysqli_prepare($conn, "INSERT INTO users (nama_lengkap, username, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt_insert, "sss", $nama_lengkap, $username, $hashed_password);
            
            if(mysqli_stmt_execute($stmt_insert)) {
                header("Location: index.php?status=ditambah");
                exit;
            } else {
                $error_message = "Gagal menyimpan user baru ke database.";
            }
        }
        mysqli_stmt_close($stmt_check);
    }
}

include '../template/sidebar.php'; 
?>
<div class="flex-1 flex flex-col">
    <header class="bg-gray-100 p-6 flex justify-between items-center">
        <button id="sidebar-toggle" class="text-gray-600 hover:text-primary lg:hidden"><i class="fas fa-bars fa-lg"></i></button>
        <h1 class="text-2xl font-bold text-gray-800"><?php echo $page_title; ?></h1>
        <a href="index.php" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">&larr; Batal</a>
    </header>
    <main class="flex-1 p-6">
        <?php if (!empty($error_message)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6"><p><?php echo $error_message; ?></p></div>
        <?php endif; ?>
        <div class="bg-white shadow-lg rounded-xl p-6">
            <form action="tambah.php" method="post" class="space-y-6">
                <div>
                    <label for="nama_lengkap" class="block font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg" required>
                </div>
                 <div>
                    <label for="username" class="block font-semibold text-gray-600 mb-1">Username</label>
                    <input type="text" id="username" name="username" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg" required>
                </div>
                <div>
                    <label for="password" class="block font-semibold text-gray-600 mb-1">Password</label>
                    <input type="password" id="password" name="password" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg" required>
                </div>
                <div>
                    <label for="confirm_password" class="block font-semibold text-gray-600 mb-1">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="w-full bg-gray-50 p-2 border border-gray-300 rounded-lg" required>
                </div>
                <div class="mt-8 text-right">
                    <button type="submit" class="bg-primary hover:bg-secondary text-white font-bold py-3 px-6 rounded-lg">Simpan User</button>
                </div>
            </form>
        </div>
    </main>
</div>
<?php include '../template/footer.php'; ?>