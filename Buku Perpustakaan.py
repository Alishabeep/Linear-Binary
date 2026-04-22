def binary_search(data, target):
    low = 0
    high = len(data) - 1

    while low <= high:
        mid = (low + high) // 2

        if data[mid] == target:
            return mid
        elif data[mid] < target:
            low = mid + 1
        else:
            high = mid - 1
    return -1


kumpulan_data = [10, 25, 50, 75, 100, 105, 120]
target = 105

hasil = binary_search(kumpulan_data, target)

print(f"Rak Buku dengan nomor seri {target} ditemukan di indeks ke-{hasil}")
