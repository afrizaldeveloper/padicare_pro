<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>PadiCare Pro | Solusi Pakar Padi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#020617] text-white font-sans">
    <nav class="fixed w-full z-50 bg-[#020617]/80 backdrop-blur-md border-b border-white/5">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center">
            <div class="text-2xl font-black italic tracking-tighter text-green-500">PADI<span class="text-white">CARE.</span></div>
            <div class="hidden md:flex space-x-8 text-[10px] font-black uppercase tracking-widest">
                <a href="index.php" class="text-green-500">Beranda</a>
                <a href="diagnosis.php" class="hover:text-green-500 transition">Diagnosa</a>
                <a href="berita.php" class="hover:text-green-500 transition">Berita</a>
                <a href="tentang.php" class="hover:text-green-500 transition">Tentang</a>
                <a href="kontak.php" class="hover:text-green-500 transition">Kontak</a>
            </div>
            <a href="admin/login.php" class="text-[9px] border border-white/20 px-4 py-2 rounded-full font-bold hover:bg-white hover:text-black transition uppercase">Admin</a>
        </div>
    </nav>

    <section class="min-h-screen flex flex-col items-center justify-center text-center px-6">
        <h1 class="text-6xl md:text-8xl font-black italic uppercase leading-none tracking-tighter mb-8">
            PANEN RAYA <br> <span class="text-green-500 text-outline">TANPA KENDALA.</span>
        </h1>
        <p class="max-w-xl text-slate-400 text-lg mb-10 italic">Deteksi penyakit padi secara akurat dengan sistem pakar Certainty Factor buatan ahli agronomi.</p>
        <div class="flex gap-4">
            <a href="diagnosis.php" class="px-10 py-5 bg-green-500 text-black font-black rounded-2xl hover:bg-white transition uppercase italic">Mulai Diagnosa</a>
            <a href="tentang.php" class="px-10 py-5 bg-white/5 border border-white/10 rounded-2xl font-bold hover:bg-white/10 transition uppercase italic text-xs">Pelajari Sistem</a>
        </div>
    </section>
</body>
</html>