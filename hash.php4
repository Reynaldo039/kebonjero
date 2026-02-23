<?php
// Inisialisasi variabel
$password_input = "";
$hasil_hash = "";
$pesan = "";

// Cek jika tombol ditekan
if (isset($_POST['generate'])) {
    $password_input = $_POST['password'];
    
    if (!empty($password_input)) {
        // PROSES HASHING UTAMA
        // PASSWORD_DEFAULT menggunakan algoritma Bcrypt yang aman
        $hasil_hash = password_hash($password_input, PASSWORD_DEFAULT);
        $pesan = "Hash berhasil dibuat!";
    } else {
        $pesan = "Silakan masukkan password terlebih dahulu.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generator Password Hash</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md border-t-4 border-blue-600">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Generator Hash Password</h2>
        
        <form method="POST" action="">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Asli (Plain Text)</label>
                <input type="text" name="password" 
                       value="<?php echo htmlspecialchars($password_input); ?>" 
                       class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline focus:border-blue-500" 
                       placeholder="Contoh: admin123" required>
            </div>
            
            <div class="flex items-center justify-between">
                <button type="submit" name="generate" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full transition duration-300">
                    <i class="fas fa-lock mr-2"></i> Generate Hash
                </button>
            </div>
        </form>

        <?php if ($hasil_hash): ?>
        <div class="mt-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded animate-fade-in-up">
            <p class="font-bold mb-2">Hasil Hash (Copy kode ini ke Database):</p>
            <textarea class="w-full h-24 p-2 bg-gray-50 border rounded text-xs font-mono text-gray-600 break-all focus:outline-none" readonly onclick="this.select()"><?php echo $hasil_hash; ?></textarea>
            <p class="text-xs text-gray-500 mt-2">*Klik teks di atas untuk menyeleksi semua.</p>
        </div>
        
        <!-- Contoh SQL Query -->
        <div class="mt-4 p-4 bg-gray-800 text-gray-200 rounded text-xs font-mono">
            <p class="text-gray-400 mb-1">// Contoh SQL Insert:</p>
            INSERT INTO users (username, password) <br>
            VALUES ('admin', '<?php echo substr($hasil_hash, 0, 15); ?>...');
        </div>
        <?php endif; ?>
        
        <div class="mt-6 text-center">
            <a href="index.php" class="text-sm text-blue-500 hover:text-blue-800">Kembali ke Website</a>
        </div>
    </div>

</body>
</html>