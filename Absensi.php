<?php
function linear_search($data, $target) {
    for ($i = 0; $i < count($data); $i++) {
        if ($data[$i] == $target) {
            return $i;
        }
    }
    return -1;
}

$kumpulan_data = ["Andi", "Budi", "Rian", "Siti", "Dina"];
$target = "Rian";

$hasil = linear_search($kumpulan_data, $target);

echo "Nama $target ditemukan di indeks ke-$hasil";
?>