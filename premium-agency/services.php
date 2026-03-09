<?php 
include 'config.php'; 
include 'header.php'; // Ini sudah mencakup <html>, <head>, <style>, partikel, dan <nav>
?>

<title>Services | WEN LAUNCH</title>

<main class="relative z-10">
    <section class="pt-48 pb-20 px-6 md:px-12 max-w-7xl mx-auto">
        <div class="mb-24" data-aos="fade-right">
            <h2 class="text-xs uppercase tracking-[0.6em] text-red-500 font-bold mb-6">Our Expertise</h2>
            <h1 class="text-6xl md:text-8xl font-serif italic text-white leading-tight">
                Specialized <br>
                <span class="text-gradient">Solutions</span>
            </h1>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-20 mb-40">
            <div class="service-node group" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -left-[6px] top-0 w-3 h-3 bg-red-500 rounded-full shadow-[0_0_15px_rgba(239,68,68,0.5)]"></div>
                <h3 class="text-3xl font-bold mb-6 group-hover:text-red-500 transition-colors">Web3 Development</h3>
                <p class="text-gray-400 leading-relaxed text-lg font-light">
                    We focus on Web3 technology integration and solid backend performance using PHP & MySQL to ensure high scalability.
                </p>
            </div>

            <div class="service-node group" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -left-[6px] top-0 w-3 h-3 bg-red-500 rounded-full shadow-[0_0_15px_rgba(239,68,68,0.5)]"></div>
                <h3 class="text-3xl font-bold mb-6 group-hover:text-red-500 transition-colors">UI/UX Strategy</h3>
                <p class="text-gray-400 leading-relaxed text-lg font-light">
                    Designs that are not only visually beautiful, but also intuitive and significantly increase user conversion through in depth research.
                </p>
            </div>
        </div>

        <div class="p-10 md:p-20 glass rounded-[3rem] border border-white/10 shadow-2xl relative overflow-hidden" data-aos="zoom-in">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-red-500/10 blur-[100px]"></div>
            
            <div class="text-center mb-16">
                <h3 class="text-4xl font-bold text-white">Simple Pricing</h3>
                <p class="text-gray-500 mt-4 tracking-widest uppercase text-xs">No hidden fees. Pause or cancel anytime.</p>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-12">
                <div class="text-center md:text-left">
                    <p class="text-sm uppercase tracking-[0.3em] text-red-500 font-bold">Monthly Plan</p>
                    <h4 class="text-7xl font-bold mt-4 text-white">$2,500<span class="text-xl text-gray-600 font-light">/mo</span></h4>
                </div>

                <div class="w-full md:w-px h-px md:h-32 bg-white/10"></div>

                <ul class="text-gray-300 space-y-4 text-lg font-light">
                    <li class="flex items-center gap-3"><span class="text-red-500">✓</span> One request at a time</li>
                    <li class="flex items-center gap-3"><span class="text-red-500">✓</span> Average 48h delivery</li>
                    <li class="flex items-center gap-3"><span class="text-red-500">✓</span> Unlimited revisions</li>
                    <li class="flex items-center gap-3"><span class="text-red-500">✓</span> Pause or cancel anytime</li>
                </ul>

                <a href="contact.php?plan=monthly" 
   class="inline-block w-full md:w-auto bg-white text-black px-12 py-5 rounded-full font-bold hover:bg-red-500 hover:text-white transition-all duration-500 transform hover:scale-105 shadow-xl shadow-white/5 uppercase tracking-widest text-[10px] text-center">
    Get Started
</a>
            </div>
        </div>
    </section>
</main>

<style>
    /* CSS Tambahan Khusus Services agar tidak konflik */
    .service-node { 
        border-left: 1px solid rgba(255,255,255,0.1); 
        padding-left: 3rem; 
        position: relative; 
        transition: all 0.5s ease;
    }
    .service-node:hover {
        border-left: 1px solid #ff3e3e;
    }
</style>

<?php include 'footer.php'; ?>