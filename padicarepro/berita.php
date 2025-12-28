<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Berita Tani Pro | PadiCare Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .news-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2.5rem; }
        .text-outline { -webkit-text-stroke: 1px rgba(16, 185, 129, 0.2); color: transparent; }
        .card-img { transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1); }
        .group:hover .card-img { transform: scale(1.1); }
    </style>
</head>
<body class="bg-[#020617] text-white font-sans selection:bg-green-500 selection:text-black">

    <nav class="fixed w-full z-50 bg-[#020617]/90 backdrop-blur-xl border-b border-white/5">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center text-[10px] font-black uppercase tracking-[0.3em]">
            <a href="index.php" class="text-2xl italic tracking-tighter text-green-500">PADI<span class="text-white">CARE.</span></a>
            <div class="hidden md:flex space-x-10">
                <a href="index.php" class="hover:text-green-500 transition">Beranda</a>
                <a href="diagnosis.php" class="hover:text-green-500 transition">Diagnosa</a>
                <a href="berita.php" class="text-green-500">Berita</a>
                <a href="tentang.php" class="hover:text-green-500 transition">Tentang</a>
                <a href="kontak.php" class="hover:text-green-500 transition">Kontak</a>
            </div>
            <a href="admin/login.php" class="border border-white/20 px-5 py-2 rounded-full hover:bg-white hover:text-black transition uppercase italic">Admin</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-8 pt-40 pb-24">
        
        <header class="mb-20 relative">
            <h1 class="text-[10rem] font-black italic uppercase leading-none tracking-tighter text-outline absolute -top-20 -left-10 select-none pointer-events-none opacity-40">NEWS</h1>
            <h2 class="relative text-7xl font-black italic uppercase tracking-tighter">Journal <span class="text-green-500">Pakar.</span></h2>
            <p class="text-slate-500 mt-4 font-bold uppercase text-[10px] tracking-[0.5em] italic">Referensi Terpercaya Untuk Petani Padi Modern</p>
        </header>

        <div class="news-grid">
            
            <?php
            // Array 15 Artikel dengan Gambar yang sudah divalidasi (Picsum ID agar stabil)
            $articles = [
                ['tag' => 'Penyakit', 'judul' => 'Waspada Ledakan Hama Wereng', 'id_img' => '10'],
                ['tag' => 'Teknik', 'judul' => 'Sistem SRI: Hemat Air Hasil Melimpah', 'id_img' => '11'],
                ['tag' => 'Info', 'judul' => 'Harga Gabah Kering Naik Bulan Ini', 'id_img' => '12'],
                ['tag' => 'Hama', 'judul' => 'Mengusir Tikus Dengan Burung Hantu', 'id_img' => '13'],
                ['tag' => 'Tanah', 'judul' => 'Cara Menjaga Kelembapan Tanah Sawah', 'id_img' => '14'],
                ['tag' => 'Pupuk', 'judul' => 'Manfaat Kompos Dari Jerami Padi', 'id_img' => '15'],
                ['tag' => 'Alat', 'judul' => 'Modernisasi Dengan Traktor Remote', 'id_img' => '16'],
                ['tag' => 'Bibit', 'judul' => 'Varietas Unggul Tahan Genangan Air', 'id_img' => '17'],
                ['tag' => 'Ekspor', 'judul' => 'Peluang Ekspor Beras Organik 2025', 'id_img' => '18'],
                ['tag' => 'Cuaca', 'judul' => 'Prediksi Musim Tanam Dari BMKG', 'id_img' => '19'],
                ['tag' => 'AI', 'judul' => 'Mendeteksi Jamur Lewat Kamera HP', 'id_img' => '20'],
                ['tag' => 'Edukasi', 'judul' => 'Pelatihan Petani Milenial Gratis', 'id_img' => '21'],
                ['tag' => 'Pasca Panen', 'judul' => 'Teknik Pengemasan Beras Premium', 'id_img' => '22'],
                ['tag' => 'Lahan', 'judul' => 'Rehabilitasi Tanah Asam Secara Alami', 'id_img' => '23'],
                ['tag' => 'Teknologi', 'judul' => 'Penyemprotan Drone Lebih Presisi', 'id_img' => '24'],
            ];

            foreach($articles as $a):
            ?>
            <div class="group bg-white/5 border border-white/5 rounded-[2.5rem] overflow-hidden hover:border-green-500/50 transition-all duration-500 flex flex-col h-full">
                <div class="relative h-56 overflow-hidden bg-slate-900">
                    <img 
                        src="https://picsum.photos/id/<?= $a['id_img'] ?>/600/400" 
                        alt="News Image" 
                        class="card-img w-full h-full object-cover grayscale group-hover:grayscale-0"
                        onerror="this.src='https://via.placeholder.com/600x400/020617/10B981?text=PadiCare+News'"
                    >
                    <div class="absolute top-5 left-5">
                        <span class="bg-green-500 text-black px-4 py-1 rounded-full text-[8px] font-black uppercase tracking-widest italic"><?= $a['tag'] ?></span>
                    </div>
                </div>

                <div class="p-8 flex flex-col justify-between flex-grow">
                    <div>
                        <h3 class="text-2xl font-black italic uppercase leading-tight group-hover:text-green-500 transition duration-300 mb-4"><?= $a['judul'] ?></h3>
                        <p class="text-slate-500 text-xs italic leading-relaxed line-clamp-2">Pelajari solusi praktis dan hasil riset terbaru dari para ahli agronomi untuk meningkatkan kualitas panen padi Anda...</p>
                    </div>
                    <div class="mt-8 flex items-center justify-between">
                        <a href="#" class="text-[10px] font-black uppercase tracking-[0.2em] border-b-2 border-green-500 pb-1 hover:text-green-500 transition">Baca Detail →</a>
                        <span class="text-[9px] text-slate-700 font-bold uppercase tracking-widest">28 Des 2025</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

        </div>

        <section class="mt-24 bg-green-500 rounded-[3.5rem] p-12 md:p-16 text-black flex flex-col md:flex-row items-center justify-between gap-10 overflow-hidden relative">
            <div class="relative z-10">
                <h4 class="text-5xl font-black italic uppercase leading-none mb-4">Butuh Panduan?</h4>
                <p class="font-bold text-sm opacity-90 max-w-lg italic uppercase tracking-tight leading-relaxed">Sistem pakar kami siap membantu diagnosa penyakit tanaman padi Anda secara otomatis dengan akurasi tinggi.</p>
            </div>
            <a href="diagnosis.php" class="relative z-10 bg-black text-white px-12 py-6 rounded-2xl font-black uppercase italic tracking-widest hover:scale-105 transition-transform duration-300 shadow-2xl">Cek Kondisi Padi</a>
            <div class="absolute -right-10 -bottom-10 text-[15rem] font-black italic text-black/5 select-none uppercase">PADI</div>
        </section>

    </main>

    <footer class="border-t border-white/5 py-16 text-center">
        <div class="text-2xl font-black italic text-green-500 mb-4 uppercase">PADI<span class="text-white">CARE.</span></div>
        <p class="text-[9px] font-bold text-slate-600 uppercase tracking-[0.8em] italic">Expert AI System Project &copy; 2025</p>
    </footer>

</body>
</html>