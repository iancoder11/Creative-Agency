<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { 
            background-color: #030303; 
            color: #f1f1f1; 
            margin: 0; padding: 0; overflow-x: hidden;
        }
        
        /* 1. Grain Texture Background */
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iNDAwIiB2aWV3Qm94PSIwIDAgNDAwIDQwMCI+PGZpbHRlciBpZD0ibm9pc2VGaWx0ZXIiPjxmZVR1cmJ1bGVuY2UgdHlwZT0iZnJhY3RhbE5vaXNlIiBiYXNlRnJlcXVlbmN5PSIwLjkiIG51bSBPY3RhdmVzPSIzIiBzdGl0Y2hUaWxlcz0ic3RpdGNoIi8+PC9maWx0ZXI+PHJlY3Qgd2lkdGg9IjEwMCUiIGhlaWdodD0iMTAwJSIgZmlsdGVyPSJ1cmwoI25vaXNlRmlsdGVyKSIvPjwvc3ZnPg==');
            opacity: 0.03; 
            pointer-events: none; z-index: 100;
        }

        /* 2. Animasi Ambient Glow */
        body::after {
            content: "";
            position: fixed;
            top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle at center, rgba(255, 62, 62, 0.03) 0%, transparent 40%),
                        radial-gradient(circle at 20% 30%, rgba(100, 100, 255, 0.02) 0%, transparent 30%);
            animation: rotateGlow 20s linear infinite;
            z-index: -20;
            pointer-events: none;
        }

        @keyframes rotateGlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .font-serif { font-family: 'Playfair Display', serif; }

        .glass {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
        }

        .text-gradient { 
            background: linear-gradient(135deg, #ffffff 0%, #a1a1a1 50%, #ffffff 100%);
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            display: inline-block;
        }

        @keyframes subtleFloat {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(1deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }
        .float-3d { animation: subtleFloat 8s ease-in-out infinite; }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #030303; }
        ::-webkit-scrollbar-thumb { background: #222; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #333; }
    </style>
</head>
<body class="font-sans antialiased text-[#f1f1f1]">

<canvas id="bg-animation" class="fixed top-0 left-0 w-full h-full -z-10 pointer-events-none"></canvas>

<script>
    const canvas = document.getElementById('bg-animation');
    const ctx = canvas.getContext('2d');
    let particles = [];

    function initCanvas() {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.size = Math.random() * 2 + 0.1;
            this.speedX = Math.random() * 0.5 - 0.25;
            this.speedY = Math.random() * 0.5 - 0.25;
            this.opacity = Math.random() * 0.5;
        }
        update() {
            this.x += this.speedX;
            this.y += this.speedY;
            if (this.x > canvas.width) this.x = 0;
            if (this.x < 0) this.x = canvas.width;
            if (this.y > canvas.height) this.y = 0;
            if (this.y < 0) this.y = canvas.height;
        }
        draw() {
            ctx.fillStyle = `rgba(255, 255, 255, ${this.opacity})`;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
            ctx.fill();
        }
    }

    function createParticles() {
        particles = [];
        for (let i = 0; i < 100; i++) {
            particles.push(new Particle());
        }
    }

    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => {
            p.update();
            p.draw();
        });
        requestAnimationFrame(animate);
    }

    window.addEventListener('resize', () => {
        initCanvas();
        createParticles();
    });

    initCanvas();
    createParticles();
    animate();
</script>

<nav class="fixed w-full z-50 px-6 md:px-12 py-4 flex justify-between items-center bg-black/40 backdrop-blur-md border-b border-white/5 transition-all duration-300">
    <div class="text-lg font-bold tracking-tighter cursor-pointer flex items-center space-x-2" onclick="window.location.href='index.php'">
        <span class="bg-red-500 w-2 h-2 rounded-full"></span>
        <span>STELLAR STACK</span>
    </div>

    <div class="hidden md:flex items-center space-x-8 text-[10px] uppercase tracking-[0.2em] text-gray-400 font-medium">
        <a href="index.php" class="hover:text-white transition">About</a>
        <a href="services.php" class="hover:text-white transition">Services</a>
        <a href="index.php#works" class="hover:text-white transition">Cases</a>
        
        <?php if(isset($_SESSION['admin_logged_in'])): ?>
            <a href="admin.php" class="text-red-500 hover:text-white transition">Dashboard</a>
            <a href="logout.php" class="text-gray-500 hover:text-red-500 transition">Logout</a>
        <?php else: ?>
            <a href="login.php" class="hover:text-white transition text-[9px]">Login</a>
        <?php endif; ?>

        <a href="contact.php" class="px-5 py-2 border border-white/20 hover:border-red-500 hover:bg-red-500 hover:text-white transition-all duration-500 rounded-full text-white">
            Contact
        </a>
    </div>

    <div class="md:hidden text-white">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
        </svg>
    </div>
</nav>