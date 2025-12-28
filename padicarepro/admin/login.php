<?php
include '../config/db.php';
if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($db, $_POST['username']);
    $pass = md5($_POST['password']);
    $query = mysqli_query($db, "SELECT * FROM admins WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['login_admin'] = $user;
        header("Location: index.php");
    } else { $error = "Username atau Password Salah!"; }
}
?>
<!DOCTYPE html>
<html lang="id"><head><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-[#020617] text-white flex items-center justify-center min-h-screen">
    <form method="POST" class="bg-white/5 p-10 rounded-[3rem] border border-white/10 w-96">
        <h2 class="text-3xl font-black italic mb-8 text-center uppercase">Admin <span class="text-green-500">Login</span></h2>
        <?php if(isset($error)): ?><p class="text-red-500 text-center mb-4 text-xs font-bold"><?= $error ?></p><?php endif; ?>
        <input name="username" placeholder="Username" class="w-full p-4 bg-black/40 border border-white/10 rounded-2xl mb-4 outline-none focus:border-green-500" required>
        <input name="password" type="password" placeholder="Password" class="w-full p-4 bg-black/40 border border-white/10 rounded-2xl mb-6 outline-none focus:border-green-500" required>
        <button name="login" class="w-full py-4 bg-green-500 text-black font-black rounded-2xl hover:bg-white transition uppercase">Masuk Sistem</button>
    </form>
</body></html>