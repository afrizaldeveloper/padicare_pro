<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html>
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white">
    <nav class="w-full border-b border-white/5">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-black italic text-green-500">PADI<span class="text-white">CARE.</span></a>
            <div class="space-x-8 text-[10px] font-black uppercase tracking-widest">
                <a href="index.php">Beranda</a>
                <a href="diagnosis.php">Diagnosa</a>
                <a href="berita.php">Berita</a>
                <a href="tentang.php" class="text-green-500">Tentang</a>
                <a href="kontak.php">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-20 px-6">
        <h2 class="text-5xl font-black italic uppercase mb-10">Mengenal <span class="text-green-500">PadiCare.</span></h2>
        <div class="space-y-6">
            <div class="bg-white/5 p-10 rounded-[3rem] border border-white/5">
                <h4 class="text-xl font-black text-green-500 mb-4 italic uppercase">Apa itu Certainty Factor?</h4>
                <p class="text-slate-400 leading-relaxed italic">Metode ini digunakan untuk mengakomodasi ketidakpastian pemikiran seorang pakar. Kami menggabungkan nilai kepercayaan user dengan bobot pakar asli untuk menghasilkan diagnosa yang sangat mendekati kenyataan lapangan.</p>
            </div>
            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 italic">
                    <p class="text-3xl font-black mb-2">100%</p>
                    <p class="text-[10px] uppercase font-bold text-slate-500">Data Pakar Akurat</p>
                </div>
                <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 italic">
                    <p class="text-3xl font-black mb-2">Real-time</p>
                    <p class="text-[10px] uppercase font-bold text-slate-500">Analisis Hasil</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>