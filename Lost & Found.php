<?php
function linear_search($data, $target) {
    for ($i = 0; $i < count($data); $i++) {
        if ($data[$i] == $target) {
            return $i;
        }
    }
    return -1;
}

$kumpulan_data = ["Pulpen", "Buku", "Kunci Motor", "Botol"];
$target = "Kunci Motor";

$hasil = linear_search($kumpulan_data, $target);

echo "Barang $target ditemukan di indeks ke-$hasil";
?>