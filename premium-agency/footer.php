<footer class="py-20 px-10 border-t border-white/5 mt-20">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center text-gray-500 text-xs tracking-widest">
        <div class="text-center md:text-left">
            <p>© 2026 STELLAR STACK AGENCY. All rights reserved.</p>
        </div>
        
        <div class="flex space-x-8 mt-6 md:mt-0">
            <a href="#" class="hover:text-white transition">INSTAGRAM</a>
            <a href="#" class="hover:text-white transition">TWITTER</a>
            <a href="login.php" class="text-gray-600 hover:text-red-500 transition flex items-center">
                ADMIN
            </a>
        </div>
    </div>
</footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // 1. Initialize AOS (Animate on Scroll)
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-cubic'
        });

        // 2. Fade-in effect on page load (Smooth Entrance)
        document.addEventListener("DOMContentLoaded", function() {
            document.body.style.transition = "opacity 1s ease-in-out";
            document.body.style.opacity = "1";
        });

        // 3. Smooth scroll for anchor links (Navigasi mulus)
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                // Cek apakah elemen tujuan ada
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>