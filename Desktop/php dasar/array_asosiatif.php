<?php
$siswa = [
    'nama' => 'Deta',
    'umur' => 17,
    'nis' => '54321',
    'kelas' => 'XI RPL',
    'aktif' => true
];

// hapus data umur
unset($siswa["umur"]);
// tambahkan alamat
$siswa["alamat"] = "Arjosari,Pacitan";
// tampilkan hasil akhir 
var_dump($siswa);