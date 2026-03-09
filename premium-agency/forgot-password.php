<?php 
include 'config.php'; 
include 'header.php'; 

$status = "";

if(isset($_POST['reset_password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $check_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($check_user) == 0) {
        $status = "not_found";
    } elseif ($new_password !== $confirm_password) {
        $status = "mismatch";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update = mysqli_query($conn, "UPDATE users SET password = '$hashed_password' WHERE username = '$username'");
        $status = ($update) ? "success" : "error";
    }
}
?>

<section class="h-screen flex items-center justify-center px-6 bg-[#030303]">
    <div class="max-w-md w-full glass p-10 rounded-[2.5rem] border border-white/10" data-aos="zoom-in">
        <h2 class="text-3xl font-serif italic mb-2 text-white text-center">Reset Access</h2>
        <p class="text-gray-500 text-[10px] uppercase tracking-[0.3em] text-center mb-8">Recover your account credentials</p>
        
        <?php if($status == "success"): ?>
            <div class="mb-6 p-4 bg-green-500/10 text-green-400 rounded-xl text-xs text-center border border-green-500/20">
                Password berhasil diubah! Silakan <a href="login.php" class="underline font-bold">Login</a>.
            </div>
        <?php elseif($status == "not_found"): ?>
            <div class="mb-6 p-4 bg-red-500/10 text-red-500 rounded-xl text-xs text-center border border-red-500/20">
                Username tidak ditemukan.
            </div>
        <?php elseif($status == "mismatch"): ?>
            <div class="mb-6 p-4 bg-yellow-500/10 text-yellow-500 rounded-xl text-xs text-center border border-yellow-500/20">
                Konfirmasi password tidak cocok.
            </div>
        <?php elseif($status == "error"): ?>
            <div class="mb-6 p-4 bg-red-500/10 text-red-500 rounded-xl text-xs text-center border border-red-500/20">
                Gagal memperbarui data.
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <input type="text" name="username" placeholder="Username" required 
                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
            <input type="password" name="new_password" placeholder="New Password" required 
                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required 
                   class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
            
            <button type="submit" name="reset_password" class="w-full bg-white text-black font-bold py-4 rounded-2xl hover:bg-red-500 hover:text-white transition duration-500 uppercase tracking-widest text-xs">
                Reset Password
            </button>
        </form>
        
        <div class="mt-8 text-center">
            <a href="login.php" class="text-[10px] uppercase tracking-widest text-gray-500 hover:text-white transition">← Back to Login</a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>