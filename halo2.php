<?php
date_default_timezone_set("Asia/Jakarta");

$hari_array = [
    'sunday' => 'Minggu'
    'monday' => 'Senin'
    'Tuesday' => 'Selasa'
    'Wednesday'=> 'Rabu'
    'Thursday' => 'Kamis'
    'Friday' => 'Jumat'
    'Saturday' => 'Sabtu'
];

$hari_inggris = data ("1");
$hari_indonesia = $hari_array [$hari_inggis];

echo "Hari ini: " . $hari_indonesia;
echo "<cbr>";
echo "jam sekarang " . date("H:i:s");
?>

