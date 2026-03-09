<?php
session_start();
include 'config.php';

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: admin.php");
    exit;
}

$error = "";
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_logged_in'] = true;
            header("Location: admin.php");
            exit;
        }
    }
    $error = "Username atau password salah.";
}
include 'header.php';
?>

<title>Login Admin | STELLAR STACK</title>

<section class="h-screen flex items-center justify-center px-6">
    <div class="w-full max-w-md p-10 bg-white/5 border border-white/10 rounded-3xl backdrop-blur-xl" data-aos="zoom-in">
        <h2 class="text-3xl font-serif italic mb-8 text-center">Admin <span class="text-gray-500">Access</span></h2>
        
        <?php if($error): ?>
            <p class="text-red-500 text-xs mb-6 text-center uppercase tracking-widest"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-6">
            <div class="flex flex-col">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 mb-2">Username</label>
                <input type="text" name="username" class="bg-white/5 border border-white/10 p-4 rounded-xl focus:border-red-500 outline-none transition" required>
            </div>
            <div class="flex flex-col">
                <label class="text-[10px] uppercase tracking-widest text-gray-400 mb-2">Password</label>
                <input type="password" name="password" class="bg-white/5 border border-white/10 p-4 rounded-xl focus:border-red-500 outline-none transition" required>
            </div>
            <button type="submit" name="login" class="w-full py-4 bg-white text-black font-bold uppercase tracking-widest text-[10px] rounded-full hover:bg-red-500 hover:text-white transition-all duration-500">
                Sign In
            </button>
            <div class="flex justify-between mt-6 text-[10px] uppercase tracking-widest">
    <a href="forgot-password.php" class="text-gray-500 hover:text-white transition">Forgot Password?</a>
    <a href="register.php" class="text-red-500 hover:text-white transition">Create Account</a>
</div>
        </form>
    </div>
</section>

<?php include 'footer.php'; ?>