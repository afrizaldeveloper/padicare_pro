<?php 
include '../config/db.php'; include 'auth.php'; 
if(isset($_POST['add'])){
    $k = $_POST['k']; $n = $_POST['n'];
    $db->query("INSERT INTO gejala (kode_g, nama_g) VALUES ('$k', '$n')");
}
if(isset($_GET['del'])){
    $id = $_GET['del']; $db->query("DELETE FROM gejala WHERE id_g=$id");
}
?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <h2 class="text-3xl font-black italic mb-8 uppercase italic">Data <span class="text-green-500">Gejala.</span></h2>
        <form method="POST" class="bg-white/5 p-8 rounded-[2rem] border border-white/10 mb-8 flex gap-4">
            <input name="k" placeholder="Kode (G01)" class="w-1/4 bg-black p-4 rounded-xl border border-white/10 outline-none focus:border-green-500" required>
            <input name="n" placeholder="Nama Gejala (Bercak pada daun...)" class="flex-1 bg-black p-4 rounded-xl border border-white/10 outline-none focus:border-green-500" required>
            <button name="add" class="px-8 bg-green-500 text-black font-black rounded-xl uppercase hover:bg-white transition">Tambah</button>
        </form>
        <div class="grid grid-cols-2 gap-4">
            <?php $res = $db->query("SELECT * FROM gejala"); while($r = $res->fetch_assoc()): ?>
            <div class="bg-white/5 p-6 rounded-3xl border border-white/5 flex justify-between items-center group hover:border-green-500 transition">
                <div><span class="text-[10px] font-black text-slate-500 block"><?= $r['kode_g'] ?></span><p class="font-bold text-sm"><?= $r['nama_g'] ?></p></div>
                <a href="?del=<?= $r['id_g'] ?>" class="text-red-500 opacity-0 group-hover:opacity-100 font-bold text-xs uppercase transition">Hapus</a>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body></html>