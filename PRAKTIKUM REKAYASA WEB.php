<?php

$mahasiswa = [
    "nim"   => "G231230080",
    "nama"  => "Kezia",
    "jurusan" => "Teknik Informatika",
    "nilai" => [85, 90, 78]
];

$jsonMahasiswa = json_encode($mahasiswa);

echo "JSON Mahasiswa: " . $jsonMahasiswa . "<br>";
 
$jsonStr = '{"kode":"USM01","matkul":"Pemrograman Web","sks":3,"dosen":["Pak Arif","Bu Dina"]}';

// Decode ke Object (default)
$matkulObj = json_decode($jsonStr);

// Decode ke Array (dengan parameter true)
$matkulArr = json_decode($jsonStr, true);

// Akses nilai dari Object
echo "Kode MK (Object): " . $matkulObj->kode . "<br>";
echo "Mata Kuliah (Object): " . $matkulObj->matkul . "<br>";
echo "Dosen pertama (Object): " . $matkulObj->dosen[0] . "<br><br>";

// Akses nilai dari Array
echo "Kode MK (Array): " . $matkulArr['kode'] . "<br>";
echo "Mata Kuliah (Array): " . $matkulArr['matkul'] . "<br>";
echo "Dosen pertama (Array): " . $matkulArr['dosen'][0] . "<br>";
?>
