<?php
session_start();
// Proteksi: Hanya admin yang bisa melihat pesan
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}
include 'config.php';
include 'header.php';

// Logika Hapus Pesan
if(isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM messages WHERE id = '$id'");
    header("Location: admin-messages.php");
}
?>

<title>Inbox Messages | STELLAR STACK Admin</title>

<section class="pt-32 px-10 max-w-7xl mx-auto min-h-screen">
    <div class="flex justify-between items-center mb-12">
        <h2 class="text-3xl font-serif italic">Inbound <span class="text-gray-500">Inquiries</span></h2>
        <a href="admin.php" class="text-xs uppercase tracking-widest border border-white/20 px-6 py-2 rounded-full hover:bg-white hover:text-black transition">Back to Projects</a>
    </div>

    <div class="grid grid-cols-1 gap-4">
        <?php
        $res = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
        if(mysqli_num_rows($res) == 0) {
            echo "<p class='text-gray-500 italic text-center py-20 border border-dashed border-white/10 rounded-3xl'>Belum ada pesan masuk.</p>";
        }
        while($m = mysqli_fetch_array($res)) {
        ?>
        <div class="p-8 bg-white/5 border border-white/10 rounded-3xl hover:border-red-500/50 transition-all group">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                <div>
                    <h3 class="text-xl font-bold"><?php echo $m['subject']; ?></h3>
                    <p class="text-red-500 text-xs uppercase tracking-widest mt-1"><?php echo $m['name']; ?> — <?php echo $m['email']; ?></p>
                </div>
                <div class="text-[10px] text-gray-500 mt-4 md:mt-0 italic">
                    <?php echo date('d M Y, H:i', strtotime($m['created_at'])); ?>
                </div>
            </div>
            <p class="text-gray-400 text-sm leading-relaxed mb-6 italic">"<?php echo $m['message']; ?>"</p>
            <a href="admin-messages.php?delete=<?php echo $m['id']; ?>" onclick="return confirm('Hapus pesan ini?')" class="text-[10px] uppercase tracking-widest text-gray-600 hover:text-red-500 transition">Delete Message</a>
        </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>