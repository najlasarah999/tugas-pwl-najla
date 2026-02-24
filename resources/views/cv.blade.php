<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Profesional - Najla Sarah Humaira</title>
    <!-- Tailwind CSS for modern styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .gradient-brand {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }
    </style>
</head>
<body class="text-slate-800 antialiased">

    <div class="max-w-4xl mx-auto my-10 bg-white shadow-2xl rounded-3xl overflow-hidden flex flex-col md:flex-row">
        
        <!-- Sidebar / Bagian Kiri -->
        <div class="md:w-1/3 gradient-brand text-white p-8 flex flex-col items-center text-center">
            <!-- Foto Profil -->
            <div class="w-40 h-40 rounded-full border-4 border-white/30 overflow-hidden mb-6 shadow-lg bg-white/20 flex items-center justify-center">
                <!-- Ganti URL di bawah ini dengan link foto asli Anda -->
                <img src="https://github.com/najlasarah999/najlasarah999.github.io/blob/main/WhatsApp%20Image%202026-01-26%20at%2015.33.11.jpeg?raw=true" 
                     alt="Foto Profil Najla Sarah Humaira" 
                     class="w-full h-full object-cover"
                     onerror="this.src='https://via.placeholder.com/150?text=Foto+Najla'">
            </div>

            <h1 class="text-2xl font-bold leading-tight">Najla Sarah Humaira</h1>
            <p class="text-indigo-100 font-medium mt-2">Mahasiswa Manajemen Informatika</p>
            
            <div class="w-full h-px bg-white/20 my-8"></div>

            <!-- Kontak -->
            <div class="w-full space-y-4 text-left">
                <h3 class="text-sm uppercase tracking-widest font-bold text-indigo-200">Kontak</h3>
                <div class="flex items-center space-x-3">
                    <i data-lucide="mail" class="w-5 h-5 text-indigo-200"></i>
                    <span class="text-sm truncate">najlaasarah20@email.com</span>
                </div>
                <div class="flex items-center space-x-3">
                    <i data-lucide="map-pin" class="w-5 h-5 text-indigo-200"></i>
                    <span class="text-sm">Subang, Jawa Barat</span>
                </div>
                <div class="flex items-center space-x-3">
                    <i data-lucide="linkedin" class="w-5 h-5 text-indigo-200"></i>
                    <span class="text-sm">linkedin.com/in/najla</span>
                </div>
            </div>

            <!-- Bahasa -->
            <div class="w-full mt-10 text-left">
                <h3 class="text-sm uppercase tracking-widest font-bold text-indigo-200 mb-3">Bahasa</h3>
                <p class="text-sm italic text-indigo-100">Bahasa Indonesia (Native)</p>
                <p class="text-sm italic text-indigo-100">English (Dasar)</p>
            </div>
        </div>

        <!-- Konten Utama / Bagian Kanan -->
        <div class="md:w-2/3 p-8 md:p-12 space-y-10 bg-white">
            
            <!-- Tentang Saya -->
            <section>
                <div class="flex items-center space-x-2 mb-4">
                    <i data-lucide="user" class="text-indigo-600"></i>
                    <h2 class="text-xl font-bold text-slate-900 uppercase tracking-wide">Tentang Saya</h2>
                </div>
                <p class="text-slate-600 leading-relaxed">
                    Saya adalah mahasiswa Manajemen Informatika yang berdedikasi dan memiliki antusiasme tinggi dalam bidang teknologi informasi. Fokus utama saya adalah pengembangan web (Web Development) dan desain antarmuka yang intuitif. Saya senang mempelajari teknologi baru dan siap berkontribusi dalam tim kreatif.
                </p>
            </section>

            <!-- Pendidikan -->
            <section>
                <div class="flex items-center space-x-2 mb-4">
                    <i data-lucide="graduation-cap" class="text-indigo-600"></i>
                    <h2 class="text-xl font-bold text-slate-900 uppercase tracking-wide">Pendidikan</h2>
                </div>
                <div class="border-l-2 border-indigo-100 pl-4 ml-3">
                    <div class="relative mb-2">
                        <div class="absolute -left-[21px] top-1.5 w-3 h-3 rounded-full bg-indigo-600"></div>
                        <h3 class="font-bold text-slate-800">D3 Manajemen Informatika</h3>
                        <p class="text-sm text-indigo-600 font-semibold">STMIK IKMI Cirebon</p>
                        <p class="text-sm text-slate-500 italic">2024 - Sekarang</p>
                    </div>
                </div>
            </section>

            <!-- Keahlian -->
            <section>
                <div class="flex items-center space-x-2 mb-4">
                    <i data-lucide="code" class="text-indigo-600"></i>
                    <h2 class="text-xl font-bold text-slate-900 uppercase tracking-wide">Keahlian Teknis</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-center p-3 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-md transition-shadow">
                        <div class="bg-orange-100 text-orange-600 p-2 rounded-lg mr-3">
                            <i data-lucide="layout" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="font-semibold block text-slate-700">HTML & CSS</span>
                            <span class="text-xs text-slate-500">Struktur & Styling Web</span>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-md transition-shadow">
                        <div class="bg-red-100 text-red-600 p-2 rounded-lg mr-3">
                            <i data-lucide="database" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="font-semibold block text-slate-700">Laravel</span>
                            <span class="text-xs text-slate-500">Framework PHP</span>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-md transition-shadow">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg mr-3">
                            <i data-lucide="pen-tool" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="font-semibold block text-slate-700">UI/UX Dasar</span>
                            <span class="text-xs text-slate-500">Desain Web Sederhana</span>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-slate-50 rounded-xl border border-slate-100 hover:shadow-md transition-shadow">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg mr-3">
                            <i data-lucide="terminal" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <span class="font-semibold block text-slate-700">Problem Solving</span>
                            <span class="text-xs text-slate-500">Logika Pemrograman</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="pt-10 text-center text-slate-400 text-xs italic border-t border-slate-100">
                Dibuat dengan semangat untuk portofolio digital &bull; 2024
            </footer>
        </div>
    </div>

    <script>
        // Inisialisasi icon Lucide
        lucide.createIcons();
    </script>
</body>
</html>