<?php 
include 'config.php'; 
include 'header.php'; // Ini akan otomatis memuat Tailwind, Font, dan Grain Texture

// Ambil ID Proyek dari URL (contoh: project-detail.php?id=2)
if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $res = mysqli_query($conn, "SELECT * FROM projects WHERE id = '$id'");
    $data = mysqli_fetch_array($res);
    
    if(!$data) { header("Location: index.php"); }
} else {
    header("Location: index.php");
}
?>

<title><?php echo $data['title']; ?> | Case Study</title>

<section class="relative h-[80vh] flex items-end px-10 pb-20 overflow-hidden bg-[#030303]">
    <div class="absolute inset-0 z-0">
        <img src="assets/img/<?php echo $data['image_url']; ?>" class="w-full h-full object-cover opacity-30 grayscale hover:grayscale-0 transition duration-1000" alt="Hero">
        <div class="absolute inset-0 bg-gradient-to-t from-[#030303] via-black/50 to-transparent"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto w-full space-y-2" data-aos="fade-up">
        <p class="text-red-500 uppercase tracking-[0.4em] text-xs font-bold"><?php echo $data['category']; ?></p>
        <h1 class="text-6xl md:text-8xl font-serif italic mb-6 leading-tight"><?php echo $data['title']; ?></h1>
        <div class="w-24 h-1 bg-red-500 rounded-full"></div>
    </div>
</section>

<section class="py-32 px-10 max-w-7xl mx-auto bg-[#030303]">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-20">
        
        <div class="space-y-12" data-aos="fade-right">
            <div>
                <h4 class="text-gray-600 uppercase text-xs tracking-[0.2em] mb-3">Client</h4>
                <p class="text-lg font-semibold text-gray-200">Official Partner of <?php echo $data['title']; ?></p>
            </div>
            <div>
                <h4 class="text-gray-600 uppercase text-xs tracking-[0.2em] mb-3">Year</h4>
                <p class="text-lg font-semibold text-gray-200">2026</p>
            </div>
            <div>
                <h4 class="text-gray-600 uppercase text-xs tracking-[0.2em] mb-3">Services</h4>
                <ul class="text-gray-400 text-sm space-y-2 font-light">
                    <li>Full stack Development</li>
                    <li>UI/UX Motion Design</li>
                    <li>Brand Identity</li>
                </ul>
            </div>
        </div>

        <div class="md:col-span-2 space-y-10" data-aos="fade-left">
            <h3 class="text-3xl font-bold font-serif italic text-white">The Challenge <span class="text-gray-600">& Solution</span></h3>
            
            <p class="text-gray-400 leading-relaxed text-base md:text-lg font-light">
                The <strong><?php echo $data['title']; ?></strong> designed to redefine the standards of digital aesthetics in the category <?php echo $data['category']; ?>. 
                We focus on Web3 technology integration and solid backend performance using PHP & MySQL to ensure high scalability.
            </p>
            
            <p class="text-gray-500 leading-relaxed text-sm md:text-base font-light italic">
                Every visual element is optimized to deliver a luxurious experience, from smooth transitions between pages to a stunning responsive design across all devices.
            </p>
            
            <div class="pt-12">
                <a href="index.php#works" class="group inline-flex items-center space-x-4 text-sm font-bold tracking-widest uppercase border-b border-white/20 pb-3 hover:border-red-500 transition-all duration-300">
                    <span class="text-gray-200">Back to Portfolio</span>
                    <span class="text-red-500 group-hover:translate-x-2 transition-transform duration-300">→</span>
                </a>
            </div>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>