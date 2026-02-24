<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Najla Sarah Humaira</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap');
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fafafa;
        }
        
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .gradient-text {
            background: linear-gradient(135deg, #ec4899 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: linear-gradient(135deg, rgba(252, 231, 243, 0.8) 0%, rgba(254, 243, 199, 0.8) 100%);
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 overflow-x-hidden">

    <!-- Latar Belakang Estetik -->
    <div class="blob -top-20 -left-20"></div>
    <div class="blob bottom-0 -right-20" style="background: linear-gradient(135deg, #fef3c7 0%, #fce7f3 100%);"></div>

    <main class="max-w-4xl mx-auto px-6 py-12 md:py-24">
        
        <!-- Bagian Hero -->
        <section class="flex flex-col md:flex-row items-center gap-10 mb-20">
            <div class="relative group">
                <div class="absolute -inset-4 bg-gradient-to-tr from-pink-200 to-yellow-200 rounded-full opacity-50 group-hover:opacity-100 transition duration-500 blur-xl"></div>
                
                <div class="relative w-48 h-48 md:w-64 md:h-64 rounded-full overflow-hidden border-4 border-white shadow-2xl">
                    <img src="https://github.com/najlasarah999/najlasarah999.github.io/blob/main/WhatsApp%20Image%202026-01-26%20at%2015.33.11.jpeg?raw=true" 
                         alt="Najla Sarah Humaira" 
                         class="w-full h-full object-cover transform transition duration-700 hover:scale-110" 
                         onerror="this.src='https://ui-avatars.com/api/?name=Najla+Sarah&background=f472b6&color=fff'">
                </div>
            </div>

            <div class="flex-1 text-center md:text-left">
                <span class="inline-block px-4 py-1.5 mb-4 text-sm font-semibold tracking-wider text-pink-600 uppercase bg-pink-50 rounded-full">
                    Mahasiswa & Pengembang
                </span>
                <h1 class="font-display text-4xl md:text-6xl mb-4 leading-tight">
                    Halo, Saya <br/>
                    <span class="gradient-text">Najla Sarah Humaira</span>
                </h1>
                <p class="text-lg text-slate-500 max-w-lg mb-6 leading-relaxed">
                    Mahasiswa Manajemen Informatika yang bersemangat dalam dunia pengembangan web dan desain kreatif.
                </p>
                
                <div class="flex flex-wrap justify-center md:justify-start gap-4">
                    <!-- Tombol Email -->
                    <a href="mailto:najlaasarah20@gmail.com?subject=Halo%20Najla&body=Saya%20tertarik%20untuk%20menghubungi%20Anda" class="bg-slate-900 text-white px-8 py-3 rounded-2xl font-semibold shadow-lg hover:shadow-xl transition-all hover:-translate-y-1 inline-flex items-center gap-2">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                        Email Saya
                    </a>
                    
                    <div class="flex gap-2">
                        <!-- WhatsApp Link -->
                        <a href="https://wa.me/6281563963391" target="_blank" class="p-3 bg-white rounded-2xl border border-slate-100 shadow-sm hover:bg-green-50 transition-colors text-green-500" title="WhatsApp">
                            <i data-lucide="phone" class="w-6 h-6"></i>
                        </a>
                        <!-- Instagram Link Diperbarui -->
                        <a href="https://instagram.com/heyimnajla12" target="_blank" class="p-3 bg-white rounded-2xl border border-slate-100 shadow-sm hover:bg-pink-50 transition-colors text-pink-500" title="Instagram @heyimnajla12">
                            <i data-lucide="instagram" class="w-6 h-6"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Grid Informasi -->
        <section class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-20">
            <!-- Kartu Akademik -->
            <div class="glass-card p-8 rounded-[2rem] shadow-sm border border-white/50">
                <div class="flex items-center gap-3 mb-8">
                    <div class="p-2 bg-pink-100 text-pink-500 rounded-xl">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold">Informasi Akademik</h3>
                </div>
                
                <ul class="space-y-6">
                    <li class="flex flex-col">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Program Studi</span>
                        <span class="text-lg font-medium">Manajemen Informatika</span>
                    </li>
                    <li class="flex flex-col">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Mata Kuliah Utama</span>
                        <span class="text-lg font-medium">Pemrograman Web Lanjut</span>
                    </li>
                    <li class="flex flex-col">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">NIM / Sesi</span>
                        <span class="text-lg font-medium">31242325 <span class="text-slate-300 mx-2">|</span> 2025/2026</span>
                    </li>
                </ul>
            </div>

            <!-- Kartu Pribadi -->
            <div class="glass-card p-8 rounded-[2rem] shadow-sm border border-white/50">
                <div class="flex items-center gap-3 mb-8">
                    <div class="p-2 bg-yellow-100 text-yellow-600 rounded-xl">
                        <i data-lucide="user" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold">Tentang Saya</h3>
                </div>
                
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                            <i data-lucide="cake" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Kelahiran</p>
                            <p class="font-medium">Subang, 20 Agustus 2006</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase">Domisili</p>
                            <p class="font-medium">Subang, Jawa Barat</p>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <p class="text-sm text-slate-500 leading-relaxed italic">
                            "Menyukai desain minimalis dan fungsional. Selalu belajar hal-hal baru di bidang teknologi setiap harinya."
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kemahiran -->
        <section class="text-center">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-[0.3em] mb-8">Kemahiran & Fokus</h3>
            <div class="flex flex-wrap justify-center gap-3">
                <span class="px-6 py-2 bg-white border border-slate-100 rounded-full shadow-sm hover:border-pink-200 transition-colors">UI Design</span>
                <span class="px-6 py-2 bg-white border border-slate-100 rounded-full shadow-sm hover:border-pink-200 transition-colors">HTML/CSS</span>
                <span class="px-6 py-2 bg-white border border-slate-100 rounded-full shadow-sm hover:border-pink-200 transition-colors">Tailwind</span>
                <span class="px-6 py-2 bg-white border border-slate-100 rounded-full shadow-sm hover:border-pink-200 transition-colors">JavaScript</span>
                <span class="px-6 py-2 bg-white border border-slate-100 rounded-full shadow-sm hover:border-pink-200 transition-colors">Creative Coding</span>
            </div>
        </section>

        <!-- Kaki Laman -->
        <footer class="mt-32 pt-10 border-t border-slate-200 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-slate-400 text-sm italic">© 2025 Najla Sarah Humaira. Crafted with Desain.</p>
            <div class="flex items-center gap-2 text-pink-400 font-bold text-[10px] tracking-widest uppercase">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                Build for Future
            </div>
        </footer>

    </main>

    <script>
        // Inisialisasi Ikon Lucide
        lucide.createIcons();
    </script>
</body>
</html>