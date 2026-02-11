<?php
$nama_saya = "Aini";

$jadwal = [
"Senin" => ["POR","POR","POR","BNG","BNG","BJW","BJW", "PABP","PABP","PABP"],
"Selasa" => ["INF","INF","KKA","KKA","PGD","PGD","PGD","PGD","IPAS","IPAS"],
"Rabu" => ["PPS","PPS","BNG","BNG","BIN","BIN","MTK","MTK","SNM","SNM"],
"Kamis" => ["PGD","PGD","PGD","PGD","GIM","GIM","GIM","GIM","IPAS","IPAS"],
"Jumat" => ["BIN","BIN","SJR","SJR","MTK","MTK","IPAS","IPAS"]
];

$piket = [
    "Senin" => ["Alif","Chayu","Ahmad", "Azzra","Vania","Kynan","Dova","Ulhaq"],
    "Selasa" => ["Rania","Chessa","Kia","Vanessa","Finza","Erel","Tegar"],
    "Rabu" => ["Anggita","Silvia","Rani","Dimas","Furan","Tiara","Athala"],
    "Kamis" => ["Aurel","Aini","Aisyah","Galuh","Zidan","Naufall","Darius"],
    "Jumat" => ["Nasywa","Leta","Khayra","Destia","Zahran","Nnyko"]
]; 
?>

<!DOCTYPE html>
<html>
<head>
<title>Jadwal</title>

<link rel="stylesheet" href="style.css">
<script src="script.js"></script>

</head>

<body>

<div class="container">

<h2>JADWAL PELAJARAN</h2>

<table border="1">
<tr>
    <th>Hari</th>
    <?php
    for($i = 1; $i <= 10; $i++){
        echo "<th>Jam $i</th>";
    }
    ?>
</tr>

<?php foreach($jadwal as $hari => $mapel){ ?>
<tr>
    <td><?php echo $hari; ?></td>

    <?php 
    foreach($mapel as $m){
        echo "<td>$m</td>";
    }

    // untuk hari jumat yang cuma 8 jam, sisanya dikosongi
    if(count($mapel) < 10){
        for($i = count($mapel); $i < 10; $i++){
            echo "<td>-</td>";
        }
    }
    ?>
</tr>
<?php } ?>

</table>

<br><br>

<h2>JADWAL PIKET KELAS</h2>

<table border="1">
<tr>
    <th>Hari</th>
    <th>Petugas</th>
</tr>

<?php foreach($piket as $hari => $anggota){ ?>
<tr>
    <td><?php echo $hari; ?></td>
    <td>
    <?php
    foreach($anggota as $a){
        if($a == $nama_saya){
            echo "<span class='highlight'>$a</span> ";
        } else {
            echo "$a ";
        }
    }
    ?>
    </td>
</tr>
<?php } ?>

</table>

<br>

<div class="menu">
    <a href="biodata.php"><button>Kembali ke Biodata</button></a>
</div>

</div>

</body>
</html>
