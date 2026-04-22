<?php
function binary_search_desc($data, $target) {
    $low = 0;
    $high = count($data) - 1;

    while ($low <= $high) {
        $mid = floor(($low + $high) / 2);

        if ($data[$mid] == $target) {
            return $mid;
        } elseif ($data[$mid] > $target) {
            $low = $mid + 1;
        } else {
            $high = $mid - 1;
        }
    }
    return -1;
}

$kumpulan_data = [950, 920, 890, 870, 850];
$target = 890;

$hasil = binary_search_desc($kumpulan_data, $target);
    echo "Nilai $target ditemukan di peringkat ke-$hasil";

?>