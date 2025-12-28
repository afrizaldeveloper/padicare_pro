<?php 
include '../config/db.php'; include 'auth.php'; 
if(isset($_POST['add'])){
    $j = $_POST['j']; $i = $_POST['i'];
    $db->query("INSERT INTO news (judul, isi) VALUES ('$j', '$i')");
}
if(isset($_GET['del'])){
    $id = $_GET['del']; $db->query("DELETE FROM news WHERE id_n=$id");
}
?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex text-sm">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <h2 class="text-3xl font-black italic mb-8 uppercase italic text-green-500">Newsroom.</h2>
        <form method="POST" class="bg-white/5 p-8 rounded-[2rem] border border-white/10 mb-8 space-y-4">
            <input name="j" placeholder="Judul Berita" class="w-full bg-black p-4 rounded-xl border border-white/10 outline-none" required>
            <textarea name="i" placeholder="Konten berita..." class="w-full bg-black p-4 rounded-xl border border-white/10 h-32 outline-none" required></textarea>
            <button name="add" class="w-full py-4 bg-green-500 text-black font-black rounded-xl uppercase hover:bg-white transition">Publish Berita</button>
        </form>
        <div class="grid grid-cols-2 gap-6">
            <?php $res = $db->query("SELECT * FROM news ORDER BY tgl DESC"); while($r = $res->fetch_assoc()): ?>
            <div class="bg-white/5 p-8 rounded-[2rem] border border-white/10 italic">
                <h4 class="font-black text-xl mb-4 text-green-500"><?= $r['judul'] ?></h4>
                <a href="?del=<?= $r['id_n'] ?>" class="text-red-500 font-bold uppercase text-[10px]">Hapus Artikel</a>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body></html>