<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html>
<head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white">
    <nav class="w-full border-b border-white/5">
        <div class="max-w-7xl mx-auto px-8 py-6 flex justify-between items-center text-[10px] font-black uppercase tracking-widest">
            <a href="index.php" class="text-2xl italic text-green-500">PADI<span class="text-white">CARE.</span></a>
            <div class="space-x-8">
                <a href="index.php">Beranda</a>
                <a href="diagnosis.php" class="text-green-500">Diagnosa</a>
                <a href="berita.php">Berita</a>
                <a href="tentang.php">Tentang</a>
                <a href="kontak.php">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto py-20 px-6">
        <header class="mb-12">
            <h2 class="text-6xl font-black italic uppercase mb-2">Deteksi <span class="text-green-500">AI.</span></h2>
            <p class="text-slate-500 font-bold uppercase text-[10px] tracking-widest italic">Pilih gejala yang dialami tanaman padi Anda</p>
        </header>

        <form action="hasil.php" method="POST" class="space-y-4">
            <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/5 mb-8">
                <input name="petani" placeholder="Nama Petani" class="w-full bg-black/40 p-5 rounded-2xl border border-white/10 outline-none focus:border-green-500" required>
            </div>

            <?php 
            $res = $db->query("SELECT * FROM gejala ORDER BY kode_g ASC");
            while($g = $res->fetch_assoc()): ?>
            <div class="flex items-center justify-between p-8 bg-white/5 rounded-[2.5rem] border border-white/5 hover:border-green-500 transition group">
                <span class="font-bold italic text-lg"><?= $g['nama_g'] ?></span>
                <select name="gejala[<?= $g['id_g'] ?>]" class="bg-black text-[10px] font-black p-4 rounded-xl border border-white/10 uppercase">
                    <option value="0">Tidak Ada</option>
                    <option value="0.4">Kurang Yakin</option>
                    <option value="0.6">Yakin</option>
                    <option value="0.8">Sangat Yakin</option>
                    <option value="1.0">Pasti</option>
                </select>
            </div>
            <?php endwhile; ?>
            
            <button class="w-full bg-green-500 py-8 rounded-[3rem] text-black font-black text-2xl uppercase italic mt-10 hover:scale-95 transition">Proses Diagnosa AI</button>
        </form>
    </div>
</body>
</html>