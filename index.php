<?php
// ================== VARIABEL ==================
$namaLengkap = "Khairunissa Sovia Archuleta";
$namaPanggilan = "Archuleta";
$agama = "Islam";
$tempatLahir = "Semarang";
$tanggalLahir = 26;
$bulanLahir = "November";
$tahunLahir = 2009;
$alamat = "Semarang, Jawa Tengah";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$noWa = "081220132577";
$email = "k.soviaarchuleta@email.com";
$hobi = ["Mengoleksi motorsport dan mobilsport", "Balapan", "Dance", "Travelling", "Listening music"];
$makananFavorit = ["Sushi", "Dimsum mentai"];
$minumanFavorit = ["Es Teh", "Coklat", "blackcurrant", "lemon tea", "Jus jambu", "jus strawberry", "jus alpukat"];
$skills = 85;
$Citacita = "Entrepreneur";
$motto = "Jika kamu tidak membangun impianmu sendiri, maka kamu akan bekerja untuk membangun impian orang lain";

// Perhitungan umur
$tahunSekarang = date("Y");
$umur = $tahunSekarang - $tahunLahir;
$tahun10Lagi = $tahunSekarang + 10;
$umur10Lagi = $umur + 10;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Archuleta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    font-family: Arial;
    background: linear-gradient(to right, #e6ccff, #d9b3ff);
    padding:20px;
}

.container{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h2{
    color:#9933ff;
}

h3{
    color:#a64dff;
}

img{
    width:150px;
    border-radius:10px;
    border:3px solid #d9b3ff;
}

.progress{
    width:100%;
    accent-color:#b366ff;
}

marquee{
    font-weight:bold;
    color:#a64dff;
    font-size:16px;
}

a{
    text-decoration:none;
    color:white;
    background:#b366ff;
    padding:8px 15px;
    border-radius:10px;
    transition:0.3s;
}

a:hover{
    background:#9933ff;
}

table{
    border-collapse:collapse;
    width:100%;
}

th{
    background:#d9b3ff;
}

th, td{
    border:1px solid #ccc;
    padding:8px;
    text-align:center;
}
</style>

<script>
function sapa(){
    alert("Halo semua! Selamat datang di biodata Archuleta>  ");
}
</script>

</head>

<body onload="sapa()">

<div class="container">

<h2><i class="fa-solid fa-user"></i> BIODATA</h2>

<img src="foto.jpg.jpeg" alt="Foto">

<p><b>Nama Lengkap:</b> <?php echo $namaLengkap; ?></p>
<p><b>Nama Panggilan:</b> <?php echo $namaPanggilan; ?></p>
<p><b>Agama:</b> <?php echo $agama; ?></p>
<p><b>Tempat, Tanggal Lahir:</b> <?php echo "$tempatLahir, $tanggalLahir $bulanLahir $tahunLahir"; ?></p>
<p><b>Umur:</b> <?php echo $umur; ?> tahun</p>
<p><b>Gender:</b> <?php echo $gender; ?></p>
<p><b>Alamat:</b> <?php echo $alamat; ?></p>
<p><b>Kewarganegaraan:</b> <?php echo $kewarganegaraan; ?></p>
<p><b>No WA:</b> <?php echo $noWa; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>

<h3><i class="fa-solid fa-heart"></i> Hobi</h3>
<ol>
<?php foreach($hobi as $h){ echo "<li>$h</li>"; } ?>
</ol>

<h3>Makanan Favorit</h3>
<ul type="square">
<?php foreach($makananFavorit as $m){ echo "<li>$m</li>"; } ?>
</ul>

<h3>Minuman Favorit</h3>
<ol type="A">
<?php foreach($minumanFavorit as $d){ echo "<li>$d</li>"; } ?>
</ol>

<h3>Skills</h3>
<input type="range" value="<?php echo $skills; ?>" class="progress">

<h3>Riwayat Pendidikan</h3>
<table>
<tr>
    <th>Tingkat</th>
    <th>Nama Sekolah</th>
    <th>Tahun Mulai</th>
    <th>Tahun Lulus</th>
</tr>
<tr>
    <td>SD</td>
    <td>SD Negeri 02</td>
    <td>2016</td>
    <td>2022</td>
</tr>
<tr>
    <td>SMP</td>
    <td>SMP Negeri 16</td>
    <td>2022</td>
    <td>2025</td>
</tr>
<tr>
    <td>SMK</td>
    <td>SMKN 8 Semarang</td>
    <td>2025</td>
    <td>2028</td>
</tr>
</table>

<h3>Keinginan 10 Tahun Lagi</h3>
<p>
Hai namaku <?php echo $namaPanggilan; ?>, saat ini tahun <?php echo $tahunSekarang; ?>, 
aku adalah seorang pelajar yang berumur <?php echo $umur; ?> tahun. 
10 tahun lagi di tahun <?php echo $tahun10Lagi; ?>, di umur <?php echo $umur10Lagi; ?> tahun Aku adalah calon entrepreneur muda yang ingin sukses dan memiliki usaha sendiri.
Aku berencana terus belajar dan mengembangkan diri, mendapatkan beasiswa untuk study abroad, bekerja part time guna mengumpulkan modal, serta mencoba trading untuk melatih
kemampuan mengelola keuangan.


<marquee><?php echo $motto; ?></marquee>

<br><br>
<a href="jadwal.php">Lihat Jadwal</a>

</div>
</body>
</html>