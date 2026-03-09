<?php 
include 'config.php'; 
include 'header.php'; 

$status = "";

// 1. Menangkap parameter dari URL (misal dari tombol Get Started)
$default_subject = "";
if(isset($_GET['plan']) && $_GET['plan'] == 'monthly') {
    $default_subject = "Inquiry: Monthly Plan Subscription";
}

if(isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = mysqli_query($conn, "INSERT INTO inquiries (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')");

    if($query) {
        $status = "success";
    } else {
        $status = "error";
    }
}
?>

<section class="min-h-screen pt-40 pb-20 px-6 bg-[#030303] relative overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-500/5 blur-[120px] rounded-full"></div>

    <div class="max-w-6xl mx-auto relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-20">
            
            <div data-aos="fade-right">
                <h2 class="text-xs uppercase tracking-[0.6em] text-red-500 font-bold mb-6">Contact Us</h2>
                <h1 class="text-6xl font-serif italic text-white mb-8 leading-tight">Let's build <br> something <span class="text-gray-500">great.</span></h1>
                <p class="text-gray-400 max-w-sm leading-relaxed mb-12">Ready to take your brand to the next level? Our team is ready to listen to your vision.</p>
                
                <div class="space-y-8">
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">Email Us</p>
                        <a href="mailto:hello@stellarstack.com" class="text-xl text-white hover:text-red-500 transition">hello@stellarstack.com</a>
                    </div>
                    <div>
                        <p class="text-[10px] uppercase tracking-widest text-gray-500 mb-2">Office</p>
                        <p class="text-lg text-white font-light">Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>

            <div class="glass p-10 rounded-[2.5rem] border border-white/10" data-aos="fade-left">
                <?php if($status == "success"): ?>
                    <div class="mb-6 p-4 bg-green-500/10 text-green-400 rounded-xl text-sm text-center">
                        Pesan Anda berhasil terkirim! Kami akan segera menghubungi Anda.
                    </div>
                <?php endif; ?>

                <form action="" method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <input type="text" name="name" placeholder="Name" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
                        <input type="email" name="email" placeholder="Email" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
                    </div>
                    
                    <input type="text" name="subject" value="<?php echo $default_subject; ?>" placeholder="Subject" required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition">
                    
                    <textarea name="message" rows="5" placeholder="Tell us about your project..." required class="w-full bg-white/5 border border-white/10 rounded-2xl px-6 py-4 text-sm text-white focus:border-red-500 outline-none transition"></textarea>
                    
                    <button type="submit" name="send_message" class="w-full bg-white text-black font-bold py-5 rounded-2xl hover:bg-red-500 hover:text-white transition-all duration-500 transform hover:scale-[1.02] uppercase tracking-widest text-xs">
                        Send Message
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>