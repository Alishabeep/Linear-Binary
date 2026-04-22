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

$kumpulan_data = ["Algorithm", "Binary", "Database", "Linear", "Network"]; 
$target = "Algorithm";

$hasil = binary_search($kumpulan_data, $target);
    echo "Kata $target ditemukan di indeks ke-$hasil";
?>