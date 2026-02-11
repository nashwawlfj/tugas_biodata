<?php
// Variabel biodata
$namalengkap = "Nashwa Aulia Ramadhani";
$namapanggilan = "Nashwa/Wawa";
$agama = "Islam";
$tempatlahir = "Semarang";
$tanggallahir = 24;
$bulanlahir = 8;
$tahunlahir = 2010;
$alamat = "Jl. Warigalit III No 298 RT 02 RW 08 Krapyak Semarang Barat";
$gender = "Perempuan";
$kewarganegaraan = "Indonesia";
$noWA = "085198392107";
$email = "nashwaaulia@gmail.com";
$foto = "nashwac5.jpg"; 
$motto = " Teruslah berusaha, jangan pernah lelah untuk melakukan hal baik.";
$instagram = "@nashwaauliarn";

$tahunsekarang = date("Y");
$umur = $tahunsekarang - $tahunlahir;
$tahun10 = $tahunsekarang + 10;
$umur10 = $umur + 10;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Biodata</title>
  <style>
    body { font-family: Arial; background-color: lightblue;}
    .square { list-style-type: square; }
    .alpha { list-style-type: upper-alpha; }
    marquee { color: brown; font-weight: bold; }
    .skill-bar { background: #ddd; width: 300px; }
    .skill-level { background: deeppink; height: 20px; }
  </style>
</head>
<body>
  <h1>It's me, Nashwa⋆.𐙚 ̊</h1>
  <img src="<?php echo $foto; ?>" width="200">

  <p>✨Nama Lengkap: <?php echo $namalengkap; ?></p>
  <p>⭐Nama Panggilan: <?php echo $namapanggilan;?></p>
  <p>🔢Umur: <?php echo $umur; ?> tahun</p>
  <p>🚺Gender: <?php echo $gender; ?></p>
  <p>🎂Tempat, tanggal lahir: <?php echo $tempatlahir;?>, <?php echo $tanggallahir;?>-<?php echo $bulanlahir;?>-<?php echo $tahunlahir;?></p>
  <p>🏠Alamat rumah: <?php echo $alamat; ?></p>
  <p>📸Instagram: <?php echo $instagram; ?></p>

  <h3>˙⟡𖦹Hobi₊˚⊹</h3>
  <ol>
    <li>Mendengarkan Musik</li>
    <li>Menyanyi</li>
    <li>Memasak</li>
    <li>Menonton Film</li>
  </ol>

  <h3>*₊‧꒰აMakanan Favoritku໒꒱˚✩</h3>
  <ul type="square">
    <li>Nasi Goreng</li>
    <li>Nasi Padang</li>
    <li>Dimsum</li>
    <li>Sate Ayam</li>
  </ul>

  <h3>*₊‧꒰აMinuman Favoritku໒꒱˚✩</h3>
  <ol class="alpha">
    <li>Air Putih</li>
    <li>Matcha</li>
    <li>Jus Alpukat</li>
    <li>Es Teh</li>
  </ol>

  <h3>⋆｡Skills°✩ 𓆩</h3>
  <p>Empati dan Tanggung Jawab</p>
  <div class="skill-bar"><div class="skill-level" style="width:80%"></div></div>
  <p>Komunikasi dan Kolaborasi</p>
  <div class="skill-bar"><div class="skill-level" style="width:70%"></div></div>
  <p>Managemen Keuangan Sederhana</p>
  <div class="skill-bar"><div class="skill-level" style="width:70%"></div></div>
  <p>Pengetahuan Dasar Kesehatan</p>
  <div class="skill-bar"><div class="skill-level" style="width:80%"></div></div>

  <h3>☾ ˚₊‧Riwayat Pendidikan◜𖤐</h3>
  <table border="1">
    <tr><th>Tingkat</th><th>Sekolah</th><th>Tahun Masuk</th><th>Tahun Lulus</th></tr>
    <tr><td>SD</td><td>SD Islam Nurul Islam</td><td>2016</td><td>2022</td></tr>
    <tr><td>SMP</td><td>SMP Negeri 18 Semarang</td><td>2022</td><td>2025</td></tr>
    <tr><td>SMK</td><td>SMK Negeri 8 Semarang</td><td>2025</td><td>2028</td></tr>
  </table>

  <h3>⋆｡°Keinginan 10 Tahun Lagi˚⊹♡</h3>
  <p>
    Hai namaku <?php echo $namalengkap; ?>, biasa di panggil <?php echo $namapanggilan; ?>, saat ini tahun <?php echo $tahunsekarang; ?>,
    aku adalah siswa yang berumur <?php echo $umur; ?> tahun.  
    10 tahun lagi di tahun <?php echo $tahun10; ?>, di umur <?php echo $umur10; ?> aku adalah akan menjadi seseorang yang sukses. Aku ingin menjadi whitehat hacker yang dapat membantu melindungi keamanan sistem. Selain ingin menjadi seorang IT yang profesioanl, aku juga beharap bisa menjadi seseorang yang dapat membantu dalam kemedisan serta berguna bagi bangsa dan negara pastinya.
    Rencana yang akan aku tempuh adalah belajar giat, kuliah di jurusan IT, dan terus berinovasi. Aku selalu memiliki semangat untuk terus berkembang, bila aku sedang lelah, biasanya aku cerita ke keluarga atau sahabat dekat yang dapat membantu aku memberi semangat lagi. Kalau kalian mau chat aku, tanya tanya seputar pengetahuan kesehatan dasar bisa chat aku di nomer <?php echo $noWA; ?> ini yaa, kebetulan aku dulu pas SMP ikut PMR, jadi aku tau seputar pengetahuan kesehatan dasar. 
  </p>

  <marquee><?php echo $motto; ?></marquee>

  <p><a href="tabel_jadwal_piket.php">Lihat Jadwal Pelajaran dan Piket</a></p>
  <script>
  alert("Hai hai! Selamat datang di halaman biodata nashwa🎀💌.");
  var nama = prompt("Kamu namanya siapa?");
  var lanjut = confirm("Kamu mau lihat biodata ku? Klik tombol OK, nanti akan muncul biodataku");
</script>
</body>
</html>