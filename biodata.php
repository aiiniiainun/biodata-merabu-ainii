<?php
$nama_lengkap = "Merabu Aini";
$nama_panggilan = "Aini";
$agama = "Islam";
$tempat_lahir = "Semarang";
$tanggal_lahir = 23;
$bulan_lahir = "November";
$tahun_lahir = 2009;
$alamat = "Jl.Lamper Mijen 02/06,Lamper Tengah, Semarang Selatan, Semarang";
$hobi = ["Membaca", "Mendengarkan Musik", "Memasakk"];
$skills = [
    "Public Speaking" => 80,
    "Menulis" => 85,
    "Desain Canva" => 77
];
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$no_wa = "085171205028";
$email = "eramerabu@gmail.com";
$makanan_favorit = ["Buah Tropis", "Mie Ayam", "Semua Makanan Manis"];
$minuman_favorit = ["Es Teller", "Jus Alpukat Susu", "Es Buah"];
$foto = "foto.jpg";
$motto = "Tumbuh Pelan Tapi Pasti";

$tahun_sekarang = date("2026");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;

$keinginan = "Hai namaku $nama_panggilan, saat ini tahun $tahun_sekarang, aku adalah pelajar yang berumur $umur tahun, 10 tahun lagi di tahun $tahun_10_lagi, di umur $umur_10_lagi aku adalah pribadi sukses, aku akan menjadi wanita yang mandiri dan membanggakan orang tua, rencana yang akan aku tempuh adalah belajar dengan sungguh-sungguh dan melanjutkan pendidikan ke jenjang yang lebih tinggi dan bekerja di tempat yang bagus.";

$riwayat = [
    ["SD", "SDN Pandean Lamper 01 Semarang", "2016", "2022"],
    ["SMP", "SMP Negeri 02 Semarang", "2022", "2025"],
    ["SMK", "SMK Negeri 08 Semarang", "2025", "2028"]
];
?>

<!DOCTYPE html>
<html>
<head>
<title>Biodata</title>

<link rel="stylesheet" href="style.css">
<script src="script.js"></script>

</head>

<body onload="pesan()">

<div class="container">
<h1>BIODATA DIRI</h1>

<p id="tanggal"></p>

<img src="<?php echo $foto; ?>" />

<div class="biodata-box">
<p><b>Nama Lengkap:</b> <?php echo $nama_lengkap; ?></p>
<p><b>Nama Panggilan:</b> <?php echo $nama_panggilan; ?></p>
<p><b>Agama:</b> <?php echo $agama; ?></p>
<p><b>Umur:</b> <?php echo $umur; ?> tahun</p>
<p><b>Alamat:</b> <?php echo $alamat; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
</div>

<h3>Hobi</h3>
<ol>
<?php foreach($hobi as $h){ echo "<li>$h</li>"; } ?>
</ol>

<h3>Skills</h3>

<?php foreach($skills as $s => $nilai){

if($nilai >= 85){
    $warna = "linear-gradient(to right, #e0aaff, #c77dff)";
}
else if($nilai >= 70){
    $warna = "linear-gradient(to right, #9d4edd, #c77dff)";
}
else {
    $warna = "linear-gradient(to right, #5a189a, #9d4edd)";
}

?>

<p><?php echo $s; ?></p>

<div class="skill">
<div class="bar" style="width: <?php echo $nilai; ?>%; background: <?php echo $warna; ?>">
<?php echo $nilai; ?>%
</div>
</div>

<?php } ?>

<br>

<div class="menu">
<a href="jadwal.php"><button>Lihat Jadwal</button></a>
</div>

<br>
<marquee><?php echo $motto; ?></marquee>

</div>
</body>
</html>
