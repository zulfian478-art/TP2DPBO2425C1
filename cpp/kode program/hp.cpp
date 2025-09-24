#include <iostream>
#include <string>
#include "elektronik.cpp"
using namespace std;

// =======================
// Class Hp (Turunan dari Elektronik)
// menambahkan atribut khusus HP
// =======================
class Hp : public Elektronik {
private:
    string prosesor; // tipe prosesor
    string ram;      // kapasitas RAM
    string storage;  // kapasitas penyimpanan

public:
    // Konstruktor
    Hp(int id, string nama, string harga,
       string merk, string garansi, string daya,
       string prosesor, string ram, string storage)
        : Elektronik(id, nama, harga, merk, garansi, daya)
    {
        this->prosesor = prosesor;
        this->ram = ram;
        this->storage = storage;
    }

    // Getter (pakai const)
    string getProsesor() const { return prosesor; }
    string getRam() const { return ram; }
    string getStorage() const { return storage; }

    // Setter
    void setProsesor(string prosesor) { this->prosesor = prosesor; }
    void setRam(string ram) { this->ram = ram; }
    void setStorage(string storage) { this->storage = storage; }
};
