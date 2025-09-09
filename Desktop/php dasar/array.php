<?php

$siswa = ["Denis", "Gevta", "Dyan", "Deta", "Angga"];
// var_dump($siswa);
// menampilkan 1 data
// tambahkan nama baru ke array
$siswa[] = "Joko";
//tampilkan isi array setelah ditambahkan
// hapus elemen pertama ("Denis")
unset($siswa[0]);
// tampilkan isi array setelah dihapus
var_dump($siswa);