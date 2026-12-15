<?php
$koneksi = mysqli_connect("localhost","root","","db_smkmuh3_rpl");
if ($koneksi) {
    echo"YEYY!Selamat Jembatan PHP ke MySQL Berhasil Tersambung!";
} else {
    echo"Yahh,Sayang Sekali Koneksi Kamu Gagal!";
}
?>