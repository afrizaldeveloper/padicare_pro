<?php include '../config/db.php'; include 'auth.php'; 
if(isset($_GET['del'])){ $id = $_GET['del']; $db->query("DELETE FROM messages WHERE id_m=$id"); }
?>
<!DOCTYPE html>
<html><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex">
    <?php include 'sidebar.php'; ?>
    <main class="flex-1 p-12">
        <h2 class="text-3xl font-black italic mb-8 uppercase italic text-red-500">Inbox.</h2>
        <div class="space-y-4">
            <?php $res = $db->query("SELECT * FROM messages ORDER BY tgl DESC"); while($r = $res->fetch_assoc()): ?>
            <div class="bg-white/5 p-8 rounded-[2rem] border border-white/10 flex justify-between items-center group">
                <div class="flex gap-10 items-center italic">
                    <div><p class="text-[10px] font-black uppercase text-slate-500">Dari:</p><p class="font-bold"><?= $r['nama'] ?></p></div>
                    <div class="max-w-xl"><p class="text-[10px] font-black uppercase text-slate-500">Pesan:</p><p class="text-sm opacity-70 italic"><?= $r['pesan'] ?></p></div>
                </div>
                <a href="?del=<?= $r['id_m'] ?>" class="bg-red-600/20 text-red-500 px-6 py-3 rounded-xl font-bold uppercase text-[10px] group-hover:bg-red-600 group-hover:text-white transition">Hapus</a>
            </div>
            <?php endwhile; ?>
        </div>
    </main>
</body></html>