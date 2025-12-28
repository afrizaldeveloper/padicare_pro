<?php include 'config/db.php'; 
if(isset($_POST['send'])){
    $n = input($_POST['nama']); $e = input($_POST['email']); $p = input($_POST['pesan']);
    $db->query("INSERT INTO messages (nama, email, pesan) VALUES ('$n', '$e', '$p')");
    $msg = "Terima kasih! Pesan Anda telah kami terima.";
}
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
                <a href="kontak.php" class="text-green-500">Kontak</a>
            </div>
        </div>
    </nav>

    <div class="max-w-xl mx-auto py-20">
        <h2 class="text-5xl font-black italic uppercase text-center mb-10">Kirim <span class="text-green-500">Pesan.</span></h2>
        <?php if(isset($msg)): ?> <div class="bg-green-500 p-4 rounded-2xl mb-6 text-black font-black italic text-center text-sm"><?= $msg ?></div> <?php endif; ?>
        <form method="POST" class="space-y-4">
            <input name="nama" placeholder="Nama Anda" class="w-full bg-white/5 p-5 rounded-2xl border border-white/10 outline-none focus:border-green-500 transition" required>
            <input name="email" type="email" placeholder="Email" class="w-full bg-white/5 p-5 rounded-2xl border border-white/10 outline-none focus:border-green-500 transition" required>
            <textarea name="pesan" placeholder="Apa keluhan Anda?" class="w-full bg-white/5 p-5 rounded-2xl border border-white/10 h-32 outline-none focus:border-green-500 transition" required></textarea>
            <button name="send" class="w-full bg-green-500 py-5 rounded-2xl text-black font-black uppercase italic hover:bg-white transition">Kirim ke Sistem</button>
        </form>
    </div>
</body>
</html>