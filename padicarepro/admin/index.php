<?php include '../config/db.php'; include 'auth.php'; ?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <header class="mb-12">
            <h1 class="text-5xl font-black italic uppercase italic tracking-tighter">System <span class="text-green-500">Overview.</span></h1>
            <p class="text-slate-500 mt-2 font-bold uppercase text-[10px] tracking-[0.5em]">Selamat Datang, Admin PadiCare</p>
        </header>
        <div class="grid grid-cols-4 gap-6">
            <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/10 italic">
                <p class="text-[10px] font-bold text-slate-500 mb-2 uppercase">Total Penyakit</p>
                <h3 class="text-4xl font-black"><?= $db->query("SELECT * FROM penyakit")->num_rows ?></h3>
            </div>
            <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/10 italic">
                <p class="text-[10px] font-bold text-slate-500 mb-2 uppercase">Total Gejala</p>
                <h3 class="text-4xl font-black"><?= $db->query("SELECT * FROM gejala")->num_rows ?></h3>
            </div>
            <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/10 italic">
                <p class="text-[10px] font-bold text-slate-500 mb-2 uppercase">Rules Aktif</p>
                <h3 class="text-4xl font-black text-green-500"><?= $db->query("SELECT * FROM rules")->num_rows ?></h3>
            </div>
            <div class="bg-white/5 p-8 rounded-[2.5rem] border border-white/10 italic">
                <p class="text-[10px] font-bold text-slate-500 mb-2 uppercase">Pesan Baru</p>
                <h3 class="text-4xl font-black text-blue-500"><?= $db->query("SELECT * FROM messages")->num_rows ?></h3>
            </div>
        </div>
    </main>
</body></html>