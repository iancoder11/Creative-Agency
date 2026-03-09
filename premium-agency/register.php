<?php 
include 'config.php'; 
include 'header.php'; 

$status = ""; // Variabel untuk menampung status

if(isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Cek apakah username sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($check) > 0) {
        $status = "exists"; // Username sudah ada
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $query = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$hashed_password')");
        
        if($query) {
            $status = "success";
        } else {
            $status = "error";
        }
    }
}
?>

<section class="h-screen flex items-center justify-center px-6 bg-[#030303] relative overflow-hidden">
    <div class="max-w-md w-full glass p-10 rounded-[2.5rem] border border-white/10 relative z-10" data-aos="zoom-in">
        <h2 class="text-3xl font-serif italic mb-2 text-white text-center">Join STELLAR</h2>
        <p class="text-gray-500 text-[10px] uppercase tracking-[0.3em] text-center mb-8">Create your partner account</p>
        
        <?php if($status == "success"): ?>
            <div class="mb-6 p-4 bg-green-500/10 text-green-400 rounded-xl text-xs text-center border border-green-500/20">
                Akun berhasil dibuat! Silakan <a href="login.php" class="underline font-bold">Login di sini</a>.
            </div>
        <?php elseif($status == "exists"): ?>
            <div class="mb-6 p-4 bg-yellow-500/10 text-yellow-500 rounded-xl text-xs text-center border border-yellow-500/20">
                Username sudah digunakan, coba yang lain.
            </div>
        <?php elseif($status == "error"): ?>
            <div class="mb-6 p-4 bg-red-500/10 text-red-500 rounded-xl text-xs text-center border border-red-500/20">
                Terjadi kesalahan teknis. Coba lagi nanti.
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <input type="text" name="username" placeholder="Username" required 
                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
            <input type="password" name="password" placeholder="Password" required 
                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
            
            <button type="submit" name="register" class="w-full bg-white text-black font-bold py-4 rounded-2xl hover:bg-red-500 hover:text-white transition duration-500 uppercase tracking-widest text-xs">
                Register Now
            </button>
        </form>
        
        <p class="text-center text-gray-500 text-[10px] uppercase tracking-widest mt-8">
            Already have an account? <a href="login.php" class="text-white hover:text-red-500 transition">Login</a>
        </p>
    </div>
</section>

<?php include 'footer.php'; ?>