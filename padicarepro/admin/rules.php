<?php 
include '../config/db.php'; include 'auth.php'; 
if(isset($_POST['add'])){
    $p = $_POST['p']; $g = $_POST['g']; $b = $_POST['b'];
    $db->query("INSERT INTO rules (id_p, id_g, bobot_pakar) VALUES ('$p', '$g', '$b')");
}
if(isset($_GET['del'])){
    $id = $_GET['del']; $db->query("DELETE FROM rules WHERE id_r=$id");
}
?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <h2 class="text-3xl font-black italic mb-8 uppercase italic">Basis <span class="text-green-500">Aturan.</span></h2>
        <form method="POST" class="bg-white/5 p-8 rounded-[2rem] border border-white/10 mb-8 grid grid-cols-3 gap-4">
            <select name="p" class="bg-black p-4 rounded-xl border border-white/10 outline-none text-xs font-bold uppercase" required>
                <option value="">Pilih Penyakit</option>
                <?php $pen = $db->query("SELECT * FROM penyakit"); while($p = $pen->fetch_assoc()) echo "<option value='".$p['id_p']."'>".$p['kode_p']." - ".$p['nama_p']."</option>"; ?>
            </select>
            <select name="g" class="bg-black p-4 rounded-xl border border-white/10 outline-none text-xs font-bold uppercase" required>
                <option value="">Pilih Gejala</option>
                <?php $gej = $db->query("SELECT * FROM gejala"); while($g = $gej->fetch_assoc()) echo "<option value='".$g['id_g']."'>".$g['kode_g']." - ".$g['nama_g']."</option>"; ?>
            </select>
            <input name="b" type="number" step="0.1" max="1" min="0" placeholder="Bobot (0.0 - 1.0)" class="bg-black p-4 rounded-xl border border-white/10 outline-none focus:border-green-500" required>
            <button name="add" class="col-span-3 py-4 bg-green-500 text-black font-black rounded-xl uppercase hover:bg-white transition">Hubungkan Basis Pengetahuan</button>
        </form>
        <div class="bg-white/5 rounded-[2rem] border border-white/10 overflow-hidden text-xs">
            <table class="w-full text-left">
                <tr class="bg-white/5 uppercase font-black text-slate-500 italic"><th class="p-6">Penyakit</th><th class="p-6">Gejala</th><th class="p-6">Bobot Pakar</th><th class="p-6">Aksi</th></tr>
                <?php $res = $db->query("SELECT rules.*, penyakit.nama_p, gejala.nama_g FROM rules JOIN penyakit ON rules.id_p=penyakit.id_p JOIN gejala ON rules.id_g=gejala.id_g"); while($r = $res->fetch_assoc()): ?>
                <tr class="border-t border-white/5">
                    <td class="p-6 font-bold text-green-500"><?= $r['nama_p'] ?></td>
                    <td class="p-6"><?= $r['nama_g'] ?></td>
                    <td class="p-6 font-black"><?= $r['bobot_pakar'] ?></td>
                    <td class="p-6"><a href="?del=<?= $r['id_r'] ?>" class="text-red-500 font-bold hover:underline italic">Hapus</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </main>
</body></html>