<?php

declare(strict_types=1);

$dataMentah = [
    ['judul' => '  Mengerjakan tugas matematika  ', 'selesai' => false],
    ['judul' => '   ', 'selesai' => true],
    ['judul' => '   ', 'selesai' => false],
    ['judul' => 'Setup Git di Linux', 'selesai' => true],
    ['judul' => 'Review variabel PHP', 'selesai' => 0],
    ['judul' => 'Latihan array dasar', 'selesai' => false],
    ['judul' => 'Rapikan catatan PKL', 'selesai' => 'false'],
];
$dataCadangan = [
    ['judul' => '  Belajar fungsi PHP  ', 'selesai' => false],
    ['judul' => '   ', 'selesai' => true],
    ['judul' => 'Cek error terminal', 'selesai' => 'true'],
    ['judul' => 'Push ke Git', 'selesai' => true],
];

function saringTugasValid(array $dataMentah): array
{
    $tugasValid = [];

    foreach ($dataMentah as $isiData) {
        $judul = trim($isiData['judul']);
        $selesai = $isiData['selesai'];

        if ($judul === '' || !is_bool($selesai)) {
            continue;
        }

        $tugasValid[] = [
            'judul' => $judul,
            'selesai' => $selesai,
        ];
    }

    return $tugasValid;
}


function ambilBelumSelesai(array $tugasAja): array 
{
    $belumSelesai = [];

    foreach ($tugasAja as $isiAja) {
        if ($isiAja['selesai'] === false) {
            $belumSelesai[] = $isiAja['judul'];
        }
    }
    return $belumSelesai;

}

$tugasValidUtama = saringTugasValid($dataMentah);
$hasilUtama = ambilBelumSelesai($tugasValidUtama);

$tugasValidCadangan = saringTugasValid($dataCadangan);
$hasilCadangan = ambilBelumSelesai($tugasValidCadangan);

var_dump($hasilUtama);
var_dump($hasilCadangan);