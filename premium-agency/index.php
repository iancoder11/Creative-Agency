<?php 
include 'config.php'; 
include 'header.php'; 
?>

<title>STELLAR STACK | Premium Full Service Agency</title>

<section class="h-screen flex flex-col justify-center items-center text-center px-4 relative overflow-hidden bg-[#030303]">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?q=80&w=2070&auto=format&fit=crop" 
             class="w-full h-full object-cover opacity-30 grayscale brightness-50" 
             alt="Premium Background">
        <div class="absolute inset-0 bg-gradient-to-b from-[#030303] via-transparent to-[#030303]"></div>
    </div>

    <div class="absolute inset-0 z-0 opacity-40 mix-blend-screen">
        <spline-viewer url="https://prod.spline.design/iE3B77BwRRE9bY7K/scene.splinecode"></spline-viewer>
    </div>

    <div class="relative z-10 space-y-4 max-w-5xl">
        <h2 class="text-[10px] uppercase tracking-[0.8em] text-gray-500 mb-6 font-bold" data-aos="fade-up">Creative Studio</h2>
        <h1 class="text-7xl md:text-9xl font-bold leading-tight" data-aos="fade-up" data-aos-delay="100">
            WE ARE <br> 
            <span class="font-serif italic text-gradient">Full Service</span> <br> 
            AGENCY
        </h1>
        <p class="max-w-xl mx-auto text-gray-400 text-sm md:text-base leading-relaxed font-light mt-8" data-aos="fade-up" data-aos-delay="200">
            The first full stack Web3 creative agency integrating AI technology to deliver best in class client experience.
        </p>
    </div>

    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 z-10 opacity-20">
        <div class="w-px h-24 bg-gradient-to-b from-white to-transparent"></div>
    </div>
</section>

<section class="py-32 px-6 md:px-12 bg-[#050505]">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-10 glass rounded-3xl group transition-all duration-500 hover:-translate-y-4 hover:border-red-500/30 shadow-2xl shadow-black" data-aos="zoom-in">
                <span class="text-3xl text-red-500 font-serif italic mb-6 block">I</span>
                <h3 class="text-xl font-bold mb-4 text-white">Launch Fast</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Get started immediately after subscribing and expect a 2 day average turnaround time.</p>
            </div>
            <div class="p-10 glass rounded-3xl group transition-all duration-500 hover:-translate-y-4 hover:border-red-500/30 shadow-2xl shadow-black" data-aos="zoom-in" data-aos-delay="100">
                <span class="text-3xl text-red-500 font-serif italic mb-6 block">II</span>
                <h3 class="text-xl font-bold mb-4 text-white">Unlimited Requests</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Add as many design or development requests to your board as you'd like.</p>
            </div>
            <div class="p-10 glass rounded-3xl group transition-all duration-500 hover:-translate-y-4 hover:border-red-500/30 shadow-2xl shadow-black" data-aos="zoom-in" data-aos-delay="200">
                <span class="text-3xl text-red-500 font-serif italic mb-6 block">III</span>
                <h3 class="text-xl font-bold mb-4 text-white">Affordable Pricing</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Fixed monthly rate. No hidden costs. High end quality for a fraction of the price.</p>
            </div>
        </div>
    </div>
</section>

<section id="works" class="py-32 px-10 bg-[#030303] relative z-10">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16" data-aos="fade-up">
            <div>
                <h2 class="text-xs uppercase tracking-[0.5em] text-red-500 font-bold mb-4">Selected Portfolio</h2>
                <h3 class="text-5xl font-serif italic text-white">Our Works</h3>
            </div>
            <p class="text-gray-500 max-w-xs text-sm mt-4 md:mt-0">A collection of premium digital experiences we've crafted for world class brands.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <?php
            $query = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
            $no = 1; // Inisialisasi nomor urut
            
            while($data = mysqli_fetch_array($query)) {
                $display_no = str_pad($no, 2, "0", STR_PAD_LEFT); 
            ?>
            <div class="group cursor-pointer" data-aos="fade-up">
                <div class="relative overflow-hidden rounded-3xl bg-neutral-900 h-[500px]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/20 to-transparent z-10 opacity-60"></div>
                    <img src="assets/img/<?php echo $data['image_url']; ?>" 
                         class="w-full h-full object-cover transition duration-700 group-hover:scale-105 grayscale group-hover:grayscale-0">
                    
                    <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-center justify-center bg-black/40">
                         <a href="project-detail.php?id=<?php echo $data['id']; ?>" class="w-20 h-20 bg-white rounded-full flex items-center justify-center text-black font-bold text-[10px] tracking-tighter -rotate-12 hover:bg-red-500 hover:text-white transition-all transform hover:scale-110">
                            VIEW
                        </a>
                    </div>
                </div>

                <div class="mt-8 flex justify-between items-start">
                    <div>
                        <p class="text-red-500 text-[10px] uppercase tracking-widest font-bold mb-2"><?php echo $data['category']; ?></p>
                        <h4 class="text-2xl font-serif italic text-white group-hover:text-red-500 transition-colors">
                            <a href="project-detail.php?id=<?php echo $data['id']; ?>"><?php echo $data['title']; ?></a>
                        </h4>
                    </div>
                    <div class="text-gray-600 text-sm font-light italic">
                        <?php echo $display_no; ?>
                    </div>
                </div>
            </div>
            <?php 
                $no++; // Tambah nomor urut
            } 
            ?>
        </div>
    </div>
</section>

<script type="module" src="https://unpkg.com/@splinetool/viewer@1.0.86/build/spline-viewer.js"></script>
<?php include 'footer.php'; ?>