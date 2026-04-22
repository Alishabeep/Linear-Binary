<?php
function binary_search($data, $target) {
    $low = 0;
    $high = count($data) - 1;

    while ($low <= $high) {
        $mid = floor(($low + $high) / 2);

        if ($data[$mid] == $target) {
            return $mid;
        } elseif ($data[$mid] < $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return -1;
}

$kumpulan_data = [10, 25, 50, 75, 100, 105, 120]; // urut dari kecil ke besar
$target = 105;

$hasil = binary_search($kumpulan_data, $target);
    echo "Rak Buku dengan nomor seri $target ditemukan di indeks ke-$hasil";
?>