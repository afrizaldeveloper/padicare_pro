<?php
/**
 * Fungsi Utama Perhitungan Certainty Factor
 * @param array $gejala_terpilih -> Diambil dari $_POST['gejala'] di diagnosis.php
 * @param object $db -> Koneksi database
 */
function hitungDiagnosa($gejala_terpilih, $db) {
    $hasil_akhir = [];

    // 1. Ambil semua data penyakit yang telah Anda inputkan
    $query_penyakit = mysqli_query($db, "SELECT * FROM penyakit");

    while ($penyakit = mysqli_fetch_assoc($query_penyakit)) {
        $id_p = $penyakit['id_p'];
        $cf_list = [];

        // 2. Cari aturan/rules (bobot pakar) yang Anda hubungkan ke penyakit ini
        $query_rules = mysqli_query($db, "SELECT * FROM rules WHERE id_p = '$id_p'");

        while ($rule = mysqli_fetch_assoc($query_rules)) {
            $id_g = $rule['id_g'];
            $bobot_pakar = $rule['bobot_pakar'];

            // 3. Cek apakah User memilih gejala yang ada dalam aturan ini
            if (isset($gejala_terpilih[$id_g]) && $gejala_terpilih[$id_g] > 0) {
                $bobot_user = $gejala_terpilih[$id_g];
                
                // Rumus CF Gejala: CF[H,E] = CF[E] * CF[Pakar]
                $cf_list[] = $bobot_user * $bobot_pakar;
            }
        }

        // 4. Jika ada gejala yang cocok, lakukan kombinasi (CF Combine)
        if (!empty($cf_list)) {
            $cf_kombinasi = $cf_list[0];

            // Jika gejala yang dipilih lebih dari satu, gunakan rumus kombinasi
            for ($i = 1; $i < count($cf_list); $i++) {
                $cf_baru = $cf_list[$i];
                // Rumus: CF_lama + CF_baru * (1 - CF_lama)
                $cf_kombinasi = $cf_kombinasi + ($cf_baru * (1 - $cf_kombinasi));
            }

            // Simpan hasil perhitungan ke dalam array
            $hasil_akhir[] = [
                'nama' => $penyakit['nama_p'],
                'skor' => $cf_kombinasi * 100, // Dijadikan persen
                'solusi' => $penyakit['solusi']
            ];
        }
    }

    // 5. Urutkan hasil dari persentase yang paling tinggi (Diagnosa Utama)
    usort($hasil_akhir, function($a, $b) {
        return $b['skor'] <=> $a['skor'];
    });

    return $hasil_akhir;
}
?>