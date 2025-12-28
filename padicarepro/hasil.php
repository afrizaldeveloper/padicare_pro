<?php 
include 'config/db.php'; 
include 'core/logic.php'; 
$nama = $_POST['petani'];
$pilihan = $_POST['gejala'];
$diagnosa = hitungDiagnosa($pilihan, $db);
?>
<!DOCTYPE html>
<html>
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white">
    <nav class="w-full border-b border-white/5">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
            <a href="index.php" class="text-2xl italic text-green-500">PADI<span class="text-white">CARE.</span></a>
            <div class="space-x-8">
                <a href="index.php">Beranda</a>
                <a href="diagnosis.php">Diagnosa</a>
                <a href="berita.php">Berita</a>
                <a href="tentang.php">Tentang</a>
                <a href="kontak.php">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto py-20 px-6">
        <h2 class="text-5xl font-black italic uppercase mb-2">Hasil <span class="text-green-500">Analisis.</span></h2>
        <p class="text-slate-500 font-bold uppercase text-[10px] mb-12 tracking-widest">Diagnosa untuk Sdr. <?= $nama ?></p>

        <?php if(!empty($diagnosa)): ?>
            <div class="bg-green-500 p-12 rounded-[4rem] text-black mb-10 relative overflow-hidden">
                <p class="text-[10px] font-black uppercase tracking-widest mb-2">Probabilitas Tertinggi</p>
                <h3 class="text-5xl font-black italic uppercase mb-2"><?= $diagnosa[0]['nama'] ?></h3>
                <h4 class="text-7xl font-black mb-8"><?= number_format($diagnosa[0]['skor'], 2) ?>%</h4>
                <div class="bg-black/10 p-8 rounded-3xl border border-black/5">
                    <p class="font-black text-xs uppercase mb-2 italic">Solusi Penanganan:</p>
                    <p class="font-medium italic text-lg"><?= $diagnosa[0]['solusi'] ?></p>
                </div>
            </div>

            <?php if(count($diagnosa) > 1): ?>
                <p class="text-slate-500 font-black text-[10px] uppercase mb-4 px-6 italic">Kemungkinan Lain:</p>
                <div class="space-y-4">
                    <?php for($i=1; $i<count($diagnosa); $i++): ?>
                    <div class="p-8 bg-white/5 rounded-[2.5rem] border border-white/5 flex justify-between items-center italic">
                        <span class="font-bold"><?= $diagnosa[$i]['nama'] ?></span>
                        <span class="font-black text-green-500"><?= number_format($diagnosa[$i]['skor'], 2) ?>%</span>
                    </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-white/5 p-20 rounded-[4rem] text-center italic text-slate-500 border border-white/5">
                Penyakit tidak terdeteksi. Silakan coba pilih gejala yang lebih spesifik.
            </div>
        <?php endif; ?>

        <div class="mt-12 flex gap-4">
            <button onclick="window.print()" class="flex-1 py-5 bg-white/5 border border-white/10 rounded-2xl font-black uppercase italic text-xs hover:bg-white/20 transition">Cetak Laporan</button>
            <a href="diagnosis.php" class="flex-1 py-5 bg-green-500 text-black text-center rounded-2xl font-black uppercase italic text-xs">Diagnosa Ulang</a>
        </div>
    </div>
</body>
</html>