#include <iostream>
#include <string>
using namespace std;

// =======================
// Class Barang (Base Class)
// merepresentasikan barang umum
// =======================
class Barang {
private:
    int id;         // ID unik barang
    string nama;    // Nama barang
    string harga;   // Harga barang

public:
    // Konstruktor default (barang kosong)
    Barang() { id = -1; }

    // Konstruktor dengan parameter
    Barang(int id, string nama, string harga) {
        this->id = id;
        this->nama = nama;
        this->harga = harga;
    }

    // Getter (const agar bisa dipanggil pada objek const)
    int getId() const { return id; }
    string getNama() const { return nama; }
    string getHarga() const { return harga; }

    // Setter (opsional jika ingin mengubah data)
    void setId(int id) { this->id = id; }
    void setNama(string nama) { this->nama = nama; }
    void setHarga(string harga) { this->harga = harga; }
};
