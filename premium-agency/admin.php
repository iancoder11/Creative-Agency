<?php 
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

include 'config.php'; 
include 'header.php'; // Ini sudah membawa Tailwind & AOS

// Logika Tambah Data
if(isset($_POST['add_project'])) {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $image    = mysqli_real_escape_string($conn, $_POST['image_url']);
    
    // Perbaikan: Link tidak perlu di-insert manual jika project-detail.php menggunakan ID
    $insert = mysqli_query($conn, "INSERT INTO projects (title, category, image_url) VALUES ('$title', '$category', '$image')");
    if($insert) { 
        echo "<script>window.location='admin.php?status=success';</script>"; 
    }
}

// Logika Hapus Data
if(isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    mysqli_query($conn, "DELETE FROM projects WHERE id = '$id'");
    echo "<script>window.location='admin.php';</script>";
}
?>

<title>Admin Dashboard | STELLAR STACK</title>

<div class="pt-32 px-6 md:px-10 max-w-6xl mx-auto min-h-screen">
    <div class="flex space-x-8 border-b border-white/10 mb-12">
        <a href="admin.php" class="pb-4 border-b-2 border-red-500 text-white text-[10px] uppercase tracking-[0.2em] font-bold">Manage Projects</a>
        <a href="admin-messages.php" class="pb-4 border-b-2 border-transparent text-gray-500 hover:text-white text-[10px] uppercase tracking-[0.2em] transition">Check Messages</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-1">
            <div class="p-8 bg-white/5 border border-white/10 rounded-3xl backdrop-blur-xl sticky top-32">
                <h3 class="text-xl font-serif italic mb-6">Add New <span class="text-gray-500">Work</span></h3>
                <form method="POST" class="space-y-5">
                    <div>
                        <label class="text-[10px] uppercase tracking-widest text-gray-500 mb-2 block">Project Title</label>
                        <input type="text" name="title" class="w-full bg-white/5 border border-white/10 p-3 rounded-xl focus:border-red-500 outline-none transition text-sm" placeholder="e.g. Vortex Gaming" required>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase tracking-widest text-gray-500 mb-2 block">Category</label>
                        <input type="text" name="category" class="w-full bg-white/5 border border-white/10 p-3 rounded-xl focus:border-red-500 outline-none transition text-sm" placeholder="e.g. Web Development" required>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase tracking-widest text-gray-500 mb-2 block">Image Filename</label>
                        <input type="text" name="image_url" class="w-full bg-white/5 border border-white/10 p-3 rounded-xl focus:border-red-500 outline-none transition text-sm" placeholder="project1.jpg" required>
                        <p class="text-[9px] text-gray-600 mt-2 uppercase italic text-right">Store in assets/img/</p>
                    </div>
                    <button type="submit" name="add_project" class="w-full py-4 bg-white text-black font-bold uppercase tracking-widest text-[10px] rounded-full hover:bg-red-500 hover:text-white transition-all duration-500 shadow-lg shadow-white/5">
                        Upload Project
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="p-8 bg-white/5 border border-white/10 rounded-3xl backdrop-blur-xl">
                <h3 class="text-xl font-serif italic mb-8">Existing <span class="text-gray-500">Portfolio</span></h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10 text-[10px] uppercase tracking-widest text-gray-500">
                                <th class="pb-4 font-medium">Project</th>
                                <th class="pb-4 font-medium">Category</th>
                                <th class="pb-4 font-medium text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
                            while($row = mysqli_fetch_array($res)) {
                            ?>
                            <tr class="border-b border-white/5 group hover:bg-white/[0.02] transition">
                                <td class="py-4 font-semibold text-gray-200"><?php echo $row['title']; ?></td>
                                <td class="py-4 text-gray-500"><?php echo $row['category']; ?></td>
                                <td class="py-4 text-right">
                                    <a href="admin.php?delete=<?php echo $row['id']; ?>" class="text-[10px] uppercase tracking-widest text-gray-600 hover:text-red-500 transition" onclick="return confirm('Hapus project ini?')">Delete</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>