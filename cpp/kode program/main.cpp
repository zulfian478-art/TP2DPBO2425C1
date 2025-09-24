#include <iostream>
#include <iomanip>
#include <vector>
#include <limits>   // untuk numeric_limits
#include "hp.cpp"

using namespace std;

// Fungsi untuk menampilkan tabel HP
void tampilkanTabel(const vector<Hp>& daftarHp) {
    cout << "==============================================================================================================\n";
    cout << left 
         << setw(5)  << "ID"
         << setw(15) << "Nama"
         << setw(10) << "Harga"
         << setw(12) << "Merk"
         << setw(12) << "Garansi"
         << setw(8)  << "Daya"
         << setw(20) << "Prosesor"
         << setw(8)  << "RAM"
         << setw(10) << "Storage"
         << endl;
    cout << "==============================================================================================================\n";

    for (auto& hp : daftarHp) {
        cout << left
             << setw(5)  << hp.getId()
             << setw(15) << hp.getNama()
             << setw(10) << hp.getHarga()
             << setw(12) << hp.getMerk()
             << setw(12) << hp.getGaransi()
             << setw(8)  << hp.getDaya()
             << setw(20) << hp.getProsesor()
             << setw(8)  << hp.getRam()
             << setw(10) << hp.getStorage()
             << endl;
    }

    cout << "==============================================================================================================\n";
}

int main() {
    vector<Hp> daftarHp;

    // 5 objek awal
    daftarHp.push_back(Hp(1, "iPhone", "1500", "Apple", "1 Tahun", "20W", "A16 Bionic", "6GB", "128GB"));
    daftarHp.push_back(Hp(2, "Galaxy S22", "1200", "Samsung", "2 Tahun", "25W", "Exynos 2200", "8GB", "256GB"));
    daftarHp.push_back(Hp(3, "Redmi Note", "300", "Xiaomi", "1 Tahun", "33W", "Snapdragon 695", "6GB", "128GB"));
    daftarHp.push_back(Hp(4, "Pixel 7", "800", "Google", "2 Tahun", "20W", "Tensor G2", "8GB", "128GB"));
    daftarHp.push_back(Hp(5, "ROG Phone", "1000", "Asus", "2 Tahun", "65W", "Snapdragon 8 Gen 2", "16GB", "512GB"));

    int pilihan;
    do {
        cout << "\n=== MENU TOKO HP ===\n";
        cout << "1. Tampilkan Semua HP\n";
        cout << "2. Tambah HP Baru\n";
        cout << "3. Keluar\n";
        cout << "Pilih menu: ";
        cin >> pilihan;

        if (pilihan == 1) {
            tampilkanTabel(daftarHp);
        } 
        else if (pilihan == 2) {
            int id;
            string nama, harga, merk, garansi, daya, prosesor, ram, storage;

            cout << "Masukkan ID        : ";
            cin >> id;
            cin.ignore(numeric_limits<streamsize>::max(), '\n'); // bersihkan newline

            cout << "Masukkan Nama      : ";
            getline(cin, nama);
            cout << "Masukkan Harga     : ";
            getline(cin, harga);
            cout << "Masukkan Merk      : ";
            getline(cin, merk);
            cout << "Masukkan Garansi   : ";
            getline(cin, garansi);
            cout << "Masukkan Daya      : ";
            getline(cin, daya);
            cout << "Masukkan Prosesor  : ";
            getline(cin, prosesor);
            cout << "Masukkan RAM       : ";
            getline(cin, ram);
            cout << "Masukkan Storage   : ";
            getline(cin, storage);

            daftarHp.push_back(Hp(id, nama, harga, merk, garansi, daya, prosesor, ram, storage));
            cout << "\nData HP berhasil ditambahkan!\n";
        }

    } while (pilihan != 3);

    cout << "Program selesai.\n";
    return 0;
}
