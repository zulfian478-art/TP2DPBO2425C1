from hp import Hp   # Import class Hp dari file hp.py (Hp merupakan turunan dari Elektronik -> Barang)

# Fungsi untuk menampilkan tabel daftar HP
def tampilkan_tabel(daftar_hp):
    # Cetak header tabel
    print("="*120)
    print(f"{'ID':<5}{'Nama':<15}{'Harga':<10}{'Merk':<12}{'Garansi':<12}{'Daya':<8}{'Prosesor':<20}{'RAM':<8}{'Storage':<10}")
    print("="*120)

    # Loop setiap objek hp dalam daftar
    for hp in daftar_hp:
        print(f"{hp.get_id():<5}{hp.get_nama():<15}{hp.get_harga():<10}{hp.get_merk():<12}{hp.get_garansi():<12}{hp.get_daya():<8}{hp.get_prosesor():<20}{hp.get_ram():<8}{hp.get_storage():<10}")

    # Garis penutup tabel
    print("="*120)

# Fungsi utama
def main():
    # Data awal daftar HP (list berisi 5 objek Hp)
    daftar_hp = [
        Hp(1, "iPhone", "1500", "Apple", "1 Tahun", "20W", "A16 Bionic", "6GB", "128GB"),
        Hp(2, "Galaxy S22", "1200", "Samsung", "2 Tahun", "25W", "Exynos 2200", "8GB", "256GB"),
        Hp(3, "Redmi Note", "300", "Xiaomi", "1 Tahun", "33W", "Snapdragon 695", "6GB", "128GB"),
        Hp(4, "Pixel 7", "800", "Google", "2 Tahun", "20W", "Tensor G2", "8GB", "128GB"),
        Hp(5, "ROG Phone", "1000", "Asus", "2 Tahun", "65W", "Snapdragon 8 Gen 2", "16GB", "512GB")
    ]

    # Menu interaktif menggunakan while True
    while True:
        print("\n=== MENU TOKO HP ===")
        print("1. Tampilkan Semua HP")
        print("2. Tambah HP Baru")
        print("3. Keluar")
        pilihan = input("Pilih menu: ")

        if pilihan == "1":
            # Menampilkan tabel daftar HP
            tampilkan_tabel(daftar_hp)
        elif pilihan == "2":
            # Menambahkan data HP baru melalui input user
            try:
                id = int(input("Masukkan ID        : "))   # ID harus angka
                nama = input("Masukkan Nama      : ")
                harga = input("Masukkan Harga     : ")
                merk = input("Masukkan Merk      : ")
                garansi = input("Masukkan Garansi   : ")
                daya = input("Masukkan Daya      : ")
                prosesor = input("Masukkan Prosesor  : ")
                ram = input("Masukkan RAM       : ")
                storage = input("Masukkan Storage   : ")

                # Tambahkan objek baru ke dalam list
                daftar_hp.append(Hp(id, nama, harga, merk, garansi, daya, prosesor, ram, storage))
                print("\nData HP berhasil ditambahkan!")
            except ValueError:
                print("Input ID harus berupa angka!")   # Jika ID bukan angka
        elif pilihan == "3":
            # Keluar dari program
            print("Program selesai.")
            break
        else:
            print("Pilihan tidak valid!")

# Menjalankan program jika file ini dijalankan langsung
if __name__ == "__main__":
    main()
