<?php 
include '../config/db.php'; include 'auth.php'; 
if(isset($_POST['add'])){
    $k = $_POST['k']; $n = $_POST['n']; $s = $_POST['s'];
    $db->query("INSERT INTO penyakit (kode_p, nama_p, solusi) VALUES ('$k', '$n', '$s')");
}
if(isset($_GET['del'])){
    $id = $_GET['del']; $db->query("DELETE FROM penyakit WHERE id_p=$id");
}
?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <h2 class="text-3xl font-black italic mb-8 uppercase italic">Data <span class="text-green-500">Penyakit.</span></h2>
        <form method="POST" class="bg-white/5 p-8 rounded-[2rem] border border-white/10 mb-8 grid grid-cols-2 gap-4">
            <input name="k" placeholder="Kode (P01)" class="bg-black p-4 rounded-xl border border-white/10 outline-none focus:border-green-500">
            <input name="n" placeholder="Nama Penyakit" class="bg-black p-4 rounded-xl border border-white/10 outline-none focus:border-green-500">
            <textarea name="s" placeholder="Solusi penanganan..." class="col-span-2 bg-black p-4 rounded-xl border border-white/10 h-24 outline-none focus:border-green-500"></textarea>
            <button name="add" class="col-span-2 py-4 bg-green-500 text-black font-black rounded-xl uppercase hover:bg-white transition">Simpan Data</button>
        </form>
        <div class="bg-white/5 rounded-[2rem] border border-white/10 overflow-hidden">
            <table class="w-full text-left text-sm">
                <tr class="bg-white/5 text-[10px] uppercase font-black tracking-widest text-slate-500 italic">
                    <th class="p-6">Kode</th><th class="p-6">Nama Penyakit</th><th class="p-6 text-center">Aksi</th>
                </tr>
                <?php $res = $db->query("SELECT * FROM penyakit"); while($r = $res->fetch_assoc()): ?>
                <tr class="border-t border-white/5">
                    <td class="p-6 font-bold text-green-500"><?= $r['kode_p'] ?></td>
                    <td class="p-6 font-medium"><?= $r['nama_p'] ?></td>
                    <td class="p-6 text-center"><a href="?del=<?= $r['id_p'] ?>" class="text-red-500 font-bold hover:underline">Hapus</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </main>
</body></html>